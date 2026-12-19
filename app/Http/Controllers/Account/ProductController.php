<?php

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductBundleItem;
use App\Models\StudyProgram;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ProductController extends Controller
{
    private function getVerifiedStore()
    {
        $user = auth()->user();
        $verification = $user->studentVerification;
        $store = $user->store;

        if (
            !$verification ||
            $verification->status !== 'approved' ||
            !$verification->campus_email_verified_at ||
            !$store ||
            $store->status !== 'active'
        ) {
            abort(403, 'Kamu belum memenuhi persyaratan untuk mengelola produk.');
        }

        return $store;
    }

    public function index()
    {
        $store = $this->getVerifiedStore();

        $products = $store->products()
            ->with('images')
            ->latest()
            ->paginate(10);

        return view('account.products.index', compact('products'));
    }

    public function create()
    {
        $store = $this->getVerifiedStore();

        $categories = Category::where('is_active', true)
            ->orderBy('name')
            ->get();

        $studyPrograms = StudyProgram::orderBy('name')->get();

        $components = $store->products()
            ->where('type', 'goods')
            ->where('status', 'published')
            ->whereNotNull('stock')
            ->where('stock', '>', 0)
            ->orderBy('name')
            ->get();

        return view('account.products.create', compact(
            'categories',
            'studyPrograms',
            'components'
        ));
    }

    public function store(Request $request)
    {
        $store = $this->getVerifiedStore();

        $validated = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'type' => ['required', Rule::in(['goods', 'service', 'bundle'])],
            'description' => ['nullable', 'string', 'max:5000'],
            'price' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
            'stock' => [
                Rule::requiredIf($request->input('type') === 'goods'),
                'nullable',
                'integer',
                'min:0',
            ],
            'condition' => [
                Rule::requiredIf($request->input('type') === 'goods'),
                'nullable',
                Rule::in(['new', 'used']),
            ],
            'target_study_program_id' => [
                'nullable',
                'exists:study_programs,id',
            ],
            'images' => ['required', 'array', 'min:1', 'max:5'],
            'images.*' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
            'bundle_items' => [
                Rule::requiredIf($request->input('type') === 'bundle'),
                'nullable',
                'array',
                'min:1',
            ],
            'bundle_items.*.product_id' => [
                'required_if:type,bundle',
                'distinct',
                'exists:products,id',
            ],
            'bundle_items.*.quantity' => [
                'required_if:type,bundle',
                'integer',
                'min:1',
                'max:999',
            ],
        ]);

        if ($validated['type'] !== 'bundle') {
            $validated['target_study_program_id'] = null;
        }

        if ($validated['type'] === 'service') {
            $validated['stock'] = null;
            $validated['condition'] = null;
        }

        if ($validated['type'] === 'bundle') {
            $validated['stock'] = null;
            $validated['condition'] = null;
        }

        $category = Category::where('is_active', true)
            ->find($validated['category_id']);

        if (!$category) {
            return back()
                ->withInput()
                ->withErrors([
                    'category_id' => 'Kategori tidak tersedia.',
                ]);
        }

        $slug = Str::slug($validated['name'])
            . '-'
            . Str::lower(Str::random(8));

        $uploadedPaths = [];

        try {
            DB::transaction(function () use ($request, $store, $validated, $slug, &$uploadedPaths) {
                $bundleComponents = collect();

                // Kunci dan validasi komponen sebelum membuat bundle.
                if ($validated['type'] === 'bundle') {
                    $componentIds = collect($validated['bundle_items'])
                        ->pluck('product_id')
                        ->map(fn($id) => (int) $id)
                        ->unique()
                        ->sort()
                        ->values();

                    $bundleComponents = Product::whereIn('id', $componentIds)
                        ->orderBy('id')
                        ->lockForUpdate()
                        ->get()
                        ->keyBy('id');

                    if ($bundleComponents->count() !== $componentIds->count()) {
                        throw ValidationException::withMessages([
                            'bundle_items' => 'Ada komponen bundle yang tidak ditemukan.',
                        ]);
                    }

                    foreach ($bundleComponents as $component) {
                        if (
                            (int) $component->store_id !== (int) $store->id ||
                            $component->type !== 'goods' ||
                            $component->status !== 'published' ||
                            $component->stock === null ||
                            (int) $component->stock < 1
                        ) {
                            throw ValidationException::withMessages([
                                'bundle_items' => 'Semua komponen harus berupa barang aktif milik tokomu dengan stok tersedia.',
                            ]);
                        }
                    }
                }

                $product = Product::create([
                    'store_id' => $store->id,
                    'category_id' => $validated['category_id'],
                    'target_study_program_id' => $validated['target_study_program_id'] ?? null,
                    'name' => $validated['name'],
                    'slug' => $slug,
                    'description' => $validated['description'] ?? null,
                    'type' => $validated['type'],
                    'price' => $validated['price'],
                    'stock' => $validated['stock'] ?? null,
                    'condition' => $validated['condition'] ?? null,
                    'status' => 'pending',
                ]);

                foreach ($request->file('images') as $index => $image) {
                    $path = $image->store('products', 'public');

                    $uploadedPaths[] = $path;

                    ProductImage::create([
                        'product_id' => $product->id,
                        'image_path' => $path,
                        'is_primary' => $index === 0,
                        'sort_order' => $index,
                    ]);
                }

                if ($validated['type'] === 'bundle') {
                    foreach ($validated['bundle_items'] as $item) {
                        ProductBundleItem::create([
                            'bundle_product_id' => $product->id,
                            'component_product_id' => $item['product_id'],
                            'quantity' => $item['quantity'],
                        ]);
                    }
                }
            }, 3);
        } catch (\Throwable $e) {
            foreach ($uploadedPaths as $path) {
                Storage::disk('public')->delete($path);
            }

            throw $e;
        }

        return redirect()
            ->route('account.products.index')
            ->with('success', 'Produk berhasil dikirim dan sedang menunggu moderasi admin.');
    }

    public function edit(Product $product)
    {
        $store = $this->getVerifiedStore();

        abort_unless((int) $product->store_id === (int) $store->id, 403);

        $product->load(['images', 'bundleItems.component']);

        $categories = Category::where('is_active', true)
            ->orderBy('name')
            ->get();

        $studyPrograms = StudyProgram::orderBy('name')->get();

        $components = $store->products()
            ->where('type', 'goods')
            ->where('status', 'published')
            ->whereNotNull('stock')
            ->where('stock', '>', 0)
            ->orderBy('name')
            ->get();

        return view('account.products.edit', compact(
            'product',
            'categories',
            'studyPrograms',
            'components'
        ));
    }

    public function update(Request $request, Product $product)
    {
        $store = $this->getVerifiedStore();

        abort_unless((int) $product->store_id === (int) $store->id, 403);

        if ($product->status === 'archived') {
            return back()->with(
                'error',
                'Produk yang sudah diarsipkan tidak dapat diedit.'
            );
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'description' => ['nullable', 'string', 'max:5000'],
            'price' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
            'target_study_program_id' => [
                'nullable',
                'exists:study_programs,id',
            ],
            'images' => ['nullable', 'array', 'max:5'],
            'images.*' => [
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ]);

        $category = Category::where('id', $validated['category_id'])
            ->where('is_active', true)
            ->first();

        if (!$category) {
            return back()
                ->withErrors([
                    'category_id' => 'Kategori tidak tersedia.',
                ])
                ->withInput();
        }

        $bundleItems = [];

        if ($product->type === 'bundle') {
            $request->validate([
                'bundle_items' => ['required', 'array', 'min:1'],
                'bundle_items.*.product_id' => [
                    'required',
                    'distinct',
                    'exists:products,id',
                ],
                'bundle_items.*.quantity' => [
                    'required',
                    'integer',
                    'min:1',
                    'max:999',
                ],
            ]);

            $bundleItems = $request->input('bundle_items', []);
        }

        $currentImageCount = $product->images()->count();
        $newImages = $request->file('images', []);

        if ($currentImageCount + count($newImages) > 5) {
            return back()
                ->withErrors([
                    'images' => 'Jumlah gambar produk maksimal 5.',
                ])
                ->withInput();
        }

        $uploadedPaths = [];

        try {
            DB::transaction(function () use ($product, $store, $validated, $bundleItems, $newImages, &$uploadedPaths) {
                /*
                 * Kunci baris komposisi bundle terlebih dahulu.
                 * Urutan ini harus konsisten dengan CheckoutController.
                 */
                if ($product->type === 'bundle') {
                    DB::table('product_bundle_items')
                        ->where('bundle_product_id', $product->id)
                        ->orderBy('component_product_id')
                        ->lockForUpdate()
                        ->get();
                }

                // Kunci produk utama.
                $lockedProduct = Product::whereKey($product->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if (
                    (int) $lockedProduct->store_id !== (int) $store->id ||
                    $lockedProduct->status === 'archived'
                ) {
                    throw ValidationException::withMessages([
                        'product' => 'Produk tidak dapat diperbarui.',
                    ]);
                }

                // Validasi dan kunci komponen bundle.
                $lockedComponents = collect();

                if ($lockedProduct->type === 'bundle') {
                    $componentIds = collect($bundleItems)
                        ->pluck('product_id')
                        ->map(fn($id) => (int) $id)
                        ->unique()
                        ->sort()
                        ->values();

                    $lockedComponents = Product::whereIn('id', $componentIds)
                        ->orderBy('id')
                        ->lockForUpdate()
                        ->get()
                        ->keyBy('id');

                    if ($lockedComponents->count() !== $componentIds->count()) {
                        throw ValidationException::withMessages([
                            'bundle_items' => 'Ada komponen bundle yang tidak ditemukan.',
                        ]);
                    }

                    foreach ($lockedComponents as $component) {
                        if (
                            (int) $component->store_id !== (int) $store->id ||
                            $component->type !== 'goods' ||
                            $component->status !== 'published' ||
                            $component->stock === null ||
                            (int) $component->stock < 1
                        ) {
                            throw ValidationException::withMessages([
                                'bundle_items' => 'Komponen bundle harus berupa barang aktif dari toko sendiri dengan stok tersedia.',
                            ]);
                        }
                    }
                }

                $lockedProduct->update([
                    'name' => $validated['name'],
                    'slug' => Str::slug($validated['name'])
                        . '-'
                        . Str::lower(Str::random(8)),
                    'category_id' => $validated['category_id'],
                    'description' => $validated['description'] ?? null,
                    'price' => $validated['price'],
                    'target_study_program_id' => $lockedProduct->type === 'bundle'
                        ? ($validated['target_study_program_id'] ?? null)
                        : null,
                    'status' => 'pending',
                    'rejection_reason' => null,
                    'published_at' => null,
                ]);

                // Ganti komposisi bundle dalam transaksi yang sama.
                if ($lockedProduct->type === 'bundle') {
                    $lockedProduct->bundleItems()->delete();

                    foreach ($bundleItems as $item) {
                        $lockedProduct->bundleItems()->create([
                            'component_product_id' => $item['product_id'],
                            'quantity' => $item['quantity'],
                        ]);
                    }
                }

                // Simpan gambar baru.
                foreach ($newImages as $image) {
                    $path = $image->store('products', 'public');

                    $uploadedPaths[] = $path;

                    $lockedProduct->images()->create([
                        'image_path' => $path,
                        'is_primary' => false,
                        'sort_order' => $lockedProduct->images()->count(),
                    ]);
                }
            }, 3);
        } catch (\Throwable $e) {
            foreach ($uploadedPaths as $path) {
                Storage::disk('public')->delete($path);
            }

            throw $e;
        }

        return redirect()
            ->route('account.products.index')
            ->with('success', 'Produk berhasil diperbarui dan dikirim untuk moderasi ulang.');
    }


    public function archive(Product $product)
    {
        $store = $this->getVerifiedStore();

        abort_unless(
            (int) $product->store_id === (int) $store->id,
            403
        );

        DB::transaction(function () use ($product, $store) {
            $lockedProduct = Product::whereKey($product->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedProduct->status === 'archived') {
                throw ValidationException::withMessages([
                    'product' => 'Produk sudah diarsipkan.',
                ]);
            }

            // Pastikan produk masih menjadi milik toko pengguna.
            if ((int) $lockedProduct->store_id !== (int) $store->id) {
                throw ValidationException::withMessages([
                    'product' => 'Produk tidak dapat diarsipkan.',
                ]);
            }

            // Periksa pesanan aktif.
            $hasActiveOrders = $lockedProduct
                ->orderItems()
                ->whereHas('order', function ($query) {
                    $query->whereIn('status', [
                        'pending',
                        'confirmed',
                        'ready_for_meetup',
                    ]);
                })
                ->exists();

            if ($hasActiveOrders) {
                throw ValidationException::withMessages([
                    'product' => 'Produk tidak dapat diarsipkan karena masih memiliki pesanan aktif.',
                ]);
            }

            // Jangan arsipkan barang yang masih digunakan
            // sebagai komponen bundle yang dipublikasikan.
            $usedInActiveBundle = DB::table('product_bundle_items')
                ->join(
                    'products as bundles',
                    'bundles.id',
                    '=',
                    'product_bundle_items.bundle_product_id'
                )
                ->where(
                    'product_bundle_items.component_product_id',
                    $lockedProduct->id
                )
                ->where('bundles.status', 'published')
                ->whereNull('bundles.deleted_at')
                ->exists();

            if ($usedInActiveBundle) {
                throw ValidationException::withMessages([
                    'product' => 'Produk tidak dapat diarsipkan karena masih digunakan oleh bundle yang aktif. Arsipkan atau perbarui bundle terlebih dahulu.',
                ]);
            }

            $lockedProduct->update([
                'status' => 'archived',
            ]);
        }, 3);

        return back()->with(
            'success',
            'Produk berhasil diarsipkan.'
        );
    }


    public function adjustStock(Request $request, Product $product)
    {
        $store = $this->getVerifiedStore();

        abort_unless((int) $product->store_id === (int) $store->id, 403);

        if ($product->type !== 'goods') {
            return back()->with(
                'error',
                'Penyesuaian stok hanya berlaku untuk produk barang.'
            );
        }

        if ($product->status === 'archived') {
            return back()->with(
                'error',
                'Produk yang diarsipkan tidak dapat diubah stoknya.'
            );
        }

        $validated = $request->validate([
            'direction' => ['required', 'in:add,remove'],
            'quantity' => ['required', 'integer', 'min:1', 'max:999999'],
            'note' => ['nullable', 'string', 'max:500'],
        ]);

        DB::transaction(function () use ($validated, $product) {
            $lockedProduct = Product::whereKey($product->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (
                $lockedProduct->type !== 'goods' ||
                $lockedProduct->status === 'archived'
            ) {
                throw ValidationException::withMessages([
                    'product' => 'Produk tidak dapat diubah stoknya.',
                ]);
            }

            $stockBefore = (int) ($lockedProduct->stock ?? 0);
            $quantity = (int) $validated['quantity'];

            if ($validated['direction'] === 'add') {
                $stockAfter = $stockBefore + $quantity;
                $quantityChange = $quantity;
                $movementType = 'manual_add';
            } else {
                if ($quantity > $stockBefore) {
                    throw ValidationException::withMessages([
                        'quantity' => 'Jumlah pengurangan melebihi stok yang tersedia.',
                    ]);
                }

                $stockAfter = $stockBefore - $quantity;
                $quantityChange = -$quantity;
                $movementType = 'manual_remove';
            }

            $lockedProduct->update([
                'stock' => $stockAfter,
            ]);

            StockMovement::create([
                'product_id' => $lockedProduct->id,
                'actor_id' => auth()->id(),
                'movement_type' => $movementType,
                'quantity_change' => $quantityChange,
                'stock_before' => $stockBefore,
                'stock_after' => $stockAfter,
                'note' => $validated['note'] ?? null,
            ]);
        }, 3);

        return back()->with('success', 'Stok produk berhasil diperbarui.');
    }
}

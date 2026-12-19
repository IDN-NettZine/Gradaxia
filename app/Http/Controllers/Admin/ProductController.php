<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductModerationLog;
use App\Notifications\ProductModerationStatusNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Throwable;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $allowedStatuses = [
            'pending',
            'published',
            'rejected',
        ];

        $status = $request->query('status');

        if (!in_array($status, $allowedStatuses, true)) {
            $status = null;
        }

        $query = Product::with([
            'store.user',
            'category',
            'images',
        ])->whereIn('status', $allowedStatuses);

        if ($status) {
            $query->where('status', $status);
        }

        $products = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.products.index', compact('products'));
    }

    public function show(Product $product)
    {
        $product->load([
            'store.user',
            'category',
            'images',
            'bundleItems.component',
            'targetStudyProgram',
        ]);

        return view('admin.products.show', compact('product'));
    }

    /**
     * Memeriksa kelayakan produk sebelum dipublikasikan.
     */
    private function getPublicationError(Product $product): ?string
    {
        $product->load([
            'store',
            'category',
            'images',
            'bundleItems.component',
        ]);

        if (!$product->store || $product->store->status !== 'active') {
            return 'Toko pemilik produk tidak aktif.';
        }

        if (!$product->category || !$product->category->is_active) {
            return 'Kategori produk sudah tidak aktif.';
        }

        if ($product->images->isEmpty()) {
            return 'Produk belum memiliki gambar.';
        }

        if (!in_array($product->type, ['goods', 'service', 'bundle'], true)) {
            return 'Jenis produk tidak valid.';
        }

        if ($product->type === 'goods') {
            if ($product->stock === null) {
                return 'Stok produk belum ditentukan.';
            }

            if ($product->stock < 1) {
                return 'Stok produk harus tersedia minimal satu.';
            }
        }

        if ($product->type === 'service' && $product->stock !== null) {
            return 'Produk jasa memiliki data stok yang tidak valid.';
        }

        if ($product->type === 'bundle') {
            if ($product->bundleItems->isEmpty()) {
                return 'Produk bundle belum memiliki komponen.';
            }

            foreach ($product->bundleItems as $bundleItem) {
                $component = $bundleItem->component;

                if (!$component) {
                    return 'Salah satu komponen bundle tidak ditemukan.';
                }

                if (
                    (int) $component->store_id !== (int) $product->store_id ||
                    $component->type !== 'goods' ||
                    $component->status !== 'published' ||
                    $component->stock === null ||
                    $bundleItem->quantity < 1
                ) {
                    return 'Salah satu komponen bundle sudah tidak memenuhi syarat.';
                }

                if ($component->stock < $bundleItem->quantity) {
                    return 'Stok salah satu komponen bundle tidak cukup untuk membuat satu paket.';
                }
            }
        }

        return null;
    }

    /**
     * Menyetujui dan mempublikasikan produk.
     */
    public function approve(Product $product)
    {
        $result = DB::transaction(function () use ($product) {
            $lockedProduct = Product::query()
                ->whereKey($product->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedProduct->status !== 'pending') {
                return [
                    'error' => 'Produk ini sudah diproses sebelumnya.',
                ];
            }

            $publicationError = $this->getPublicationError($lockedProduct);

            if ($publicationError) {
                return [
                    'error' => $publicationError,
                ];
            }

            $lockedProduct->update([
                'status' => 'published',
                'rejection_reason' => null,
                'published_at' => now(),
            ]);

            ProductModerationLog::create([
                'product_id' => $lockedProduct->id,
                'product_name' => $lockedProduct->name,
                'admin_id' => auth()->id(),
                'action' => 'approved',
                'notes' => 'Produk disetujui oleh admin.',
            ]);

            $lockedProduct->load('store.user');

            return [
                'product' => $lockedProduct,
                'user' => $lockedProduct->store?->user,
            ];
        }, 3);

        if (isset($result['error'])) {
            return back()->with('error', $result['error']);
        }

        $notificationFailed = false;

        try {
            if ($result['user']) {
                $result['user']->notify(
                    new ProductModerationStatusNotification(
                        'approved',
                        $result['product']->name
                    )
                );
            }
        } catch (Throwable $e) {
            report($e);
            $notificationFailed = true;
        }

        $redirect = redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk berhasil disetujui dan dipublikasikan.');

        if ($notificationFailed) {
            $redirect->with(
                'warning',
                'Produk berhasil dipublikasikan, tetapi notifikasi pemilik toko gagal dikirim.'
            );
        }

        return $redirect;
    }

    /**
     * Menolak pengajuan produk.
     */
    public function reject(Request $request, Product $product)
    {
        $validated = $request->validate([
            'rejection_reason' => [
                'required',
                'string',
                'min:5',
                'max:1000',
            ],
        ]);

        $result = DB::transaction(function () use ($product, $validated) {
            $lockedProduct = Product::query()
                ->whereKey($product->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedProduct->status !== 'pending') {
                return [
                    'error' => 'Produk ini sudah diproses sebelumnya.',
                ];
            }

            $lockedProduct->update([
                'status' => 'rejected',
                'rejection_reason' => $validated['rejection_reason'],
                'published_at' => null,
            ]);

            ProductModerationLog::create([
                'product_id' => $lockedProduct->id,
                'product_name' => $lockedProduct->name,
                'admin_id' => auth()->id(),
                'action' => 'rejected',
                'notes' => $validated['rejection_reason'],
            ]);

            $lockedProduct->load('store.user');

            return [
                'product' => $lockedProduct,
                'user' => $lockedProduct->store?->user,
            ];
        }, 3);

        if (isset($result['error'])) {
            return back()->with('error', $result['error']);
        }

        $notificationFailed = false;

        try {
            if ($result['user']) {
                $result['user']->notify(
                    new ProductModerationStatusNotification(
                        'rejected',
                        $result['product']->name,
                        $validated['rejection_reason']
                    )
                );
            }
        } catch (Throwable $e) {
            report($e);
            $notificationFailed = true;
        }

        $redirect = redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk berhasil ditolak.');

        if ($notificationFailed) {
            $redirect->with(
                'warning',
                'Produk berhasil ditolak, tetapi notifikasi pemilik toko gagal dikirim.'
            );
        }

        return $redirect;
    }
}

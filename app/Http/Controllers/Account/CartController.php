<?php

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\Store;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    public function index()
    {
        $cart = Cart::firstOrCreate([
            'user_id' => auth()->id(),
        ]);

        $cart->load([
            'items.product.store',
            'items.product.images',
            'items.product.bundleItems.component',
        ]);

        return view('account.cart.index', compact('cart'));
    }

    public function store(Request $request, Product $product)
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:999'],
        ]);

        try {
            DB::transaction(function () use ($product, $validated) {
                $cart = Cart::firstOrCreate([
                    'user_id' => auth()->id(),
                ]);

                $cart = Cart::whereKey($cart->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                // Kunci komposisi bundle sebelum produk utama.
                if ($product->type === 'bundle') {
                    DB::table('product_bundle_items')
                        ->where('bundle_product_id', $product->id)
                        ->orderBy('component_product_id')
                        ->lockForUpdate()
                        ->get();
                }

                $lockedProduct = Product::whereKey($product->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $this->validateProductAvailability($lockedProduct);

                $cartItem = CartItem::where('cart_id', $cart->id)
                    ->where('product_id', $lockedProduct->id)
                    ->lockForUpdate()
                    ->first();

                $newQuantity = ($cartItem?->quantity ?? 0)
                    + (int) $validated['quantity'];

                $this->validateQuantity($lockedProduct, $newQuantity);

                if ($cartItem) {
                    $cartItem->update([
                        'quantity' => $newQuantity,
                    ]);
                } else {
                    CartItem::create([
                        'cart_id' => $cart->id,
                        'product_id' => $lockedProduct->id,
                        'quantity' => $validated['quantity'],
                    ]);
                }
            }, 3);
        } catch (\RuntimeException $exception) {
            return back()->with('error', $exception->getMessage());
        }

        return redirect()
            ->route('account.cart.index')
            ->with('success', 'Produk berhasil ditambahkan ke keranjang.');
    }

    public function update(Request $request, CartItem $cartItem)
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:999'],
        ]);

        try {
            DB::transaction(function () use ($cartItem, $validated) {
                $cart = Cart::where('user_id', auth()->id())
                    ->firstOrFail();

                $lockedCartItem = CartItem::whereKey($cartItem->id)
                    ->where('cart_id', $cart->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $productId = $lockedCartItem->product_id;

                // Ambil tipe produk untuk menentukan apakah ada komposisi bundle.
                $productType = Product::whereKey($productId)->value('type');

                if ($productType === 'bundle') {
                    DB::table('product_bundle_items')
                        ->where('bundle_product_id', $productId)
                        ->orderBy('component_product_id')
                        ->lockForUpdate()
                        ->get();
                }

                $lockedProduct = Product::whereKey($productId)
                    ->lockForUpdate()
                    ->firstOrFail();

                $this->validateProductAvailability($lockedProduct);

                $this->validateQuantity(
                    $lockedProduct,
                    (int) $validated['quantity']
                );

                $lockedCartItem->update([
                    'quantity' => $validated['quantity'],
                ]);
            }, 3);
        } catch (\RuntimeException $exception) {
            return back()->with('error', $exception->getMessage());
        }

        return back()->with('success', 'Jumlah produk berhasil diperbarui.');
    }

    public function destroy(CartItem $cartItem)
    {
        DB::transaction(function () use ($cartItem) {
            $cart = Cart::where('user_id', auth()->id())
                ->firstOrFail();

            $lockedCartItem = CartItem::whereKey($cartItem->id)
                ->where('cart_id', $cart->id)
                ->lockForUpdate()
                ->firstOrFail();

            $lockedCartItem->delete();
        }, 3);

        return back()->with('success', 'Produk dihapus dari keranjang.');
    }

    /**
     * Memastikan produk dan toko masih tersedia.
     */
    private function validateProductAvailability(Product $product): void
    {
        if ($product->status !== 'published') {
            throw new \RuntimeException('Produk tidak tersedia.');
        }

        $store = Store::whereKey($product->store_id)
            ->lockForUpdate()
            ->first();

        if (!$store || $store->status !== 'active') {
            throw new \RuntimeException('Toko sudah tidak tersedia.');
        }

        if ((int) $store->user_id === (int) auth()->id()) {
            throw new \RuntimeException(
                'Kamu tidak bisa membeli produk dari tokomu sendiri.'
            );
        }
    }

    /**
     * Memvalidasi jumlah barang atau bundle berdasarkan stok terkini.
     */
    private function validateQuantity(Product $product, int $quantity): void
    {
        if ($product->type === 'service') {
            if ($quantity !== 1) {
                throw new \RuntimeException(
                    'Layanan hanya dapat dibeli satu kali.'
                );
            }

            return;
        }

        if ($product->type === 'goods') {
            if (
                $product->stock === null ||
                $quantity > (int) $product->stock
            ) {
                throw new \RuntimeException(
                    'Jumlah melebihi stok yang tersedia.'
                );
            }

            return;
        }

        if ($product->type === 'bundle') {
            $this->validateBundleStock($product, $quantity);
            return;
        }

        throw new \RuntimeException('Jenis produk tidak valid.');
    }

    /**
     * Mengunci dan memvalidasi seluruh komponen bundle.
     */
    private function validateBundleStock(Product $product, int $quantity): void
    {
        $bundleItems = DB::table('product_bundle_items')
            ->where('bundle_product_id', $product->id)
            ->orderBy('component_product_id')
            ->get();

        if ($bundleItems->isEmpty()) {
            throw new \RuntimeException(
                'Bundle tidak memiliki komponen yang valid.'
            );
        }

        $componentIds = $bundleItems
            ->pluck('component_product_id')
            ->unique()
            ->sort()
            ->values();

        $components = Product::whereIn('id', $componentIds)
            ->orderBy('id')
            ->lockForUpdate()
            ->get()
            ->keyBy('id');

        if ($components->count() !== $componentIds->count()) {
            throw new \RuntimeException(
                'Ada komponen bundle yang sudah tidak tersedia.'
            );
        }

        $availableStocks = [];

        foreach ($bundleItems as $item) {
            $component = $components->get($item->component_product_id);

            if (
                !$component ||
                (int) $component->store_id !== (int) $product->store_id ||
                $component->type !== 'goods' ||
                $component->status !== 'published' ||
                $component->stock === null ||
                (int) $component->stock < 1 ||
                (int) $item->quantity < 1
            ) {
                throw new \RuntimeException(
                    'Komponen bundle sudah tidak tersedia atau stoknya habis.'
                );
            }

            $availableStocks[] = intdiv(
                (int) $component->stock,
                (int) $item->quantity
            );
        }

        $availableStock = min($availableStocks);

        if ($quantity > $availableStock) {
            throw new \RuntimeException(
                'Stok bundle tidak mencukupi. Stok tersedia: '
                . $availableStock . ' bundle.'
            );
        }
    }
}

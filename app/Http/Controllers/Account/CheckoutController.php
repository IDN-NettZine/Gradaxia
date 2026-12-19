<?php

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderItemBundleItem;
use App\Models\Payment;
use App\Models\Product;
use App\Models\StockMovement;
use App\Models\Store;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use App\Notifications\NewOrderNotification;
use Throwable;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = Cart::where('user_id', auth()->id())
            ->with([
                'items.product.store',
                'items.product.images',
                'items.product.bundleItems.component',
            ])
            ->first();

        if (!$cart || $cart->items->isEmpty()) {
            return redirect()
                ->route('account.cart.index')
                ->with('error', 'Keranjang kamu masih kosong.');
        }

        $items = $cart->items->filter(
            fn($item) => $item->product !== null
        );

        if ($items->isEmpty()) {
            return redirect()
                ->route('account.cart.index')
                ->with('error', 'Tidak ada produk yang tersedia di keranjang.');
        }

        // Hitung total menggunakan integer sen.
        $totalCents = 0;

        foreach ($items as $item) {
            $priceCents = $this->moneyToCents($item->product->price);

            $totalCents += $priceCents * (int) $item->quantity;
        }

        $total = $this->centsToMoney($totalCents);

        return view('account.checkout.index', [
            'cart' => $cart,
            'items' => $items,
            'total' => $total,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'meetup_location' => ['required', 'string', 'max:255'],
            'meetup_at' => ['required', 'date', 'after:now'],
            'meetup_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $user = $request->user();

        $cart = Cart::where('user_id', $user->id)->first();

        if (!$cart) {
            throw ValidationException::withMessages([
                'cart' => 'Keranjang belanja kosong.',
            ]);
        }

        $orderIds = DB::transaction(function () use ($cart, $user, $validated) {

            // 1. Kunci seluruh item keranjang.
            $cartItems = $cart->items()
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            if ($cartItems->isEmpty()) {
                throw ValidationException::withMessages([
                    'cart' => 'Keranjang belanja kosong.',
                ]);
            }

            $cartProductIds = $cartItems
                ->pluck('product_id')
                ->unique()
                ->values();

            // 2. Identifikasi produk yang berada di keranjang.
            $initialProducts = Product::whereIn('id', $cartProductIds)
                ->get()
                ->keyBy('id');

            foreach ($cartItems as $item) {
                if (!$initialProducts->has($item->product_id)) {
                    throw ValidationException::withMessages([
                        'cart' => 'Ada produk dalam keranjang yang sudah tidak tersedia.',
                    ]);
                }
            }

            $bundleProductIds = $initialProducts
                ->filter(fn($product) => $product->type === 'bundle')
                ->keys();

            // 3. Ambil dan kunci komponen bundle.
            $bundleComponents = collect();

            if ($bundleProductIds->isNotEmpty()) {
                $bundleComponents = DB::table('product_bundle_items')
                    ->whereIn('bundle_product_id', $bundleProductIds)
                    ->orderBy('bundle_product_id')
                    ->orderBy('component_product_id')
                    ->lockForUpdate()
                    ->get()
                    ->groupBy('bundle_product_id');

                foreach ($bundleProductIds as $bundleId) {
                    if (
                        !$bundleComponents->has($bundleId) ||
                        $bundleComponents[$bundleId]->isEmpty()
                    ) {
                        throw ValidationException::withMessages([
                            'cart' => 'Salah satu bundle tidak memiliki komponen.',
                        ]);
                    }
                }
            }

            // 4. Gabungkan ID produk utama dan komponen bundle.
            $componentIds = $bundleComponents
                ->flatten()
                ->pluck('component_product_id');

            $allProductIds = $cartProductIds
                ->merge($componentIds)
                ->unique()
                ->sort()
                ->values();

            // Kunci semua produk berdasarkan urutan ID.
            $products = Product::with('images')
                ->whereIn('id', $allProductIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $cartProducts = [];

            // 5. Validasi produk utama.
            foreach ($cartItems as $item) {
                $product = $products->get($item->product_id);

                if (!$product) {
                    throw ValidationException::withMessages([
                        'cart' => 'Ada produk dalam keranjang yang sudah tidak tersedia.',
                    ]);
                }

                if ($product->status !== 'published') {
                    throw ValidationException::withMessages([
                        'cart' => "Produk {$product->name} sudah tidak tersedia.",
                    ]);
                }

                if ($item->quantity < 1) {
                    throw ValidationException::withMessages([
                        'cart' => 'Jumlah pembelian tidak valid.',
                    ]);
                }

                if (
                    $product->type === 'service' &&
                    $item->quantity !== 1
                ) {
                    throw ValidationException::withMessages([
                        'cart' => 'Jumlah pembelian jasa harus satu.',
                    ]);
                }

                $cartProducts[$item->id] = $product;
            }

            // 6. Kunci seluruh toko yang terlibat.
            $storeIds = collect($cartProducts)
                ->map(fn($product) => $product->store_id)
                ->unique()
                ->sort()
                ->values();

            $stores = Store::whereIn('id', $storeIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            // Validasi status toko dan kepemilikan.
            foreach ($cartItems as $item) {
                $product = $cartProducts[$item->id];

                $store = $stores->get($product->store_id);

                if (!$store || $store->status !== 'active') {
                    throw ValidationException::withMessages([
                        'cart' => "Toko untuk produk {$product->name} sudah tidak aktif.",
                    ]);
                }

                if ((int) $store->user_id === (int) $user->id) {
                    throw ValidationException::withMessages([
                        'cart' => 'Kamu tidak dapat membeli produk milik tokomu sendiri.',
                    ]);
                }
            }

            /*
             * 7. Hitung seluruh kebutuhan stok.
             *
             * Satu produk bisa dibeli langsung sekaligus
             * menjadi komponen bundle.
             * Karena itu, seluruh kebutuhan digabung
             * berdasarkan product_id.
             */
            $requiredStock = [];

            foreach ($cartItems as $item) {
                $product = $cartProducts[$item->id];

                // Pembelian barang secara langsung.
                if ($product->type === 'goods') {
                    $requiredStock[$product->id] =
                        ($requiredStock[$product->id] ?? 0)
                        + (int) $item->quantity;
                }

                // Pembelian komponen melalui bundle.
                if ($product->type === 'bundle') {
                    foreach ($bundleComponents[$product->id] as $component) {
                        $componentId = $component->component_product_id;

                        $required = (int) $component->quantity
                            * (int) $item->quantity;

                        $requiredStock[$componentId] =
                            ($requiredStock[$componentId] ?? 0)
                            + $required;
                    }
                }
            }

            // 8. Validasi stok gabungan.
            foreach ($requiredStock as $productId => $required) {
                $stockProduct = $products->get($productId);

                if (
                    !$stockProduct ||
                    $stockProduct->type !== 'goods' ||
                    $stockProduct->status !== 'published' ||
                    $stockProduct->stock === null
                ) {
                    throw ValidationException::withMessages([
                        'cart' => 'Salah satu barang atau komponen bundle tidak tersedia.',
                    ]);
                }

                if ((int) $stockProduct->stock < $required) {
                    throw ValidationException::withMessages([
                        'cart' => "Stok {$stockProduct->name} tidak mencukupi. Dibutuhkan {$required}, tersedia {$stockProduct->stock}.",
                    ]);
                }
            }

            // 9. Validasi komponen harus berasal dari toko bundle.
            foreach ($cartItems as $item) {
                $bundle = $cartProducts[$item->id];

                if ($bundle->type !== 'bundle') {
                    continue;
                }

                foreach ($bundleComponents[$bundle->id] as $component) {
                    $componentProduct = $products->get(
                        $component->component_product_id
                    );

                    if (
                        !$componentProduct ||
                        $componentProduct->type !== 'goods' ||
                        (int) $componentProduct->store_id !== (int) $bundle->store_id
                    ) {
                        throw ValidationException::withMessages([
                            'cart' => 'Komponen bundle tidak valid atau tidak berasal dari toko yang sama.',
                        ]);
                    }
                }
            }

            // 10. Kelompokkan item berdasarkan toko.
            $groupedItems = $cartItems->groupBy(
                fn($item) => $cartProducts[$item->id]->store_id
            );

            $createdOrderIds = [];

            // Mencatat order untuk setiap produk yang stoknya berkurang.
            $stockOrderIds = [];

            foreach ($groupedItems as $storeId => $items) {

                // Hitung subtotal menggunakan integer sen.
                $subtotalCents = 0;

                foreach ($items as $item) {
                    $product = $cartProducts[$item->id];

                    $priceCents = $this->moneyToCents($product->price);

                    $subtotalCents += $priceCents * (int) $item->quantity;
                }

                $subtotal = $this->centsToMoney($subtotalCents);

                // Buat satu pesanan untuk setiap toko.
                $order = Order::create([
                    'buyer_id' => $user->id,
                    'store_id' => $storeId,
                    'order_number' => 'GRX-' . strtoupper(Str::random(12)),
                    'subtotal' => $subtotal,
                    'total_amount' => $subtotal,
                    'status' => 'pending',
                    'meetup_location' => $validated['meetup_location'],
                    'meetup_at' => $validated['meetup_at'],
                    'meetup_notes' => $validated['meetup_notes'] ?? null,
                ]);

                foreach ($items as $item) {
                    $product = $cartProducts[$item->id];

                    $primaryImage = $product->images
                        ->firstWhere('is_primary', true)
                        ?? $product->images->first();

                    $priceCents = $this->moneyToCents($product->price);

                    $itemSubtotal = $this->centsToMoney(
                        $priceCents * (int) $item->quantity
                    );

                    // Simpan snapshot produk.
                    $orderItem = OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $product->id,
                        'product_name' => $product->name,
                        'product_image' => $primaryImage?->image_path,
                        'product_type' => $product->type,
                        'price' => $product->price,
                        'quantity' => $item->quantity,
                        'subtotal' => $itemSubtotal,
                    ]);

                    // Catat order produk barang yang dibeli langsung.
                    if ($product->type === 'goods') {
                        $stockOrderIds[$product->id] = $order->id;
                    }

                    // Simpan snapshot komponen bundle.
                    if ($product->type === 'bundle') {
                        foreach ($bundleComponents[$product->id] as $component) {
                            $componentProduct = $products->get(
                                $component->component_product_id
                            );

                            $componentImage = $componentProduct->images
                                ->firstWhere('is_primary', true)
                                ?? $componentProduct->images->first();

                            OrderItemBundleItem::create([
                                'order_item_id' => $orderItem->id,
                                'component_product_id' => $componentProduct->id,
                                'product_name' => $componentProduct->name,
                                'product_image' => $componentImage?->image_path,
                                'quantity_per_bundle' => $component->quantity,
                            ]);

                            $stockOrderIds[$componentProduct->id] = $order->id;
                        }
                    }
                }

                // Buat pembayaran COD.
                Payment::create([
                    'order_id' => $order->id,
                    'amount' => $order->total_amount,
                    'payment_method' => 'cod',
                    'status' => 'pending',
                ]);

                $createdOrderIds[] = $order->id;
            }

            /*
             * 11. Kurangi stok setiap produk tepat satu kali.
             * Nilai kebutuhan sudah menggabungkan pembelian
             * langsung dan kebutuhan komponen bundle.
             */
            foreach ($requiredStock as $productId => $required) {
                $stockProduct = $products->get($productId);

                $stockBefore = (int) $stockProduct->stock;
                $stockAfter = $stockBefore - $required;

                $stockProduct->update([
                    'stock' => $stockAfter,
                ]);

                StockMovement::create([
                    'product_id' => $productId,
                    'actor_id' => $user->id,
                    'order_id' => $stockOrderIds[$productId] ?? null,
                    'movement_type' => 'checkout',
                    'quantity_change' => -$required,
                    'stock_before' => $stockBefore,
                    'stock_after' => $stockAfter,
                    'note' => 'Pengurangan stok checkout, termasuk pembelian langsung dan komponen bundle.',
                ]);
            }

            // 12. Kosongkan keranjang setelah seluruh proses berhasil.
            $cart->items()->delete();

            return $createdOrderIds;

        }, 3);

        /*
         * Notifikasi dikirim setelah transaksi checkout berhasil.
         * Setiap pemilik toko menerima notifikasi pesanan tokonya.
         */
        $orders = Order::with([
            'store.user',
            'buyer',
        ])->whereIn('id', $orderIds)->get();

        foreach ($orders as $order) {
            try {
                $seller = $order->store?->user;

                if ($seller) {
                    $seller->notify(
                        new NewOrderNotification($order)
                    );
                }
            } catch (Throwable $e) {
                report($e);
            }
        }

        return redirect()
            ->route('account.checkout.success', [
                'orders' => implode(',', $orderIds),
            ])
            ->with('success', 'Checkout berhasil. Pesanan kamu sudah dibuat.');
    }

    public function success(Request $request)
    {
        $orderIds = collect(
            explode(',', (string) $request->query('orders'))
        )
            ->filter(fn($id) => ctype_digit($id))
            ->values();

        $orders = Order::with(['items', 'payment', 'store'])
            ->where('buyer_id', auth()->id())
            ->whereIn('id', $orderIds)
            ->get();

        if ($orders->isEmpty()) {
            abort(404);
        }

        return view('account.checkout.success', compact('orders'));
    }

    /**
     * Mengubah nominal desimal menjadi integer sen.
     * Contoh: 15000.50 menjadi 1500050.
     */
    private function moneyToCents($amount): int
    {
        $amount = (string) $amount;

        if (!preg_match('/^(\d+)(?:\.(\d{1,2}))?$/', $amount, $matches)) {
            throw new \InvalidArgumentException(
                'Format nominal uang tidak valid.'
            );
        }

        $whole = (int) $matches[1];

        $fraction = str_pad(
            $matches[2] ?? '0',
            2,
            '0'
        );

        return ($whole * 100) + (int) $fraction;
    }

    /**
     * Mengubah integer sen menjadi nominal desimal.
     * Contoh: 1500050 menjadi "15000.50".
     */
    private function centsToMoney(int $cents): string
    {
        $whole = intdiv($cents, 100);

        $fraction = str_pad(
            (string) ($cents % 100),
            2,
            '0',
            STR_PAD_LEFT
        );

        return $whole . '.' . $fraction;
    }
}

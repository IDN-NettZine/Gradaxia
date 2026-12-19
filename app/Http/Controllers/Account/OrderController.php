<?php

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\StockMovement;
use App\Notifications\OrderStatusNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Throwable;

class OrderController extends Controller
{
    // Daftar pesanan sebagai pembeli.
    public function index()
    {
        $orders = Order::with(['store', 'items', 'payment'])
            ->where('buyer_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('account.orders.index', compact('orders'));
    }

    // Daftar pesanan masuk sebagai penjual.
    public function incoming()
    {
        $store = auth()->user()->store;

        if (!$store) {
            abort(403, 'Kamu belum memiliki toko.');
        }

        $orders = Order::with(['buyer', 'items', 'payment'])
            ->where('store_id', $store->id)
            ->latest()
            ->paginate(10);

        return view('account.orders.incoming', compact('orders'));
    }

    // Detail pesanan.
    public function show(Order $order)
    {
        $user = auth()->user();

        $isBuyer = (int) $order->buyer_id === (int) $user->id;

        $isSeller = $user->store &&
            (int) $order->store_id === (int) $user->store->id;

        abort_unless($isBuyer || $isSeller, 403);

        $order->load([
            'buyer',
            'store.user',
            'items.bundleItems',
            'items.productReview',
            'storeReview',
            'payment',
        ]);

        return view('account.orders.show', compact('order'));
    }

    // Penjual memperbarui status pesanan.
    public function updateStatus(Request $request, Order $order)
    {
        $store = $request->user()->store;

        abort_unless(
            $store && (int) $order->store_id === (int) $store->id,
            403
        );

        $validated = $request->validate([
            'status' => [
                'required',
                'in:confirmed,ready_for_meetup,completed',
            ],
        ]);

        $result = DB::transaction(function () use ($order, $validated, $request) {
            // Kunci pesanan.
            $lockedOrder = Order::whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            $transitions = [
                'pending' => 'confirmed',
                'confirmed' => 'ready_for_meetup',
                'ready_for_meetup' => 'completed',
            ];

            $nextStatus = $transitions[$lockedOrder->status] ?? null;

            if (
                !$nextStatus ||
                $validated['status'] !== $nextStatus
            ) {
                throw ValidationException::withMessages([
                    'status' => 'Perubahan status pesanan tidak valid.',
                ]);
            }

            // Kunci record pembayaran.
            $payment = $lockedOrder->payment()
                ->lockForUpdate()
                ->first();

            // Setiap pesanan wajib mempunyai payment pending.
            if (!$payment || $payment->status !== 'pending') {
                throw ValidationException::withMessages([
                    'payment' => 'Pembayaran tidak ditemukan atau sudah diproses.',
                ]);
            }

            // Penjual mengonfirmasi uang diterima saat meetup.
            if ($nextStatus === 'completed') {
                $payment->update([
                    'status' => 'paid',
                    'verified_by' => $request->user()->id,
                    'paid_at' => now(),
                ]);
            }

            $lockedOrder->update([
                'status' => $nextStatus,
            ]);

            return [
                'order_id' => $lockedOrder->id,
                'status' => $nextStatus,
            ];
        }, 3);

        // Kirim notifikasi setelah transaksi berhasil.
        $notificationFailed = false;

        try {
            $updatedOrder = Order::with('buyer')
                ->findOrFail($result['order_id']);

            $updatedOrder->buyer->notify(
                new OrderStatusNotification(
                    $updatedOrder,
                    $result['status'],
                    $request->user()->name
                )
            );
        } catch (Throwable $e) {
            report($e);
            $notificationFailed = true;
        }

        $redirect = back()->with(
            'success',
            'Status pesanan berhasil diperbarui.'
        );

        if ($notificationFailed) {
            $redirect->with(
                'warning',
                'Status berhasil diperbarui, tetapi notifikasi pembeli gagal dikirim.'
            );
        }

        return $redirect;
    }

    // Pembeli atau penjual membatalkan pesanan.
    public function cancel(Request $request, Order $order)
    {
        $validated = $request->validate([
            'cancellation_reason' => [
                'required',
                'string',
                'min:5',
                'max:1000',
            ],
        ]);

        $user = $request->user();
        $store = $user->store;

        $isBuyer = (int) $order->buyer_id === (int) $user->id;

        $isSeller = $store &&
            (int) $order->store_id === (int) $store->id;

        abort_unless($isBuyer || $isSeller, 403);

        $result = DB::transaction(function () use ($order, $user, $validated, $isBuyer) {
            // 1. Kunci pesanan.
            $lockedOrder = Order::whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Pastikan status pesanan masih dapat dibatalkan.
            if (
                !in_array(
                    $lockedOrder->status,
                    ['pending', 'confirmed', 'ready_for_meetup'],
                    true
                )
            ) {
                throw ValidationException::withMessages([
                    'order' => 'Pesanan ini tidak dapat dibatalkan.',
                ]);
            }

            // 2. Kunci record pembayaran.
            $payment = $lockedOrder->payment()
                ->lockForUpdate()
                ->first();

            // Payment wajib ditemukan dan masih pending.
            if (!$payment || $payment->status !== 'pending') {
                throw ValidationException::withMessages([
                    'payment' => 'Pembayaran tidak ditemukan atau sudah diproses. Pesanan tidak dapat dibatalkan.',
                ]);
            }

            // Ambil item dan komponen bundle.
            $lockedOrder->load([
                'items.bundleItems',
            ]);

            /*
             * 3. Hitung total stok yang harus dikembalikan.
             */
            $restoreStock = [];

            foreach ($lockedOrder->items as $item) {
                // Barang yang dibeli langsung.
                if (
                    $item->product_type === 'goods' &&
                    $item->product_id
                ) {
                    $productId = $item->product_id;

                    $restoreStock[$productId] =
                        ($restoreStock[$productId] ?? 0)
                        + $item->quantity;
                }

                // Komponen dari bundle.
                if ($item->product_type === 'bundle') {
                    foreach ($item->bundleItems as $bundleItem) {
                        if (!$bundleItem->component_product_id) {
                            continue;
                        }

                        $componentId = $bundleItem->component_product_id;

                        $quantity =
                            $bundleItem->quantity_per_bundle * $item->quantity;

                        $restoreStock[$componentId] =
                            ($restoreStock[$componentId] ?? 0)
                            + $quantity;
                    }
                }
            }

            /*
             * 4. Kunci seluruh produk berdasarkan urutan ID.
             */
            $products = collect();

            if (!empty($restoreStock)) {
                $products = Product::withTrashed()
                    ->whereIn('id', array_keys($restoreStock))
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');
            }

            /*
             * 5. Kembalikan stok dan catat StockMovement.
             */
            foreach ($restoreStock as $productId => $quantity) {
                $product = $products->get($productId);

                if (!$product) {
                    throw ValidationException::withMessages([
                        'stock' => 'Produk tidak ditemukan. Pengembalian stok dibatalkan.',
                    ]);
                }

                if ($product->stock === null) {
                    throw ValidationException::withMessages([
                        'stock' => "Stok {$product->name} tidak valid.",
                    ]);
                }

                $stockBefore = (int) $product->stock;
                $stockAfter = $stockBefore + $quantity;

                $product->update([
                    'stock' => $stockAfter,
                ]);

                StockMovement::create([
                    'product_id' => $product->id,
                    'actor_id' => $user->id,
                    'order_id' => $lockedOrder->id,
                    'movement_type' => 'cancellation_restore',
                    'quantity_change' => $quantity,
                    'stock_before' => $stockBefore,
                    'stock_after' => $stockAfter,
                    'note' => 'Pengembalian stok akibat pembatalan pesanan.',
                ]);
            }

            /*
             * 6. Ubah status pesanan dan pembayaran.
             */
            $lockedOrder->update([
                'status' => 'cancelled',
                'cancelled_by' => $user->id,
                'cancellation_reason' => $validated['cancellation_reason'],
                'cancelled_at' => now(),
            ]);

            $payment->update([
                'status' => 'cancelled',
            ]);

            return [
                'order_id' => $lockedOrder->id,
                'cancelled_by_buyer' => $isBuyer,
            ];
        }, 3);

        /*
         * 7. Kirim notifikasi setelah transaksi berhasil.
         *
         * Pembeli membatalkan -> penjual menerima notifikasi.
         * Penjual membatalkan -> pembeli menerima notifikasi.
         */
        $notificationFailed = false;

        try {
            $cancelledOrder = Order::with([
                'buyer',
                'store.user',
            ])->findOrFail($result['order_id']);

            $recipient = $result['cancelled_by_buyer']
                ? $cancelledOrder->store?->user
                : $cancelledOrder->buyer;

            if ($recipient) {
                $notificationStatus = $result['cancelled_by_buyer']
                    ? 'cancelled_by_buyer'
                    : 'cancelled_by_seller';

                $recipient->notify(
                    new OrderStatusNotification(
                        $cancelledOrder,
                        $notificationStatus,
                        $user->name,
                        $validated['cancellation_reason']
                    )
                );
            }
        } catch (Throwable $e) {
            report($e);
            $notificationFailed = true;
        }

        $redirect = back()->with(
            'success',
            'Pesanan berhasil dibatalkan dan stok telah dikembalikan.'
        );

        if ($notificationFailed) {
            $redirect->with(
                'warning',
                'Pesanan berhasil dibatalkan, tetapi notifikasi penerima gagal dikirim.'
            );
        }

        return $redirect;
    }
}

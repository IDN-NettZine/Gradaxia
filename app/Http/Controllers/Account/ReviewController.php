<?php

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\ProductReview;
use App\Models\StoreReview;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ReviewController extends Controller
{
    // Menyimpan ulasan produk.
    public function storeProduct(Request $request, OrderItem $orderItem)
    {
        $validated = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['nullable', 'string', 'max:2000'],
        ]);

        DB::transaction(function () use ($request, $orderItem, $validated) {

            $item = OrderItem::with('order')
                ->whereKey($orderItem->id)
                ->lockForUpdate()
                ->firstOrFail();

            $order = $item->order;

            if (
                !$order ||
                (int) $order->buyer_id !== (int) $request->user()->id
            ) {
                abort(403, 'Kamu tidak memiliki akses untuk mengulas produk ini.');
            }

            if ($order->status !== 'completed') {
                throw ValidationException::withMessages([
                    'review' => 'Kamu hanya bisa mengulas produk dari pesanan yang selesai.',
                ]);
            }


            if ($item->productReview()->exists()) {
                throw ValidationException::withMessages([
                    'review' => 'Produk ini sudah pernah kamu ulas.',
                ]);
            }

            $item->productReview()->create([
                'rating' => $validated['rating'],
                'comment' => $validated['comment'] ?? null,
            ]);
        }, 3);

        return back()->with('success', 'Ulasan produk berhasil dikirim.');
    }

    // Menyimpan ulasan toko.
    public function storeStore(Request $request, Order $order)
    {
        $validated = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['nullable', 'string', 'max:2000'],
        ]);

        DB::transaction(function () use ($request, $order, $validated) {

            $lockedOrder = Order::whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ((int) $lockedOrder->buyer_id !== (int) $request->user()->id) {
                abort(403, 'Kamu tidak memiliki akses untuk mengulas toko ini.');
            }

            if ($lockedOrder->status !== 'completed') {
                throw ValidationException::withMessages([
                    'review' => 'Kamu hanya bisa mengulas toko dari pesanan yang selesai.',
                ]);
            }

            if ($lockedOrder->storeReview()->exists()) {
                throw ValidationException::withMessages([
                    'review' => 'Toko ini sudah pernah kamu ulas untuk pesanan tersebut.',
                ]);
            }

            $lockedOrder->storeReview()->create([
                'rating' => $validated['rating'],
                'comment' => $validated['comment'] ?? null,
            ]);
        }, 3);

        return back()->with('success', 'Ulasan toko berhasil dikirim.');
    }
}

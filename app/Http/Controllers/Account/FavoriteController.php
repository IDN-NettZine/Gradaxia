<?php

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use App\Models\Favorite;
use App\Models\Product;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    public function index(Request $request)
    {
        $favorites = Favorite::with([
            'product' => function ($query) {
                $query->with(['store', 'category', 'images', 'bundleItems.component'])
                    ->withAvg([
                        'productReviews' => fn ($q) => $q->where('is_hidden', false),
                    ], 'rating')
                    ->withCount([
                        'productReviews' => fn ($q) => $q->where('is_hidden', false),
                    ]);
            },
        ])
            ->where('user_id', $request->user()->id)
            ->latest()
            ->paginate(12);

        return view('account.wishlist.index', compact('favorites'));
    }

    public function toggle(Request $request, Product $product)
    {
        abort_unless(
            $product->status === 'published' && $product->store && $product->store->status === 'active',
            404
        );

        $existing = Favorite::where('user_id', $request->user()->id)
            ->where('product_id', $product->id)
            ->first();

        if ($existing) {
            $existing->delete();
            $favorited = false;
            $message = 'Produk dihapus dari wishlist.';
        } else {
            Favorite::create([
                'user_id' => $request->user()->id,
                'product_id' => $product->id,
            ]);
            $favorited = true;
            $message = 'Produk disimpan ke wishlist.';
        }

        if ($request->expectsJson()) {
            return response()->json([
                'favorited' => $favorited,
                'message' => $message,
            ]);
        }

        return back()->with('success', $message);
    }
}

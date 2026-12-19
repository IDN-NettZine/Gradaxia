<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class MarketplaceController extends Controller
{
    /**
     * Menampilkan daftar produk marketplace.
     */
    public function index(Request $request)
    {
        $query = Product::with([
            'store' => function ($query) {
                $query->withAvg([
                    'reviews' => function ($reviewQuery) {
                        $reviewQuery->where('is_hidden', false);
                    }
                ], 'rating')
                    ->withCount([
                        'reviews' => function ($reviewQuery) {
                            $reviewQuery->where('is_hidden', false);
                        }
                    ]);
            },
            'category',
            'images',
            'bundleItems.component',
        ])
            ->withAvg([
                'productReviews' => function ($reviewQuery) {
                    $reviewQuery->where('is_hidden', false);
                }
            ], 'rating')
            ->withCount([
                'productReviews' => function ($reviewQuery) {
                    $reviewQuery->where('is_hidden', false);
                }
            ])
            ->where('status', 'published')
            ->whereHas('store', function ($query) {
                $query->where('status', 'active');
            });

        // Pencarian produk
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Filter kategori
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        // Filter jenis produk
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // Ambil produk dengan pagination
        $products = $query->latest()
            ->paginate(12)
            ->withQueryString();

        // Ambil kategori aktif
        $categories = Category::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('marketplace.index', compact(
            'products',
            'categories'
        ));
    }

    /**
     * Menampilkan detail produk.
     */
    public function show(Product $product)
    {
        // Pastikan produk dan toko masih tersedia.
        abort_unless(
            $product->status === 'published' &&
            $product->store &&
            $product->store->status === 'active',
            404
        );

        // Load relasi produk.
        $product->load([
            'store' => function ($query) {
                $query->withAvg([
                    'reviews' => function ($reviewQuery) {
                        $reviewQuery->where('is_hidden', false);
                    }
                ], 'rating')
                    ->withCount([
                        'reviews' => function ($reviewQuery) {
                            $reviewQuery->where('is_hidden', false);
                        }
                    ]);
            },
            'category',
            'images',
            'bundleItems.component',
        ]);

        // Agregasi rating produk.
        $product->loadAvg([
            'productReviews' => function ($reviewQuery) {
                $reviewQuery->where('is_hidden', false);
            }
        ], 'rating');

        $product->loadCount([
            'productReviews' => function ($reviewQuery) {
                $reviewQuery->where('is_hidden', false);
            }
        ]);

        // Daftar ulasan produk.
        $productReviews = $product->productReviews()
            ->where('is_hidden', false)
            ->with('orderItem.order.buyer')
            ->latest()
            ->paginate(5, ['*'], 'product_reviews_page');

        // Daftar ulasan toko.
        $storeReviews = $product->store->reviews()
            ->where('is_hidden', false)
            ->with('order.buyer')
            ->latest()
            ->paginate(5, ['*'], 'store_reviews_page');

        return view('marketplace.show', compact(
            'product',
            'productReviews',
            'storeReviews'
        ));
    }
}

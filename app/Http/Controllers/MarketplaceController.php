<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Favorite;
use App\Models\Order;
use App\Models\Product;
use App\Models\StudyProgram;
use Illuminate\Http\Request;

class MarketplaceController extends Controller
{
    /**
     * Menampilkan katalog publik marketplace (halaman utama & /marketplace).
     */
    public function index(Request $request)
    {
        $query = Product::with([
            'store' => function ($query) {
                $query->with(['user.studentVerification', 'user.studentProfile.studyProgram'])
                    ->withAvg([
                        'reviews' => function ($reviewQuery) {
                            $reviewQuery->where('is_hidden', false);
                        },
                    ], 'rating')
                    ->withCount([
                        'reviews' => function ($reviewQuery) {
                            $reviewQuery->where('is_hidden', false);
                        },
                    ]);
            },
            'category',
            'images',
            'bundleItems.component',
            'targetStudyProgram',
        ])
            ->withAvg([
                'productReviews' => function ($reviewQuery) {
                    $reviewQuery->where('is_hidden', false);
                },
            ], 'rating')
            ->withCount([
                'productReviews' => function ($reviewQuery) {
                    $reviewQuery->where('is_hidden', false);
                },
            ])
            ->where('status', 'published')
            ->whereHas('store', function ($query) {
                $query->where('status', 'active');
            });

        // Pencarian produk
        if ($request->filled('search')) {
            $search = trim((string) $request->search);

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
        if ($request->filled('type') && in_array($request->type, ['goods', 'service', 'bundle'], true)) {
            $query->where('type', $request->type);
        }

        // Filter kondisi (barang baru / bekas)
        if ($request->filled('condition') && in_array($request->condition, ['new', 'used'], true)) {
            $query->where('condition', $request->condition);
        }

        // Filter program studi target
        if ($request->filled('study_program')) {
            $query->where('target_study_program_id', $request->study_program);
        }

        // Filter rentang harga
        if ($request->filled('min_price') && is_numeric($request->min_price)) {
            $query->where('price', '>=', max(0, (float) $request->min_price));
        }

        if ($request->filled('max_price') && is_numeric($request->max_price)) {
            $query->where('price', '<=', max(0, (float) $request->max_price));
        }

        // Sorting
        $sort = $request->query('sort', 'latest');
        match ($sort) {
            'price_asc' => $query->orderBy('price', 'asc'),
            'price_desc' => $query->orderBy('price', 'desc'),
            'rating' => $query->orderByDesc('product_reviews_avg_rating')->latest(),
            default => $query->latest(),
        };

        $products = $query->paginate(12)->withQueryString();

        $categories = Category::where('is_active', true)
            ->withCount([
                'products' => function ($q) {
                    $q->where('status', 'published')
                        ->whereHas('store', fn ($s) => $s->where('status', 'active'));
                },
            ])
            ->orderBy('name')
            ->get();

        $studyPrograms = StudyProgram::orderBy('name')->get();

        $stats = [
            'products' => Product::where('status', 'published')
                ->whereHas('store', fn ($s) => $s->where('status', 'active'))
                ->count(),
            'categories' => $categories->count(),
            'completed_orders' => Order::where('status', 'completed')->count(),
        ];

        $favoriteProductIds = auth()->check()
            ? Favorite::where('user_id', auth()->id())->pluck('product_id')->all()
            : [];

        return view('marketplace.index', compact(
            'products',
            'categories',
            'studyPrograms',
            'stats',
            'favoriteProductIds',
            'sort'
        ));
    }

    /**
     * Menampilkan detail produk.
     */
    public function show(Product $product)
    {
        abort_unless(
            $product->status === 'published' &&
            $product->store &&
            $product->store->status === 'active',
            404
        );

        $product->load([
            'store' => function ($query) {
                $query->with(['user.studentVerification', 'user.studentProfile.studyProgram'])
                    ->withAvg([
                        'reviews' => function ($reviewQuery) {
                            $reviewQuery->where('is_hidden', false);
                        },
                    ], 'rating')
                    ->withCount([
                        'reviews' => function ($reviewQuery) {
                            $reviewQuery->where('is_hidden', false);
                        },
                        'orders as completed_orders_count' => function ($orderQuery) {
                            $orderQuery->where('status', 'completed');
                        },
                        'products as published_products_count' => function ($productQuery) {
                            $productQuery->where('status', 'published');
                        },
                    ]);
            },
            'category',
            'images',
            'bundleItems.component',
            'targetStudyProgram',
        ]);

        $product->loadAvg([
            'productReviews' => function ($reviewQuery) {
                $reviewQuery->where('is_hidden', false);
            },
        ], 'rating');

        $product->loadCount([
            'productReviews' => function ($reviewQuery) {
                $reviewQuery->where('is_hidden', false);
            },
        ]);

        $productReviews = $product->productReviews()
            ->where('is_hidden', false)
            ->with('orderItem.order.buyer')
            ->latest()
            ->paginate(5, ['*'], 'product_reviews_page');

        $storeReviews = $product->store->reviews()
            ->where('is_hidden', false)
            ->with('order.buyer')
            ->latest()
            ->paginate(5, ['*'], 'store_reviews_page');

        $similarProducts = Product::with(['store', 'category', 'images', 'bundleItems.component'])
            ->withAvg([
                'productReviews' => fn ($q) => $q->where('is_hidden', false),
            ], 'rating')
            ->where('status', 'published')
            ->where('id', '!=', $product->id)
            ->where(function ($q) use ($product) {
                $q->where('category_id', $product->category_id)
                    ->orWhere('type', $product->type);
            })
            ->whereHas('store', fn ($s) => $s->where('status', 'active'))
            ->latest()
            ->limit(4)
            ->get();

        $isFavorited = auth()->check()
            ? Favorite::where('user_id', auth()->id())->where('product_id', $product->id)->exists()
            : false;

        return view('marketplace.show', compact(
            'product',
            'productReviews',
            'storeReviews',
            'similarProducts',
            'isFavorited'
        ));
    }
}

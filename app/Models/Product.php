<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Product extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'store_id',
        'category_id',
        'target_study_program_id',
        'name',
        'slug',
        'description',
        'type',
        'price',
        'stock',
        'condition',
        'status',
        'rejection_reason',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'stock' => 'integer',
            'published_at' => 'datetime',
        ];
    }

    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class);
    }

    public function favorites(): HasMany
    {
        return $this->hasMany(Favorite::class);
    }

    public function cartItems(): HasMany
    {
        return $this->hasMany(CartItem::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function conversations(): HasMany
    {
        return $this->hasMany(Conversation::class);
    }

    public function moderationLogs(): HasMany
    {
        return $this->hasMany(ProductModerationLog::class);
    }

    public function bundleItems(): HasMany
    {
        return $this->hasMany(
            ProductBundleItem::class,
            'bundle_product_id'
        );
    }

    public function usedInBundles(): HasMany
    {
        return $this->hasMany(
            ProductBundleItem::class,
            'component_product_id'
        );
    }

    public function targetStudyProgram(): BelongsTo
    {
        return $this->belongsTo(
            StudyProgram::class,
            'target_study_program_id'
        );
    }

    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }

    /**
     * Semua ulasan produk.
     * Digunakan untuk kebutuhan internal, admin, dan pelaporan.
     */
    public function productReviews(): HasManyThrough
    {
        return $this->hasManyThrough(
            ProductReview::class,
            OrderItem::class,
            'product_id',
            'order_item_id',
            'id',
            'id'
        );
    }

    /**
     * Hanya ulasan yang masih ditampilkan kepada pengguna.
     */
    public function visibleProductReviews(): HasManyThrough
    {
        return $this->hasManyThrough(
            ProductReview::class,
            OrderItem::class,
            'product_id',
            'order_item_id',
            'id',
            'id'
        )->where('product_reviews.is_hidden', false);
    }



    public function getAvailableStockAttribute(): ?int
    {
        if ($this->type === 'goods') {
            return max(0, (int) $this->stock);
        }

        if ($this->type === 'service') {
            return null;
        }

        if ($this->type !== 'bundle') {
            return 0;
        }

        // Gunakan relasi yang sudah di-load jika tersedia.
        $components = $this->relationLoaded('bundleItems')
            ? $this->bundleItems
            : $this->bundleItems()->with('component')->get();

        if ($components->isEmpty()) {
            return 0;
        }

        $availableStocks = [];

        foreach ($components as $item) {
            $component = $item->component;

            if (
                !$component ||
                $component->type !== 'goods' ||
                $component->status !== 'published' ||
                (int) $component->store_id !== (int) $this->store_id ||
                $component->stock === null ||
                $item->quantity < 1
            ) {
                return 0;
            }

            $availableStocks[] = intdiv(
                (int) $component->stock,
                (int) $item->quantity
            );
        }

        return min($availableStocks);
    }


}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Store extends Model
{
    protected $fillable = [
        'user_id',
        'store_name',
        'slug',
        'description',
        'logo',
        'status',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    /**
     * Semua ulasan toko.
     * Digunakan untuk kebutuhan internal, admin, dan pelaporan.
     */
    public function reviews(): HasManyThrough
    {
        return $this->hasManyThrough(
            StoreReview::class,
            Order::class,
            'store_id',
            'order_id',
            'id',
            'id'
        );
    }

    /**
     * Hanya ulasan toko yang masih ditampilkan kepada pengguna.
     */
    public function visibleReviews(): HasManyThrough
    {
        return $this->hasManyThrough(
            StoreReview::class,
            Order::class,
            'store_id',
            'order_id',
            'id',
            'id'
        )->where('store_reviews.is_hidden', false);
    }
}

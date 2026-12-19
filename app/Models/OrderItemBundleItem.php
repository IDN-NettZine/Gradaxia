<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItemBundleItem extends Model
{
    protected $fillable = ['order_item_id', 'component_product_id', 'product_name', 'product_image', 'quantity_per_bundle'];

    protected function casts(): array
    {
        return [
            'quantity_per_bundle' => 'integer',
        ];
    }

    public function orderItem(): BelongsTo
    {
        return $this->belongsTo(OrderItem::class);
    }

    public function component(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'component_product_id');
    }
}

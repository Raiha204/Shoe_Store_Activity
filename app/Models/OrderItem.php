<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * OrderItem model - links an Order to ShoeProducts with quantity and pricing.
 *
 * Attributes: id, order_id, shoe_product_id, quantity, unit_price, subtotal
 * Relationships: order(), product()
 */
class OrderItem extends Model
{
    protected $fillable = [
        'order_id',
        'shoe_product_id',
        'quantity',
        'unit_price',
        'subtotal',
    ];

    protected $casts = [
        'unit_price' => 'decimal:2',
        'subtotal' => 'decimal:2',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(ShoeProduct::class, 'shoe_product_id');
    }
}
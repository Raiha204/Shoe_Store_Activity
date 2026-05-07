<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * ShoeProduct model - represents a single shoe product in inventory.
 *
 * Attributes: id, name, brand, category, size, color, stock_quantity, price, description
 * Relationships: orderItems(), orders()
 */
class ShoeProduct extends Model
{
    protected $fillable = [
        'name',
        'brand',
        'category',
        'size',
        'color',
        'stock_quantity',
        'price',
        'description',
    ];

    protected $casts = [
        'price' => 'decimal:2',
    ];

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function orders()
    {
        return $this->belongsToMany(Order::class, 'order_items')
                    ->withPivot('quantity', 'unit_price', 'subtotal')
                    ->withTimestamps();
    }
}

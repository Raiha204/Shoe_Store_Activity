<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Order model - represents a customer's order.
 *
 * Attributes: id, user_id, status, total_cost, ordered_at
 * Relationships: user(), items(), payments()
 */
class Order extends Model
{
    protected $fillable = [
        'user_id',
        'status',
        'total_cost',
        'ordered_at',
    ];

    protected $casts = [
        'total_cost' => 'decimal:2',
        'ordered_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Payment model - records payments made against orders.
 *
 * Attributes: id, order_id, amount, status, balance, method, paid_at
 * Relationship: order()
 */
class Payment extends Model
{
    protected $fillable = [
        'order_id',
        'amount',
        'status',
        'balance',
        'method',
        'paid_at',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'balance' => 'decimal:2',
        'paid_at' => 'datetime',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}

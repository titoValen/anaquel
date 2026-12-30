<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    protected $fillable = [
        'order_id',
        'mp_preference_id',
        'mp_payment_id',
        'status',
        'amount',
        'raw_response'
    ];

    protected $hidden = ['raw_response'];

    protected $casts = [
        'amount' => 'decimal:2'
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}

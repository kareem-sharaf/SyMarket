<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CurrencyConversion extends Model
{
    protected $fillable = [
        'user_id',
        'amount',
        'from_currency',
        'to_currency',
        'rate',
        'result',
        'converted_at',
    ];

    protected $casts = [
        'amount' => 'decimal:8',
        'rate' => 'decimal:8',
        'result' => 'decimal:8',
        'converted_at' => 'datetime',
    ];

    /**
     * Get the user that performed the conversion
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

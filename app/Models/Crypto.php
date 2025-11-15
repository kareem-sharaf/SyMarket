<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Crypto extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'symbol',
        'price',
        'change_percent',
        'image_url',
        'market_cap_rank',
        'market_cap',
        'total_volume',
        'circulating_supply',
        'total_supply',
        'max_supply',
        'high_24h',
        'low_24h',
        'price_change_24h',
        'price_change_percentage_1h',
        'price_change_percentage_7d',
        'ath',
        'ath_change_percentage',
        'ath_date',
        'atl',
        'atl_change_percentage',
        'atl_date',
        'last_traded_at',
    ];

    protected $casts = [
        'price' => 'decimal:8',
        'change_percent' => 'decimal:4',
        'market_cap' => 'decimal:2',
        'total_volume' => 'decimal:2',
        'circulating_supply' => 'decimal:8',
        'total_supply' => 'decimal:8',
        'max_supply' => 'decimal:8',
        'high_24h' => 'decimal:8',
        'low_24h' => 'decimal:8',
        'price_change_24h' => 'decimal:8',
        'price_change_percentage_1h' => 'decimal:8',
        'price_change_percentage_7d' => 'decimal:8',
        'ath' => 'decimal:8',
        'ath_change_percentage' => 'decimal:8',
        'ath_date' => 'datetime',
        'atl' => 'decimal:8',
        'atl_change_percentage' => 'decimal:8',
        'atl_date' => 'datetime',
        'last_traded_at' => 'datetime',
    ];
}



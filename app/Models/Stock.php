<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Stock extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'symbol',
        'price',
        'open',
        'high',
        'low',
        'previous_close',
        'change',
        'change_percent',
        'volume',
        'latest_trading_day',
        'market_cap',
        'pe_ratio',
        'peg_ratio',
        'dividend_yield',
        'profit_margin',
        'eps',
        'beta',
        'sector',
        'industry',
        'fiscal_year_end',
        'latest_quarter',
        'analyst_target_price',
    ];

    protected $casts = [
        'price' => 'float',
        'open' => 'float',
        'high' => 'float',
        'low' => 'float',
        'previous_close' => 'float',
        'change' => 'float',
        'change_percent' => 'float',
        'volume' => 'float',
        'market_cap' => 'float',
        'pe_ratio' => 'float',
        'peg_ratio' => 'float',
        'dividend_yield' => 'float',
        'profit_margin' => 'float',
        'eps' => 'float',
        'beta' => 'float',
        'analyst_target_price' => 'float',
        'latest_trading_day' => 'date',
    ];
}



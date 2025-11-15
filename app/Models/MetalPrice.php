<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MetalPrice extends Model
{
    use HasFactory;

    protected $fillable = [
        'metal',
        'currency',
        'price_per_ounce',
        'price_per_gram',
        'fetched_at',
    ];
}

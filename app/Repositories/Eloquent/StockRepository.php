<?php

namespace App\Repositories\Eloquent;

use App\Models\Stock;
use Illuminate\Support\Facades\Cache;

class StockRepository extends BaseRepository
{
    public function __construct(Stock $model)
    {
        parent::__construct($model);
    }

    public function allCached()
    {
        return Cache::remember('stocks.all', 300, fn () => $this->all());
    }

    public function forgetCache(): void
    {
        Cache::forget('stocks.all');
    }

    public function findBySymbol(string $symbol): ?Stock
    {
        return $this->model->newQuery()
            ->where('symbol', strtoupper($symbol))
            ->first();
    }
}



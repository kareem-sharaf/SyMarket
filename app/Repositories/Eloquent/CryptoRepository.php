<?php

namespace App\Repositories\Eloquent;

use App\Models\Crypto;
use Illuminate\Support\Facades\Cache;

class CryptoRepository extends BaseRepository
{
    public function __construct(Crypto $model)
    {
        parent::__construct($model);
    }

    public function allCached()
    {
        return Cache::remember('cryptos.all', 300, function () {
            return $this->model->newQuery()
                ->orderByRaw('market_cap_rank IS NULL')
                ->orderBy('market_cap_rank')
                ->orderByDesc('market_cap')
                ->get();
        });
    }

    public function topByMarketCap(int $limit = 12)
    {
        return $this->allCached()->take($limit);
    }

    public function forgetCache(): void
    {
        Cache::forget('cryptos.all');
    }
}



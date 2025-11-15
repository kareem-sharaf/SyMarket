<?php

namespace App\Repositories\Eloquent;

use App\Models\Currency;
use Illuminate\Support\Facades\Cache;

class CurrencyRepository extends BaseRepository
{
    public function __construct(Currency $model)
    {
        parent::__construct($model);
    }

    public function allCached()
    {
        return Cache::remember('currencies.all', 300, fn () => $this->all());
    }
}



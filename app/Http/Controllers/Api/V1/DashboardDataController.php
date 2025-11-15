<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Repositories\Eloquent\CryptoRepository;
use App\Repositories\Eloquent\CurrencyRepository;
use App\Repositories\Eloquent\NewsRepository;
use App\Repositories\Eloquent\StockRepository;
use Illuminate\Http\JsonResponse;

class DashboardDataController extends Controller
{
    public function __construct(
        private readonly CurrencyRepository $currencies,
        private readonly StockRepository $stocks,
        private readonly CryptoRepository $cryptos,
        private readonly NewsRepository $news,
    ) {
    }

    public function index(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => [
                'currencies' => $this->currencies->allCached()->map(function ($currency) {
                    return [
                        'symbol' => $currency->symbol,
                        'name' => $currency->name,
                        'rate' => $currency->rate,
                        'change_percent' => $currency->change_percent,
                    ];
                }),
                'stocks' => $this->stocks->allCached()->map(function ($stock) {
                    return [
                        'symbol' => $stock->symbol,
                        'name' => $stock->name,
                        'price' => $stock->price,
                        'change_percent' => $stock->change_percent,
                    ];
                }),
                'cryptos' => $this->cryptos->allCached()->map(function ($crypto) {
                    return [
                        'symbol' => $crypto->symbol,
                        'name' => $crypto->name,
                        'price' => $crypto->price,
                        'change_percent' => $crypto->change_percent,
                        'market_cap' => $crypto->market_cap,
                        'market_cap_rank' => $crypto->market_cap_rank,
                        'total_volume' => $crypto->total_volume,
                        'image_url' => $crypto->image_url,
                        'last_traded_at' => $crypto->last_traded_at?->toISOString(),
                    ];
                }),
                'news' => $this->news->latestCached(10)->map(function ($item) {
                    return [
                        'title' => $item->title,
                        'content' => $item->content,
                        'source' => $item->source,
                        'published_at' => $item->published_at?->toISOString(),
                    ];
                }),
            ],
            'timestamp' => now()->toISOString(),
        ]);
    }
}


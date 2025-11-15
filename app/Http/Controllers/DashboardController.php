<?php

namespace App\Http\Controllers;

use App\Models\Ad;
use App\Repositories\Eloquent\CryptoRepository;
use App\Repositories\Eloquent\CurrencyRepository;
use App\Repositories\Eloquent\NewsRepository;
use App\Repositories\Eloquent\StockRepository;
use App\Services\CurrencyService;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function __construct(
        private readonly CurrencyRepository $currencies,
        private readonly StockRepository $stocks,
        private readonly CryptoRepository $cryptos,
        private readonly NewsRepository $news,
        private readonly CurrencyService $currencyService,
    ) {}

    public function index()
    {
        $currencies = $this->currencies->allCached();
        $stocks = $this->stocks->allCached();
        $cryptos = $this->cryptos->allCached();
        $news = $this->news->latestCached(10);

        // Calculate summary metrics
        $totalAssets = $currencies->count() + $stocks->count() + $cryptos->count();

        // Top gainers (by change_percent)
        $allAssets = collect()
            ->merge($stocks->map(fn($s) => ['type' => 'stock', 'symbol' => $s->symbol, 'name' => $s->name, 'change' => $s->change_percent, 'price' => $s->price]))
            ->merge($cryptos->map(fn($c) => ['type' => 'crypto', 'symbol' => $c->symbol, 'name' => $c->name, 'change' => $c->change_percent, 'price' => $c->price]))
            ->merge($currencies->map(fn($c) => ['type' => 'currency', 'symbol' => $c->symbol, 'name' => $c->name, 'change' => $c->change_percent, 'rate' => $c->rate]));

        $topGainers = $allAssets->where('change', '>', 0)->sortByDesc('change')->take(3);
        $topLosers = $allAssets->where('change', '<', 0)->sortBy('change')->take(3);

        // Average changes
        $avgStockChange = $stocks->avg('change_percent') ?? 0;
        $avgCryptoChange = $cryptos->avg('change_percent') ?? 0;
        $avgCurrencyChange = $currencies->avg('change_percent') ?? 0;

        $currencySnapshot = $currencies
            ->sortBy('symbol')
            ->take(10)
            ->map(function ($currency) {
                return [
                    'symbol' => $currency->symbol,
                    'name' => $currency->name ?? $currency->symbol,
                    'rate' => $currency->rate,
                    'change_percent' => $currency->change_percent,
                    'updated_at' => $currency->updated_at,
                ];
            });

        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        $cardPreferences = $user?->getDashboardCardPreferences() ?? [];

        // Get active ads for sidebar
        $sidebarAds = Ad::getActiveByPosition('sidebar');

        // Check if UniRate API is available
        $unirateApiAvailable = $this->currencyService->isApiAvailable();

        return view('dashboard', [
            'currencies' => $currencies,
            'stocks' => $stocks,
            'cryptos' => $cryptos,
            'news' => $news,
            'totalAssets' => $totalAssets,
            'topGainers' => $topGainers,
            'topLosers' => $topLosers,
            'avgStockChange' => $avgStockChange,
            'avgCryptoChange' => $avgCryptoChange,
            'avgCurrencyChange' => $avgCurrencyChange,
            'cardPreferences' => $cardPreferences,
            'sidebarAds' => $sidebarAds,
            'unirateApiAvailable' => $unirateApiAvailable,
            'currencySnapshot' => $currencySnapshot,
        ]);
    }
}

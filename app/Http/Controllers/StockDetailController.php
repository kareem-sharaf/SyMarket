<?php

namespace App\Http\Controllers;

use App\Repositories\Eloquent\StockRepository;
use App\Services\Stocks\StockSyncService;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Throwable;

class StockDetailController extends Controller
{
    public function __construct(
        private readonly StockRepository $repository,
        private readonly StockSyncService $stocks
    ) {}

    public function index(Request $request)
    {
        $stocks = $this->repository->allCached();

        if ($stocks->isEmpty()) {
            try {
                $this->stocks->syncTrackedSymbols();
                $stocks = $this->repository->allCached();
            } catch (Throwable $e) {
                report($e);
            }
        }

        $search = (string) $request->get('search', '');
        $sortBy = (string) $request->get('sort_by', 'symbol');
        $sortOrder = strtolower((string) $request->get('sort_order', 'asc')) === 'desc' ? 'desc' : 'asc';

        $filtered = $this->filterStocks($stocks, $search);
        $sorted = $this->sortStocks($filtered, $sortBy, $sortOrder);

        $selectedSymbol = strtoupper((string) $request->get('symbol', $sorted->first()?->symbol ?? ''));
        $selectedStock = $sorted->first(function ($stock) use ($selectedSymbol) {
            return strtoupper($stock->symbol) === $selectedSymbol;
        }) ?? $sorted->first();

        $portfolio = $this->stocks->virtualPortfolio();

        $stats = [
            'total' => $stocks->count(),
            'positive' => $stocks->where('change_percent', '>=', 0)->count(),
            'negative' => $stocks->where('change_percent', '<', 0)->count(),
        ];

        $topGainers = $stocks->where('change_percent', '>=', 0)->sortByDesc('change_percent')->take(3);
        $topLosers = $stocks->where('change_percent', '<', 0)->sortBy('change_percent')->take(3);

        return view('dashboard.stocks', [
            'stocks' => $sorted->values(),
            'search' => $search,
            'sortBy' => $sortBy,
            'sortOrder' => $sortOrder,
            'selectedStock' => $selectedStock,
            'portfolio' => $portfolio,
            'stats' => $stats,
            'topMovers' => [
                'gainers' => $topGainers,
                'losers' => $topLosers,
            ],
            'initialSymbol' => $selectedStock?->symbol,
        ]);
    }

    private function filterStocks(Collection $stocks, string $search): Collection
    {
        if ($search === '') {
            return $stocks;
        }

        $searchLower = strtolower($search);

        return $stocks->filter(function ($stock) use ($searchLower) {
            return str_contains(strtolower($stock->symbol), $searchLower)
                || str_contains(strtolower($stock->name ?? ''), $searchLower);
        });
    }

    private function sortStocks(Collection $stocks, string $sortBy, string $direction): Collection
    {
        $sortable = ['symbol', 'name', 'price', 'change_percent', 'volume', 'market_cap'];
        if (!in_array($sortBy, $sortable, true)) {
            $sortBy = 'symbol';
        }

        return $stocks->sortBy(function ($stock) use ($sortBy) {
            return match ($sortBy) {
                'symbol' => $stock->symbol,
                'name' => $stock->name,
                'price' => $stock->price,
                'change_percent' => $stock->change_percent,
                'volume' => $stock->volume,
                'market_cap' => $stock->market_cap,
                default => $stock->symbol,
            };
        }, SORT_REGULAR, $direction === 'desc')->values();
    }
}

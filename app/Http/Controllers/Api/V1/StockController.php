<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Stock;
use App\Repositories\Eloquent\StockRepository;
use App\Services\Stocks\StockSyncService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use RuntimeException;
use Throwable;

class StockController extends Controller
{
    /**
     * Allowed sortable fields for stock listings.
     */
    private const SORTABLE = ['symbol', 'name', 'price', 'change_percent', 'volume', 'market_cap'];

    public function __construct(
        private readonly StockRepository $repository,
        private readonly StockSyncService $stocks
    ) {
    }

    public function index(Request $request): JsonResponse
    {
        $search = (string)$request->query('search', '');
        $sortBy = $request->query('sort_by', 'symbol');
        $sortBy = in_array($sortBy, self::SORTABLE, true) ? $sortBy : 'symbol';
        $sortDir = strtolower((string)$request->query('sort_dir', 'asc')) === 'desc' ? 'desc' : 'asc';
        $perPage = (int) $request->query('per_page', 100);
        $perPage = max(1, min(500, $perPage));

        $stocks = $this->repository->allCached();

        if ($search !== '') {
            $stocks = $stocks->filter(function (Stock $stock) use ($search) {
                return str_contains(strtolower($stock->symbol), strtolower($search))
                    || str_contains(strtolower($stock->name ?? ''), strtolower($search));
            });
        }

        $stocks = $stocks->sortBy(function (Stock $stock) use ($sortBy) {
            return match ($sortBy) {
                'symbol' => $stock->symbol,
                'name' => $stock->name,
                'price' => $stock->price,
                'change_percent' => $stock->change_percent,
                'volume' => $stock->volume,
                'market_cap' => $stock->market_cap,
                default => $stock->symbol,
            };
        }, SORT_REGULAR, $sortDir === 'desc')->values();

        $data = $stocks->take($perPage)->map(fn (Stock $stock) => $this->transformForList($stock));

        return response()->json([
            'success' => true,
            'data' => $data->all(),
            'meta' => [
                'total' => $stocks->count(),
                'count' => $data->count(),
                'search' => $search,
                'sort_by' => $sortBy,
                'sort_dir' => $sortDir,
            ],
        ]);
    }

    public function show(string $symbol): JsonResponse
    {
        $symbol = strtoupper(trim($symbol));

        $stock = $this->repository->findBySymbol($symbol);

        if (!$stock) {
            $stock = $this->stocks->ensureStockExists($symbol);
        }

        if (!$stock) {
            return response()->json([
                'success' => false,
                'error' => 'Stock not found',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $this->transformForDetail($stock),
        ]);
    }

    public function quote(string $symbol): JsonResponse
    {
        $symbol = strtoupper(trim($symbol));

        try {
            $quote = $this->stocks->getQuote($symbol);
            return response()->json([
                'success' => true,
                'data' => $quote,
            ]);
        } catch (Throwable $e) {
            return $this->respondWithError($e);
        }
    }

    public function overview(string $symbol): JsonResponse
    {
        $symbol = strtoupper(trim($symbol));

        try {
            $overview = $this->stocks->getOverview($symbol);
            return response()->json([
                'success' => true,
                'data' => $overview,
            ]);
        } catch (Throwable $e) {
            return $this->respondWithError($e);
        }
    }

    public function intraday(Request $request, string $symbol): JsonResponse
    {
        $symbol = strtoupper(trim($symbol));
        $interval = $request->query('interval', '5min');
        $allowedIntervals = ['1min', '5min', '15min', '30min', '60min'];
        if (!in_array($interval, $allowedIntervals, true)) {
            $interval = '5min';
        }
        $limit = (int)$request->query('limit', 120);
        $limit = max(10, min(500, $limit));

        try {
            $series = $this->stocks->getIntradaySeries($symbol, $interval, $limit);
            return response()->json([
                'success' => true,
                'data' => $series,
            ]);
        } catch (Throwable $e) {
            return $this->respondWithError($e);
        }
    }

    public function daily(Request $request, string $symbol): JsonResponse
    {
        $symbol = strtoupper(trim($symbol));
        $limit = (int)$request->query('limit', 100);
        $limit = max(20, min(200, $limit));

        try {
            $series = $this->stocks->getDailySeries($symbol, $limit);
            return response()->json([
                'success' => true,
                'data' => $series,
            ]);
        } catch (Throwable $e) {
            return $this->respondWithError($e);
        }
    }

    public function search(Request $request): JsonResponse
    {
        $keywords = (string)$request->query('q', '');

        try {
            $results = $this->stocks->search($keywords);
            return response()->json([
                'success' => true,
                'data' => $results,
            ]);
        } catch (Throwable $e) {
            return $this->respondWithError($e);
        }
    }

    public function portfolio(): JsonResponse
    {
        try {
            $portfolio = $this->stocks->virtualPortfolio();
            return response()->json([
                'success' => true,
                'data' => $portfolio,
            ]);
        } catch (Throwable $e) {
            return $this->respondWithError($e);
        }
    }

    private function transformForList(Stock $stock): array
    {
        return [
            'symbol' => $stock->symbol,
            'name' => $stock->name,
            'price' => $stock->price,
            'change_percent' => $stock->change_percent,
            'change' => $stock->change,
            'volume' => $stock->volume,
            'market_cap' => $stock->market_cap,
            'updated_at' => $stock->updated_at?->toISOString(),
        ];
    }

    private function transformForDetail(Stock $stock): array
    {
        return [
            'symbol' => $stock->symbol,
            'name' => $stock->name,
            'price' => $stock->price,
            'open' => $stock->open,
            'high' => $stock->high,
            'low' => $stock->low,
            'previous_close' => $stock->previous_close,
            'change' => $stock->change,
            'change_percent' => $stock->change_percent,
            'volume' => $stock->volume,
            'latest_trading_day' => $stock->latest_trading_day?->toDateString(),
            'market_cap' => $stock->market_cap,
            'pe_ratio' => $stock->pe_ratio,
            'peg_ratio' => $stock->peg_ratio,
            'dividend_yield' => $stock->dividend_yield,
            'profit_margin' => $stock->profit_margin,
            'eps' => $stock->eps,
            'beta' => $stock->beta,
            'sector' => $stock->sector,
            'industry' => $stock->industry,
            'fiscal_year_end' => $stock->fiscal_year_end,
            'latest_quarter' => $stock->latest_quarter,
            'analyst_target_price' => $stock->analyst_target_price,
            'updated_at' => $stock->updated_at?->toISOString(),
        ];
    }

    private function respondWithError(Throwable $e, int $status = 400): JsonResponse
    {
        report($e);

        $status = $e instanceof RuntimeException && str_contains(strtolower($e->getMessage()), 'rate limit') ? 429 : $status;

        return response()->json([
            'success' => false,
            'error' => $e->getMessage(),
        ], $status);
    }
}

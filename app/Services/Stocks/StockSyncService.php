<?php

namespace App\Services\Stocks;

use App\Events\PriceUpdated;
use App\Models\Stock;
use App\Repositories\Eloquent\StockRepository;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Throwable;

class StockSyncService
{
    public function __construct(
        private readonly AlphaVantageClient $client,
        private readonly StockRepository $stocks,
    ) {
    }

    public static function makeFromConfig(StockRepository $stocks): self
    {
        return new self(
            client: AlphaVantageClient::makeFromConfig(),
            stocks: $stocks,
        );
    }

    public function syncTrackedSymbols(bool $force = false): Collection
    {
        $symbols = $this->trackedSymbols();
        $synced = collect();

        foreach ($symbols as $symbol) {
            try {
                $quote = $this->client->getGlobalQuote($symbol);
                $overview = $this->client->getOverview($symbol);
            } catch (Throwable $e) {
                report($e);
                continue;
            }

            $synced->push(
                $this->upsertStock($quote, $overview)
            );
        }

        if ($synced->isNotEmpty()) {
            $this->stocks->forgetCache();
        }

        return $synced;
    }

    public function trackedSymbols(): array
    {
        return array_values(array_filter(
            array_map(fn ($symbol) => Str::upper(trim((string) $symbol)), config('stocks.tracked_symbols', [])),
            fn ($symbol) => $symbol !== ''
        ));
    }

    public function getQuote(string $symbol): array
    {
        return $this->client->getGlobalQuote($symbol);
    }

    public function getOverview(string $symbol): array
    {
        return $this->client->getOverview($symbol);
    }

    public function getIntradaySeries(string $symbol, string $interval = '5min', int $limit = 120): array
    {
        return $this->client->getIntradaySeries($symbol, $interval, $limit);
    }

    public function getDailySeries(string $symbol, int $limit = 100): array
    {
        return $this->client->getDailySeries($symbol, $limit);
    }

    public function search(string $keywords, int $limit = 5): array
    {
        return $this->client->search($keywords, $limit);
    }

    public function virtualPortfolio(): array
    {
        $ttl = (int)config('stocks.cache_ttl.portfolio', 600);

        return Cache::remember('stocks.virtual_portfolio', $ttl, function () {
            $portfolio = collect(config('stocks.virtual_portfolio', []));
            $stocks = $this->stocks->allCached()->keyBy(fn ($stock) => Str::upper($stock->symbol));

            $positions = $portfolio->map(function (array $position) use ($stocks) {
                $symbol = Str::upper($position['symbol'] ?? '');
                $shares = (float)($position['shares'] ?? 0);
                $stock = $stocks->get($symbol);
                $price = $stock?->price ?? 0;
                $changePercent = $stock?->change_percent ?? null;
                $value = $price * $shares;

                return [
                    'symbol' => $symbol,
                    'name' => $stock?->name ?? $symbol,
                    'shares' => $shares,
                    'price' => $price,
                    'change_percent' => $changePercent,
                    'value' => $value,
                ];
            })->filter(fn (array $position) => $position['symbol'] !== '');

            $totalValue = $positions->sum('value');

            $positions = $positions->map(function (array $position) use ($totalValue) {
                $position['weight'] = $totalValue > 0 ? round(($position['value'] / $totalValue) * 100, 2) : 0;
                return $position;
            })->values();

            return [
                'total_value' => $totalValue,
                'positions' => $positions->all(),
            ];
        });
    }

    public function ensureStockExists(string $symbol): ?Stock
    {
        $symbol = Str::upper(trim($symbol));
        $existing = Stock::query()->where('symbol', $symbol)->first();

        if ($existing) {
            return $existing;
        }

        try {
            $quote = $this->client->getGlobalQuote($symbol);
            $overview = $this->client->getOverview($symbol);
        } catch (Throwable $e) {
            report($e);
            return null;
        }

        return $this->upsertStock($quote, $overview);
    }

    private function upsertStock(array $quote, array $overview): Stock
    {
        $symbol = Str::upper($quote['symbol'] ?? $overview['symbol'] ?? '');

        /** @var Stock $model */
        $model = Stock::query()->firstOrNew(['symbol' => $symbol]);
        $oldPrice = $model->price;

        $model->fill([
            'name' => $overview['name'] ?? $model->name ?? $symbol,
            'price' => $quote['price'] ?? $model->price,
            'open' => $quote['open'] ?? null,
            'high' => $quote['high'] ?? null,
            'low' => $quote['low'] ?? null,
            'previous_close' => $quote['previous_close'] ?? null,
            'change' => $quote['change'] ?? null,
            'change_percent' => $quote['change_percent'] ?? null,
            'volume' => $quote['volume'] ?? null,
            'latest_trading_day' => $this->parseDate($quote['latest_trading_day'] ?? null),
            'market_cap' => $overview['market_cap'] ?? $model->market_cap,
            'pe_ratio' => $overview['pe_ratio'] ?? $model->pe_ratio,
            'peg_ratio' => $overview['peg_ratio'] ?? $model->peg_ratio,
            'dividend_yield' => $overview['dividend_yield'] ?? $model->dividend_yield,
            'profit_margin' => $overview['profit_margin'] ?? $model->profit_margin,
            'eps' => $overview['eps'] ?? $model->eps,
            'beta' => $overview['beta'] ?? $model->beta,
            'sector' => $overview['sector'] ?? $model->sector,
            'industry' => $overview['industry'] ?? $model->industry,
            'fiscal_year_end' => $overview['fiscal_year_end'] ?? $model->fiscal_year_end,
            'latest_quarter' => $overview['latest_quarter'] ?? $model->latest_quarter,
            'analyst_target_price' => $overview['analyst_target_price'] ?? $model->analyst_target_price,
        ])->save();

        if ($oldPrice != $model->price && $model->price !== null) {
            event(new PriceUpdated('stock', [
                'symbol' => $model->symbol,
                'name' => $model->name,
                'price' => $model->price,
                'change_percent' => $model->change_percent,
            ]));
        }

        return $model->fresh();
    }

    private function parseDate(?string $value): ?string
    {
        if (empty($value)) {
            return null;
        }

        try {
            return \Illuminate\Support\Carbon::parse($value)->toDateString();
        } catch (Throwable) {
            return null;
        }
    }
}



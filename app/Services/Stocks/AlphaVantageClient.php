<?php

namespace App\Services\Stocks;

use GuzzleHttp\Client;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use RuntimeException;

class AlphaVantageClient
{
    public function __construct(
        private readonly Client $http,
        private readonly string $apiKey,
        private readonly string $baseUrl,
        private readonly int $timeout = 10,
    ) {
    }

    public static function makeFromConfig(): self
    {
        $config = config('services.alpha_vantage');

        return new self(
            http: new Client([
                'base_uri' => rtrim($config['base_url'] ?? 'https://www.alphavantage.co', '/') . '/',
                'timeout' => (float)($config['timeout'] ?? 10),
            ]),
            apiKey: (string)($config['key'] ?? 'demo'),
            baseUrl: rtrim($config['base_url'] ?? 'https://www.alphavantage.co', '/') . '/',
            timeout: (int)($config['timeout'] ?? 10),
        );
    }

    public function getGlobalQuote(string $symbol): array
    {
        $symbol = strtoupper(trim($symbol));
        $ttl = (int)config('stocks.cache_ttl.quote', 600);
        $cacheKey = $this->cacheKey('global_quote', $symbol);

        return Cache::remember($cacheKey, $ttl, function () use ($symbol) {
            $payload = $this->request('GLOBAL_QUOTE', [
                'symbol' => $symbol,
            ]);

            $quote = $payload['Global Quote'] ?? [];

            if (empty($quote)) {
                throw new RuntimeException('Alpha Vantage response did not include `Global Quote` data.');
            }

            return [
                'symbol' => $quote['01. symbol'] ?? $symbol,
                'open' => $this->toFloat($quote['02. open'] ?? null),
                'high' => $this->toFloat($quote['03. high'] ?? null),
                'low' => $this->toFloat($quote['04. low'] ?? null),
                'price' => $this->toFloat($quote['05. price'] ?? null),
                'volume' => $this->toFloat($quote['06. volume'] ?? null),
                'latest_trading_day' => $quote['07. latest trading day'] ?? null,
                'previous_close' => $this->toFloat($quote['08. previous close'] ?? null),
                'change' => $this->toFloat($quote['09. change'] ?? null),
                'change_percent' => $this->toPercentage($quote['10. change percent'] ?? null),
            ];
        });
    }

    public function getIntradaySeries(string $symbol, string $interval = '5min', int $limit = 120): array
    {
        $symbol = strtoupper(trim($symbol));
        $ttl = (int)config('stocks.cache_ttl.intraday', 600);
        $cacheKey = $this->cacheKey("intraday_{$interval}", $symbol);

        return Cache::remember($cacheKey, $ttl, function () use ($symbol, $interval, $limit) {
            $payload = $this->request('TIME_SERIES_INTRADAY', [
                'symbol' => $symbol,
                'interval' => $interval,
                'outputsize' => 'compact',
                'datatype' => 'json',
            ]);

            $meta = $payload['Meta Data'] ?? [];
            $seriesKey = "Time Series ({$interval})";
            $series = $payload[$seriesKey] ?? [];

            if (empty($series)) {
                throw new RuntimeException("Alpha Vantage response did not include `{$seriesKey}` data.");
            }

            $points = collect($series)
                ->take($limit)
                ->map(function (array $values, string $timestamp) {
                    return [
                        'timestamp' => $timestamp,
                        'open' => $this->toFloat($values['1. open'] ?? null),
                        'high' => $this->toFloat($values['2. high'] ?? null),
                        'low' => $this->toFloat($values['3. low'] ?? null),
                        'close' => $this->toFloat($values['4. close'] ?? null),
                        'volume' => $this->toFloat($values['5. volume'] ?? null),
                    ];
                })
                ->values()
                ->reverse()
                ->values()
                ->all();

            return [
                'meta' => [
                    'symbol' => $meta['2. Symbol'] ?? $symbol,
                    'interval' => $meta['4. Interval'] ?? $interval,
                    'timezone' => $meta['6. Time Zone'] ?? 'UTC',
                    'last_refreshed' => $meta['3. Last Refreshed'] ?? null,
                ],
                'points' => $points,
            ];
        });
    }

    public function getDailySeries(string $symbol, int $limit = 100): array
    {
        $symbol = strtoupper(trim($symbol));
        $ttl = (int)config('stocks.cache_ttl.daily', 3600);
        $cacheKey = $this->cacheKey('daily', $symbol);

        return Cache::remember($cacheKey, $ttl, function () use ($symbol, $limit) {
            $payload = $this->request('TIME_SERIES_DAILY', [
                'symbol' => $symbol,
                'outputsize' => 'compact',
                'datatype' => 'json',
            ]);

            $meta = $payload['Meta Data'] ?? [];
            $series = $payload['Time Series (Daily)'] ?? [];

            if (empty($series)) {
                throw new RuntimeException('Alpha Vantage response did not include `Time Series (Daily)` data.');
            }

            $points = collect($series)
                ->take($limit)
                ->map(function (array $values, string $date) {
                    return [
                        'date' => $date,
                        'open' => $this->toFloat($values['1. open'] ?? null),
                        'high' => $this->toFloat($values['2. high'] ?? null),
                        'low' => $this->toFloat($values['3. low'] ?? null),
                        'close' => $this->toFloat($values['4. close'] ?? null),
                        'volume' => $this->toFloat($values['5. volume'] ?? null),
                    ];
                })
                ->values()
                ->reverse()
                ->values()
                ->all();

            return [
                'meta' => [
                    'symbol' => $meta['2. Symbol'] ?? $symbol,
                    'timezone' => $meta['5. Time Zone'] ?? 'UTC',
                    'last_refreshed' => $meta['3. Last Refreshed'] ?? null,
                ],
                'points' => $points,
            ];
        });
    }

    public function getOverview(string $symbol): array
    {
        $symbol = strtoupper(trim($symbol));
        $ttl = (int)config('stocks.cache_ttl.overview', 86400);
        $cacheKey = $this->cacheKey('overview', $symbol);

        return Cache::remember($cacheKey, $ttl, function () use ($symbol) {
            $payload = $this->request('OVERVIEW', [
                'symbol' => $symbol,
            ]);

            if (empty($payload)) {
                throw new RuntimeException('Alpha Vantage response did not include `Overview` data.');
            }

            return [
                'symbol' => $payload['Symbol'] ?? $symbol,
                'name' => $payload['Name'] ?? null,
                'description' => $payload['Description'] ?? null,
                'sector' => $payload['Sector'] ?? null,
                'industry' => $payload['Industry'] ?? null,
                'market_cap' => $this->toFloat($payload['MarketCapitalization'] ?? null),
                'pe_ratio' => $this->toFloat($payload['PERatio'] ?? null),
                'peg_ratio' => $this->toFloat($payload['PEGRatio'] ?? null),
                'dividend_yield' => $this->toFloat($payload['DividendYield'] ?? null),
                'profit_margin' => $this->toFloat($payload['ProfitMargin'] ?? null),
                'eps' => $this->toFloat($payload['EPS'] ?? null),
                'beta' => $this->toFloat($payload['Beta'] ?? null),
                'fiscal_year_end' => $payload['FiscalYearEnd'] ?? null,
                'latest_quarter' => $payload['LatestQuarter'] ?? null,
                'analyst_target_price' => $this->toFloat($payload['AnalystTargetPrice'] ?? null),
            ];
        });
    }

    public function search(string $keywords, int $limit = 10): array
    {
        $keywords = trim($keywords);

        if ($keywords === '') {
            return [];
        }

        $ttl = (int)config('stocks.cache_ttl.search', 43200);
        $cacheKey = $this->cacheKey('search', Str::lower($keywords));

        return Cache::remember($cacheKey, $ttl, function () use ($keywords, $limit) {
            $payload = $this->request('SYMBOL_SEARCH', [
                'keywords' => $keywords,
            ]);

            $matches = Arr::get($payload, 'bestMatches', []);

            return collect($matches)
                ->take($limit)
                ->map(function (array $match) {
                    return [
                        'symbol' => $match['1. symbol'] ?? null,
                        'name' => $match['2. name'] ?? null,
                        'type' => $match['3. type'] ?? null,
                        'region' => $match['4. region'] ?? null,
                        'market_open' => $match['5. marketOpen'] ?? null,
                        'market_close' => $match['6. marketClose'] ?? null,
                        'timezone' => $match['7. timezone'] ?? null,
                        'currency' => $match['8. currency'] ?? null,
                        'match_score' => $this->toFloat($match['9. matchScore'] ?? null),
                    ];
                })
                ->filter(fn (array $row) => !empty($row['symbol']))
                ->values()
                ->all();
        });
    }

    private function request(string $function, array $query = []): array
    {
        $response = $this->http->get('query', [
            'query' => array_merge([
                'function' => $function,
                'apikey' => $this->apiKey,
            ], $query),
            'http_errors' => false,
            'timeout' => $this->timeout,
        ]);

        $payload = json_decode((string) $response->getBody(), true) ?? [];

        if (isset($payload['Note'])) {
            throw new RuntimeException('Alpha Vantage rate limit reached: ' . $payload['Note']);
        }

        if (isset($payload['Information'])) {
            throw new RuntimeException('Alpha Vantage rejected the request: ' . $payload['Information']);
        }

        if (isset($payload['Error Message'])) {
            throw new RuntimeException('Alpha Vantage error: ' . $payload['Error Message']);
        }

        return $payload;
    }

    private function cacheKey(string $prefix, string $key): string
    {
        return sprintf('alpha_vantage:%s:%s', $prefix, Str::lower($key));
    }

    private function toFloat(mixed $value): ?float
    {
        if ($value === null || $value === '' || !is_numeric($value)) {
            return null;
        }

        return (float) $value;
    }

    private function toPercentage(mixed $value): ?float
    {
        if (is_string($value)) {
            $value = str_replace('%', '', $value);
        }

        return $this->toFloat($value);
    }
}



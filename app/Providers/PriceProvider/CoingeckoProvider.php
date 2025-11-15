<?php

namespace App\Providers\PriceProvider;

use GuzzleHttp\Client;

class CoingeckoProvider implements PriceProviderInterface
{
    public function __construct(private readonly Client $http)
    {
    }

    public function fetchCryptos(): array
    {
        $endpoint = rtrim(config('coingecko.base_uri', 'https://api.coingecko.com/api/v3'), '/') . '/' .
            ltrim(config('coingecko.markets_endpoint', 'coins/markets'), '/');

        try {
            $response = $this->http->get($endpoint, [
                'query' => [
                    'vs_currency' => config('coingecko.vs_currency', 'usd'),
                    'order' => config('coingecko.order', 'market_cap_desc'),
                    'per_page' => config('coingecko.per_page', 100),
                    'page' => config('coingecko.page', 1),
                    'sparkline' => 'false',
                    'price_change_percentage' => config('coingecko.price_change_percentages', '1h,24h,7d'),
                ],
                'headers' => [
                    'Accept' => 'application/json',
                    'User-Agent' => config('app.name', 'SyMarketApp') . ' CoinGecko Client',
                ],
                'http_errors' => false,
                'timeout' => config('coingecko.timeout', 10),
            ]);
        } catch (\Throwable $e) {
            report($e);

            return [];
        }

        if ($response->getStatusCode() !== 200) {
            report(new \RuntimeException(sprintf(
                'CoinGecko returned status %s with body: %s',
                $response->getStatusCode(),
                substr((string) $response->getBody(), 0, 512)
            )));

            return [];
        }

        $payload = json_decode((string) $response->getBody(), true);

        if (!is_array($payload)) {
            return [];
        }

        return collect($payload)
            ->filter(fn ($row) => isset($row['symbol'], $row['name']))
            ->map(function ($row) {
                return [
                    'symbol' => strtoupper($row['symbol']),
                    'name' => $row['name'],
                    'price' => isset($row['current_price']) ? (float) $row['current_price'] : null,
                    'change_percent' => isset($row['price_change_percentage_24h']) ? (float) $row['price_change_percentage_24h'] : null,
                    'image_url' => $row['image'] ?? null,
                    'market_cap_rank' => $row['market_cap_rank'] ?? null,
                    'market_cap' => isset($row['market_cap']) ? (float) $row['market_cap'] : null,
                    'total_volume' => isset($row['total_volume']) ? (float) $row['total_volume'] : null,
                    'circulating_supply' => isset($row['circulating_supply']) ? (float) $row['circulating_supply'] : null,
                    'total_supply' => isset($row['total_supply']) ? (float) $row['total_supply'] : null,
                    'max_supply' => isset($row['max_supply']) ? (float) $row['max_supply'] : null,
                    'high_24h' => isset($row['high_24h']) ? (float) $row['high_24h'] : null,
                    'low_24h' => isset($row['low_24h']) ? (float) $row['low_24h'] : null,
                    'price_change_24h' => isset($row['price_change_24h']) ? (float) $row['price_change_24h'] : null,
                    'price_change_percentage_1h' => isset($row['price_change_percentage_1h_in_currency']) ? (float) $row['price_change_percentage_1h_in_currency'] : null,
                    'price_change_percentage_7d' => isset($row['price_change_percentage_7d_in_currency']) ? (float) $row['price_change_percentage_7d_in_currency'] : null,
                    'ath' => isset($row['ath']) ? (float) $row['ath'] : null,
                    'ath_change_percentage' => isset($row['ath_change_percentage']) ? (float) $row['ath_change_percentage'] : null,
                    'ath_date' => $row['ath_date'] ?? null,
                    'atl' => isset($row['atl']) ? (float) $row['atl'] : null,
                    'atl_change_percentage' => isset($row['atl_change_percentage']) ? (float) $row['atl_change_percentage'] : null,
                    'atl_date' => $row['atl_date'] ?? null,
                    'last_traded_at' => $row['last_updated'] ?? null,
                ];
            })
            ->values()
            ->all();
    }

    public function fetchCurrencies(): array
    {
        return [];
    }

    public function fetchStocks(): array
    {
        return [];
    }
}



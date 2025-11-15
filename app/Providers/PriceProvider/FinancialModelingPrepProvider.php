<?php

namespace App\Providers\PriceProvider;

use GuzzleHttp\Client;

class FinancialModelingPrepProvider implements PriceProviderInterface
{
    public function __construct(private readonly Client $http, private readonly ?string $apiKey = null)
    {
    }

    public function fetchCryptos(): array
    {
        return [];
    }

    public function fetchCurrencies(): array
    {
        return [];
    }

    public function fetchStocks(): array
    {
        $symbols = ['AAPL', 'TSLA', 'MSFT'];
        $resp = $this->http->get('https://financialmodelingprep.com/api/v3/quote/' . implode(',', $symbols), [
            'query' => array_filter([
                'apikey' => $this->apiKey,
            ]),
            'http_errors' => false,
            'timeout' => 10,
        ]);
        $data = json_decode((string) $resp->getBody(), true) ?? [];
        $rows = [];
        foreach ($data as $row) {
            $rows[] = [
                'symbol' => $row['symbol'] ?? '',
                'name' => $row['name'] ?? ($row['symbol'] ?? ''),
                'price' => (float)($row['price'] ?? 0),
                'change_percent' => (float)($row['changesPercentage'] ?? 0),
            ];
        }
        return $rows;
    }
}

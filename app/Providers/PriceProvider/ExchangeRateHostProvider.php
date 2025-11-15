<?php

namespace App\Providers\PriceProvider;

use GuzzleHttp\Client;

class ExchangeRateHostProvider implements PriceProviderInterface
{
    public function __construct(private readonly Client $http)
    {
    }

    public function fetchCryptos(): array
    {
        return [];
    }

    public function fetchCurrencies(): array
    {
        $resp = $this->http->get('https://api.exchangerate.host/latest', [
            'query' => [
                'base' => 'USD',
                'symbols' => 'EUR,SYP,USD',
            ],
            'http_errors' => false,
            'timeout' => 10,
        ]);
        $data = json_decode((string) $resp->getBody(), true) ?? [];
        $rates = $data['rates'] ?? [];
        $rows = [];
        foreach ($rates as $symbol => $rate) {
            $name = match ($symbol) {
                'USD' => 'US Dollar',
                'EUR' => 'Euro',
                'SYP' => 'Syrian Pound',
                default => $symbol,
            };
            $rows[] = [
                'symbol' => $symbol,
                'name' => $name,
                'rate' => (float) $rate,
                'change_percent' => 0.0, // basic, improved with history later
            ];
        }
        return $rows;
    }

    public function fetchStocks(): array
    {
        return [];
    }
}



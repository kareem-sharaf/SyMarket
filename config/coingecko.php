<?php

return [
    'base_uri' => env('COINGECKO_BASE_URI', 'https://api.coingecko.com/api/v3'),
    'markets_endpoint' => env('COINGECKO_MARKETS_ENDPOINT', 'coins/markets'),
    'vs_currency' => env('COINGECKO_VS_CURRENCY', 'usd'),
    'order' => env('COINGECKO_ORDER', 'market_cap_desc'),
    'per_page' => (int) env('COINGECKO_PER_PAGE', 100),
    'page' => (int) env('COINGECKO_PAGE', 1),
    'price_change_percentages' => env('COINGECKO_PRICE_CHANGE_PERCENTAGES', '1h,24h,7d'),
    'timeout' => (int) env('COINGECKO_TIMEOUT', 10),
];


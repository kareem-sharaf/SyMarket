<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Default tracked stock symbols
    |--------------------------------------------------------------------------
    |
    | These symbols will be synchronized regularly from Alpha Vantage and
    | exposed across dashboard widgets and the virtual portfolio. Keep the
    | list short to respect Alpha Vantage's free tier rate limits.
    |
    */
    'tracked_symbols' => explode(',', env('STOCK_TRACKED_SYMBOLS', 'AAPL,MSFT,GOOGL,AMZN,TSLA,NVDA')),

    /*
    |--------------------------------------------------------------------------
    | Cache configuration (in seconds)
    |--------------------------------------------------------------------------
    |
    | Control cache lifetime per Alpha Vantage endpoint. Increase TTLs if you
    | need to lower the total number of outgoing requests.
    |
    */
    'cache_ttl' => [
        'quote' => env('STOCK_CACHE_TTL_QUOTE', 600), // 10 minutes
        'intraday' => env('STOCK_CACHE_TTL_INTRADAY', 600), // 10 minutes
        'daily' => env('STOCK_CACHE_TTL_DAILY', 3600), // 1 hour
        'overview' => env('STOCK_CACHE_TTL_OVERVIEW', 86400), // 24 hours
        'search' => env('STOCK_CACHE_TTL_SEARCH', 43200), // 12 hours
        'portfolio' => env('STOCK_CACHE_TTL_PORTFOLIO', 600), // 10 minutes
    ],

    /*
    |--------------------------------------------------------------------------
    | Virtual portfolio definition
    |--------------------------------------------------------------------------
    |
    | Define a virtual portfolio for display purposes. Each entry accepts the
    | tracked symbol and the number of shares owned. Update the list to match
    | your product needs.
    |
    */
    'virtual_portfolio' => [
        ['symbol' => 'AAPL', 'shares' => 20],
        ['symbol' => 'MSFT', 'shares' => 15],
        ['symbol' => 'GOOGL', 'shares' => 10],
        ['symbol' => 'AMZN', 'shares' => 5],
        ['symbol' => 'TSLA', 'shares' => 12],
    ],
];



<?php

namespace App\Providers\PriceProvider;

interface PriceProviderInterface
{
    public function fetchCryptos(): array; // [ [symbol, name, price, change_percent], ... ]

    public function fetchCurrencies(): array; // [ [symbol, name, rate, change_percent], ... ]

    public function fetchStocks(): array; // [ [symbol, name, price, change_percent], ... ]
}



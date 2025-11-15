<?php

namespace App\Jobs;

use App\Providers\PriceProvider\CoingeckoProvider;
use App\Repositories\Eloquent\CryptoRepository;
use App\Services\PriceUpdateService;
use GuzzleHttp\Client;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class RefreshCryptosJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function handle(CryptoRepository $cryptos): void
    {
        $provider = new CoingeckoProvider(new Client([
            'base_uri' => rtrim(config('coingecko.base_uri', 'https://api.coingecko.com/api/v3'), '/') . '/',
        ]));
        $service = app(PriceUpdateService::class, [
            'provider' => $provider,
            'currencies' => app(\App\Repositories\Eloquent\CurrencyRepository::class),
            'stocks' => app(\App\Repositories\Eloquent\StockRepository::class),
            'cryptos' => $cryptos,
        ]);
        $service->refreshCryptos();
    }
}

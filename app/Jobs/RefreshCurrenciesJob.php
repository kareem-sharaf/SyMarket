<?php

namespace App\Jobs;

use App\Providers\PriceProvider\UniRateProvider;
use App\Repositories\Eloquent\CurrencyRepository;
use App\Services\PriceUpdateService;
use GuzzleHttp\Client;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class RefreshCurrenciesJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function handle(CurrencyRepository $currencies): void
    {
        $provider = new UniRateProvider(new Client(), config('services.unirate.key'));
        $service = app(PriceUpdateService::class, [
            'provider' => $provider,
            'currencies' => $currencies,
            'stocks' => app(\App\Repositories\Eloquent\StockRepository::class),
            'cryptos' => app(\App\Repositories\Eloquent\CryptoRepository::class),
        ]);
        $service->refreshCurrencies();
    }
}

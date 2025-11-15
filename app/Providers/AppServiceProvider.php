<?php

namespace App\Providers;

use App\Repositories\Contracts\RepositoryInterface;
use App\Repositories\Eloquent\AlertRepository;
use App\Repositories\Eloquent\CryptoRepository;
use App\Repositories\Eloquent\CurrencyRepository;
use App\Repositories\Eloquent\NewsRepository;
use App\Repositories\Eloquent\StockRepository;
use App\Services\Stocks\AlphaVantageClient;
use App\Services\Stocks\StockSyncService;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(CurrencyRepository::class, function ($app) {
            return new CurrencyRepository(new \App\Models\Currency());
        });

        $this->app->singleton(StockRepository::class, function ($app) {
            return new StockRepository(new \App\Models\Stock());
        });

        $this->app->singleton(CryptoRepository::class, function ($app) {
            return new CryptoRepository(new \App\Models\Crypto());
        });

        $this->app->singleton(NewsRepository::class, function ($app) {
            return new NewsRepository(new \App\Models\News());
        });

        $this->app->singleton(AlertRepository::class, function ($app) {
            return new AlertRepository(new \App\Models\Alert());
        });

        $this->app->singleton(AlphaVantageClient::class, function () {
            return AlphaVantageClient::makeFromConfig();
        });

        $this->app->singleton(StockSyncService::class, function ($app) {
            return new StockSyncService(
                client: $app->make(AlphaVantageClient::class),
                stocks: $app->make(StockRepository::class),
            );
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        \App\Models\Currency::observe(\App\Observers\PriceChangeObserver::class);
        \App\Models\Stock::observe(\App\Observers\PriceChangeObserver::class);
        \App\Models\Crypto::observe(\App\Observers\PriceChangeObserver::class);
    }
}

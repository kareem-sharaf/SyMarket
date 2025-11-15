<?php

namespace App\Console\Commands;

use App\Jobs\RefreshCurrenciesJob;
use Illuminate\Console\Command;

class TestUniRateCommand extends Command
{
    protected $signature = 'test:unirate';
    protected $description = 'Test UniRate API and refresh currencies';

    public function handle()
    {
        $this->info('Testing UniRate API...');
        $apiKey = config('services.unirate.key');
        $this->info('API Key: ' . ($apiKey ? substr($apiKey, 0, 20) . '...' : 'NOT FOUND'));

        // Test direct API call
        $this->info('');
        $this->info('Testing direct API call...');
        try {
            $provider = new \App\Providers\PriceProvider\UniRateProvider(
                new \GuzzleHttp\Client(),
                $apiKey
            );

            $currencies = $provider->fetchCurrencies();
            $this->info('Fetched currencies: ' . count($currencies));

            if (count($currencies) > 0) {
                $this->table(
                    ['Symbol', 'Name', 'Rate'],
                    array_map(fn($c) => [$c['symbol'], $c['name'], $c['rate']], $currencies)
                );
            } else {
                $this->warn('No currencies returned from API!');
                $this->info('Check logs: storage/logs/laravel.log');
            }
        } catch (\Exception $e) {
            $this->error('Error: ' . $e->getMessage());
            return 1;
        }

        // Run job to save to database
        $this->info('');
        $this->info('Running RefreshCurrenciesJob to save to database...');
        RefreshCurrenciesJob::dispatchSync();

        $dbCurrencies = \App\Models\Currency::all();
        $this->info('Currencies in database: ' . $dbCurrencies->count());

        if ($dbCurrencies->count() > 0) {
            $this->table(
                ['Symbol', 'Name', 'Rate', 'Updated At'],
                $dbCurrencies->map(fn($c) => [
                    $c->symbol,
                    $c->name,
                    $c->rate,
                    $c->updated_at?->format('Y-m-d H:i:s') ?? 'N/A'
                ])->toArray()
            );
        } else {
            $this->warn('No currencies found in database!');
        }

        return 0;
    }
}

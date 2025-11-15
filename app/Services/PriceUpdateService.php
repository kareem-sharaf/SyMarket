<?php

namespace App\Services;

use App\Events\PriceUpdated;
use App\Models\Crypto;
use App\Models\Currency;
use App\Models\Stock;
use App\Providers\PriceProvider\PriceProviderInterface;
use App\Repositories\Eloquent\CryptoRepository;
use App\Repositories\Eloquent\CurrencyRepository;
use App\Repositories\Eloquent\StockRepository;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Carbon;

class PriceUpdateService
{
    public function __construct(
        private readonly PriceProviderInterface $provider,
        private readonly CurrencyRepository $currencies,
        private readonly StockRepository $stocks,
        private readonly CryptoRepository $cryptos,
    ) {
    }

    public function refreshAll(): void
    {
        $this->refreshCurrencies();
        $this->refreshStocks();
        $this->refreshCryptos();
        Cache::tags(['prices'])->flush();
    }

    public function refreshCurrencies(): void
    {
        foreach ($this->provider->fetchCurrencies() as $row) {
            /** @var Currency $model */
            $model = Currency::query()->firstOrNew(['symbol' => $row['symbol']]);
            $oldRate = $model->rate;
            $model->fill([
                'name' => $row['name'] ?? $model->name,
                'rate' => $row['rate'] ?? $model->rate,
                'change_percent' => $row['change_percent'] ?? 0,
            ])->save();

            // Broadcast update if price changed
            if ($oldRate != $model->rate) {
                event(new PriceUpdated('currency', [
                    'symbol' => $model->symbol,
                    'name' => $model->name,
                    'rate' => $model->rate,
                    'change_percent' => $model->change_percent,
                ]));
            }
        }
    }

    public function refreshStocks(): void
    {
        foreach ($this->provider->fetchStocks() as $row) {
            /** @var Stock $model */
            $model = Stock::query()->firstOrNew(['symbol' => $row['symbol']]);
            $oldPrice = $model->price;
            $model->fill([
                'name' => $row['name'] ?? $model->name,
                'price' => $row['price'] ?? $model->price,
                'change_percent' => $row['change_percent'] ?? 0,
            ])->save();

            // Broadcast update if price changed
            if ($oldPrice != $model->price) {
                event(new PriceUpdated('stock', [
                    'symbol' => $model->symbol,
                    'name' => $model->name,
                    'price' => $model->price,
                    'change_percent' => $model->change_percent,
                ]));
            }
        }
    }

    public function refreshCryptos(): void
    {
        $rows = $this->provider->fetchCryptos();

        foreach ($rows as $row) {
            /** @var Crypto $model */
            $model = Crypto::query()->firstOrNew(['symbol' => $row['symbol']]);
            $oldPrice = $model->price;
            $model->fill([
                'name' => $row['name'] ?? $model->name,
                'price' => $row['price'] ?? $model->price,
                'change_percent' => $row['change_percent'] ?? 0,
                'image_url' => $row['image_url'] ?? $model->image_url,
                'market_cap_rank' => $row['market_cap_rank'] ?? $model->market_cap_rank,
                'market_cap' => $row['market_cap'] ?? $model->market_cap,
                'total_volume' => $row['total_volume'] ?? $model->total_volume,
                'circulating_supply' => $row['circulating_supply'] ?? $model->circulating_supply,
                'total_supply' => $row['total_supply'] ?? $model->total_supply,
                'max_supply' => $row['max_supply'] ?? $model->max_supply,
                'high_24h' => $row['high_24h'] ?? $model->high_24h,
                'low_24h' => $row['low_24h'] ?? $model->low_24h,
                'price_change_24h' => $row['price_change_24h'] ?? $model->price_change_24h,
                'price_change_percentage_1h' => $row['price_change_percentage_1h'] ?? $model->price_change_percentage_1h,
                'price_change_percentage_7d' => $row['price_change_percentage_7d'] ?? $model->price_change_percentage_7d,
                'ath' => $row['ath'] ?? $model->ath,
                'ath_change_percentage' => $row['ath_change_percentage'] ?? $model->ath_change_percentage,
                'ath_date' => $this->parseDate($row['ath_date'] ?? null),
                'atl' => $row['atl'] ?? $model->atl,
                'atl_change_percentage' => $row['atl_change_percentage'] ?? $model->atl_change_percentage,
                'atl_date' => $this->parseDate($row['atl_date'] ?? null),
                'last_traded_at' => $this->parseDate($row['last_traded_at'] ?? null),
            ])->save();

            // Broadcast update if price changed
            if ($oldPrice != $model->price) {
                event(new PriceUpdated('crypto', [
                    'symbol' => $model->symbol,
                    'name' => $model->name,
                    'price' => $model->price,
                    'change_percent' => $model->change_percent,
                ]));
            }
        }

        if (!empty($rows)) {
            $this->cryptos->forgetCache();
        }
    }

    private function parseDate(?string $value): ?Carbon
    {
        if (empty($value)) {
            return null;
        }

        try {
            return Carbon::parse($value);
        } catch (\Throwable) {
            return null;
        }
    }
}



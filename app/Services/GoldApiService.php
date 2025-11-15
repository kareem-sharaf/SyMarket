<?php

namespace App\Services;

use App\Models\MetalPrice;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use InvalidArgumentException;
use RuntimeException;
use Throwable;

class GoldApiService
{
    /**
     * List of supported metal symbols.
     */
    public const METALS = [
        'XAU', // Gold
        'XAG', // Silver
        'XPT', // Platinum
        'XPD', // Palladium
    ];

    /**
     * List of supported quote currencies.
     */
    public const SUPPORTED_CURRENCIES = [
        'USD',
        'EUR',
        'GBP',
        'AED',
        'SAR',
        'EGP',
    ];

    private const CACHE_TTL_MINUTES = 10;
    private const OUNCE_TO_GRAM = 31.1034768;

    /**
     * Fetch metal prices for the given currency with caching.
     */
    public function getPricesForCurrency(string $currency): Collection
    {
        $currency = strtoupper($currency);

        if (!in_array($currency, self::SUPPORTED_CURRENCIES, true)) {
            throw new InvalidArgumentException("Unsupported currency [{$currency}] requested.");
        }

        $cacheKey = "metal_prices:{$currency}";

        $ttl = now()->addMinutes(self::CACHE_TTL_MINUTES);
        $store = Cache::getStore();

        if (method_exists($store, 'tags')) {
            return Cache::tags(['metal-prices', 'prices'])->remember(
                $cacheKey,
                $ttl,
                fn () => $this->fetchFreshPrices($currency)
            );
        }

        return Cache::remember(
            $cacheKey,
            $ttl,
            fn () => $this->fetchFreshPrices($currency)
        );
    }

    /**
     * Return the gold-to-silver ratio for the given currency if both prices are available.
     */
    public function getGoldSilverRatio(string $currency): ?float
    {
        $prices = $this->getPricesForCurrency($currency);

        $gold = $prices->get('XAU');
        $silver = $prices->get('XAG');

        if (!$gold || !$silver || empty($gold['price_per_ounce']) || empty($silver['price_per_ounce'])) {
            return null;
        }

        if ((float) $silver['price_per_ounce'] <= 0) {
            return null;
        }

        return round((float) $gold['price_per_ounce'] / (float) $silver['price_per_ounce'], 2);
    }

    /**
     * Expose supported currencies.
     *
     * @return array<int, string>
     */
    public function supportedCurrencies(): array
    {
        return self::SUPPORTED_CURRENCIES;
    }

    /**
     * Fetch latest prices from GoldAPI and persist them.
     */
    private function fetchFreshPrices(string $currency): Collection
    {
        try {
            return collect(self::METALS)->mapWithKeys(function (string $metal) use ($currency) {
                $payload = $this->requestMetalQuote($metal, $currency);
                $snapshot = $this->mapPayloadToSnapshot($metal, $currency, $payload);

                MetalPrice::query()->updateOrCreate(
                    [
                        'metal' => $snapshot['metal'],
                        'currency' => $snapshot['currency'],
                    ],
                    [
                        'price_per_ounce' => $snapshot['price_per_ounce'],
                        'price_per_gram' => $snapshot['price_per_gram'],
                        'fetched_at' => $snapshot['fetched_at'],
                    ]
                );

                return [$metal => $snapshot];
            });
        } catch (Throwable $exception) {
            return $this->fallbackFromDatabase($currency);
        }
    }

    /**
     * Map the GoldAPI response into a normalized snapshot.
     *
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>
     */
    private function mapPayloadToSnapshot(string $metal, string $currency, array $payload): array
    {
        $pricePerOunce = $this->extractPricePerOunce($payload);
        $pricePerGram = $pricePerOunce / self::OUNCE_TO_GRAM;

        $fetchedAt = isset($payload['timestamp'])
            ? Carbon::createFromTimestampUTC((int) $payload['timestamp'])
            : now();

        return [
            'metal' => $metal,
            'currency' => $currency,
            'price_per_ounce' => round($pricePerOunce, 4),
            'price_per_gram' => round($pricePerGram, 4),
            'carats' => [
                '24' => round($pricePerGram, 4),
                '21' => round($pricePerGram * (21 / 24), 4),
                '18' => round($pricePerGram * (18 / 24), 4),
            ],
            'fetched_at' => $fetchedAt,
            'stale' => false,
        ];
    }

    /**
     * Determine the per-ounce price from the payload.
     *
     * @param  array<string, mixed>  $payload
     */
    private function extractPricePerOunce(array $payload): float
    {
        $price = $payload['price'] ?? $payload['ask'] ?? null;

        if ($price === null) {
            throw new RuntimeException('GoldAPI response missing price data.');
        }

        return (float) $price;
    }

    /**
     * @return array<string, mixed>
     */
    private function requestMetalQuote(string $metal, string $currency): array
    {
        $response = Http::baseUrl(config('services.goldapi.base_url'))
            ->withHeaders([
                'x-access-token' => config('services.goldapi.key'),
                'Content-Type' => 'application/json',
            ])
            ->acceptJson()
            ->get("/{$metal}/{$currency}");

        if ($response->failed()) {
            $message = $response->json('error') ?? $response->body();
            throw new RuntimeException("GoldAPI request failed: {$message}");
        }

        return $response->json();
    }

    /**
     * Build a cached snapshot from the database if the API call fails.
     */
    private function fallbackFromDatabase(string $currency): Collection
    {
        return MetalPrice::query()
            ->where('currency', $currency)
            ->get()
            ->mapWithKeys(function (MetalPrice $record) {
                $pricePerGram = (float) $record->price_per_gram;

                return [
                    $record->metal => [
                        'metal' => $record->metal,
                        'currency' => $record->currency,
                        'price_per_ounce' => (float) $record->price_per_ounce,
                        'price_per_gram' => round($pricePerGram, 4),
                        'carats' => [
                            '24' => round($pricePerGram, 4),
                            '21' => round($pricePerGram * (21 / 24), 4),
                            '18' => round($pricePerGram * (18 / 24), 4),
                        ],
                        'fetched_at' => $record->fetched_at ?? $record->updated_at,
                        'stale' => true,
                    ],
                ];
            });
    }
}



<?php

namespace App\Services;

use GuzzleHttp\Client;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class CurrencyService
{
    protected string $baseUrl = 'https://api.unirateapi.com/api';
    protected string $apiKey;

    public function __construct()
    {
        $this->apiKey = config('services.unirate.key');
    }

    /**
     * Get currency exchange rates from UniRate API
     *
     * @param string $base Base currency (default: USD)
     * @param string|null $to Specific currency code (optional)
     * @return array
     */
    public function getRates(string $base = 'USD', ?string $to = null): array
    {
        $cacheKey = "currency_rates_{$base}" . ($to ? "_{$to}" : '');

        return Cache::remember($cacheKey, 3600, function () use ($base, $to) {
            try {
                $endpoint = $this->baseUrl . '/rates';

                $client = new Client();
                $resp = $client->get($endpoint, [
                    'query' => [
                        'api_key' => $this->apiKey,
                        'base' => $base,
                    ],
                    'headers' => [
                        'Accept' => 'application/json',
                        'Authorization' => "Bearer {$this->apiKey}",
                        'X-API-Key' => $this->apiKey,
                    ],
                    'http_errors' => false,
                    'timeout' => 10,
                ]);

                $statusCode = $resp->getStatusCode();
                $body = (string) $resp->getBody();
                $data = json_decode($body, true) ?? [];

                if ($statusCode !== 200) {
                    Log::error('UniRate API failed', [
                        'endpoint' => $endpoint,
                        'status' => $statusCode,
                        'response' => substr($body, 0, 500),
                    ]);
                    throw new \Exception('Failed to fetch rates from UniRate API');
                }

                // Extract rates from response
                $rates = $data['rates'] ?? $data['data']['rates'] ?? $data['data'] ?? [];

                if (empty($rates)) {
                    Log::warning('UniRate API: No rates found in response', [
                        'endpoint' => $endpoint,
                        'response_structure' => array_keys($data),
                    ]);
                    return [];
                }

                // If specific currency requested, return only that
                if ($to && isset($rates[$to])) {
                    return [
                        'base' => $base,
                        'target' => $to,
                        'rate' => (float) $rates[$to],
                        'timestamp' => $data['timestamp'] ?? $data['date'] ?? now()->toISOString(),
                    ];
                }

                // Return all rates
                $result = [
                    'base' => $base,
                    'timestamp' => $data['timestamp'] ?? $data['date'] ?? now()->toISOString(),
                    'rates' => [],
                ];

                foreach ($rates as $symbol => $rate) {
                    $result['rates'][$symbol] = (float) $rate;
                }

                return $result;
            } catch (\Exception $e) {
                Log::error('CurrencyService exception', [
                    'endpoint' => $this->baseUrl . '/rates',
                    'message' => $e->getMessage(),
                    'trace' => $e->getTraceAsString(),
                ]);
                throw $e;
            }
        });
    }

    /**
     * Check if UniRate API is accessible
     *
     * @return bool
     */
    public function isApiAvailable(): bool
    {
        try {
            $rates = $this->getRates('USD');
            return !empty($rates);
        } catch (\Exception $e) {
            return false;
        }
    }
}

<?php

namespace App\Services;

use GuzzleHttp\Client;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class UniRateService
{
    protected string $baseUrl = 'https://api.unirateapi.com/api';
    protected string $apiKey;
    protected Client $http;

    public function __construct()
    {
        $this->apiKey = config('services.unirate.key');
        $this->http = new Client([
            'timeout' => 15,
            'http_errors' => false,
        ]);
    }

    /**
     * Get current exchange rates
     * GET /api/rates
     */
    public function getRates(?string $base = 'USD', ?string $to = null): array
    {
        $cacheKey = "unirate_rates_{$base}" . ($to ? "_{$to}" : '');
        
        return Cache::remember($cacheKey, 300, function () use ($base, $to) {
            try {
                $endpoint = $this->baseUrl . '/rates';
                $query = ['api_key' => $this->apiKey];
                
                if ($base) {
                    $query['base'] = $base;
                }
                if ($to) {
                    $query['to'] = $to;
                }

                $resp = $this->http->get($endpoint, [
                    'query' => $query,
                    'headers' => [
                        'Accept' => 'application/json',
                        'Authorization' => "Bearer {$this->apiKey}",
                        'X-API-Key' => $this->apiKey,
                    ],
                ]);

                return $this->handleResponse($resp, 'getRates');
            } catch (\Exception $e) {
                Log::error('UniRate getRates error', ['message' => $e->getMessage()]);
                throw $e;
            }
        });
    }

    /**
     * Convert currency
     * GET /api/convert
     */
    public function convert(float $amount, string $from, string $to): array
    {
        $cacheKey = "unirate_convert_{$amount}_{$from}_{$to}";
        
        return Cache::remember($cacheKey, 300, function () use ($amount, $from, $to) {
            try {
                $endpoint = $this->baseUrl . '/convert';
                
                $resp = $this->http->get($endpoint, [
                    'query' => [
                        'api_key' => $this->apiKey,
                        'amount' => $amount,
                        'from' => $from,
                        'to' => $to,
                    ],
                    'headers' => [
                        'Accept' => 'application/json',
                        'Authorization' => "Bearer {$this->apiKey}",
                        'X-API-Key' => $this->apiKey,
                    ],
                ]);

                return $this->handleResponse($resp, 'convert');
            } catch (\Exception $e) {
                Log::error('UniRate convert error', ['message' => $e->getMessage()]);
                throw $e;
            }
        });
    }

    /**
     * Get all supported currencies
     * GET /api/currencies
     */
    public function getCurrencies(): array
    {
        $cacheKey = 'unirate_currencies_all';
        
        return Cache::remember($cacheKey, 3600, function () {
            try {
                $endpoint = $this->baseUrl . '/currencies';
                
                $resp = $this->http->get($endpoint, [
                    'query' => ['api_key' => $this->apiKey],
                    'headers' => [
                        'Accept' => 'application/json',
                        'Authorization' => "Bearer {$this->apiKey}",
                        'X-API-Key' => $this->apiKey,
                    ],
                ]);

                return $this->handleResponse($resp, 'getCurrencies');
            } catch (\Exception $e) {
                Log::error('UniRate getCurrencies error', ['message' => $e->getMessage()]);
                throw $e;
            }
        });
    }

    /**
     * Get historical rates for a specific date
     * GET /api/historical/rates
     */
    public function getHistoricalRates(string $date, ?string $base = 'USD', ?string $to = null): array
    {
        $cacheKey = "unirate_historical_{$date}_{$base}" . ($to ? "_{$to}" : '');
        
        return Cache::remember($cacheKey, 86400, function () use ($date, $base, $to) {
            try {
                $endpoint = $this->baseUrl . '/historical/rates';
                $query = [
                    'api_key' => $this->apiKey,
                    'date' => $date,
                ];
                
                if ($base) {
                    $query['base'] = $base;
                }
                if ($to) {
                    $query['to'] = $to;
                }

                $resp = $this->http->get($endpoint, [
                    'query' => $query,
                    'headers' => [
                        'Accept' => 'application/json',
                        'Authorization' => "Bearer {$this->apiKey}",
                        'X-API-Key' => $this->apiKey,
                    ],
                ]);

                return $this->handleResponse($resp, 'getHistoricalRates');
            } catch (\Exception $e) {
                Log::error('UniRate getHistoricalRates error', ['message' => $e->getMessage()]);
                throw $e;
            }
        });
    }

    /**
     * Get time series data for a date range
     * GET /api/historical/timeseries
     */
    public function getTimeSeries(string $startDate, string $endDate, ?string $base = 'USD', ?string $to = null): array
    {
        $cacheKey = "unirate_timeseries_{$startDate}_{$endDate}_{$base}" . ($to ? "_{$to}" : '');
        
        return Cache::remember($cacheKey, 3600, function () use ($startDate, $endDate, $base, $to) {
            try {
                $endpoint = $this->baseUrl . '/historical/timeseries';
                $query = [
                    'api_key' => $this->apiKey,
                    'start_date' => $startDate,
                    'end_date' => $endDate,
                ];
                
                if ($base) {
                    $query['base'] = $base;
                }
                if ($to) {
                    $query['to'] = $to;
                }

                $resp = $this->http->get($endpoint, [
                    'query' => $query,
                    'headers' => [
                        'Accept' => 'application/json',
                        'Authorization' => "Bearer {$this->apiKey}",
                        'X-API-Key' => $this->apiKey,
                    ],
                ]);

                return $this->handleResponse($resp, 'getTimeSeries');
            } catch (\Exception $e) {
                Log::error('UniRate getTimeSeries error', ['message' => $e->getMessage()]);
                throw $e;
            }
        });
    }

    /**
     * Get VAT rates for all countries
     * GET /api/vat/rates
     */
    public function getVatRates(?string $countryCode = null): array
    {
        $cacheKey = 'unirate_vat_rates' . ($countryCode ? "_{$countryCode}" : '');
        
        return Cache::remember($cacheKey, 86400, function () use ($countryCode) {
            try {
                $endpoint = $this->baseUrl . '/vat/rates';
                $query = ['api_key' => $this->apiKey];
                
                if ($countryCode) {
                    $query['country'] = $countryCode;
                }

                $resp = $this->http->get($endpoint, [
                    'query' => $query,
                    'headers' => [
                        'Accept' => 'application/json',
                        'Authorization' => "Bearer {$this->apiKey}",
                        'X-API-Key' => $this->apiKey,
                    ],
                ]);

                return $this->handleResponse($resp, 'getVatRates');
            } catch (\Exception $e) {
                Log::error('UniRate getVatRates error', ['message' => $e->getMessage()]);
                throw $e;
            }
        });
    }

    /**
     * Handle API response and errors
     */
    protected function handleResponse($response, string $method): array
    {
        $statusCode = $response->getStatusCode();
        $body = (string) $response->getBody();
        $data = json_decode($body, true) ?? [];

        if ($statusCode === 401) {
            Log::error('UniRate API: Unauthorized', ['method' => $method]);
            throw new \Exception('API Key غير صحيح. يرجى التحقق من إعدادات API Key.');
        }

        if ($statusCode === 503) {
            Log::error('UniRate API: Service Unavailable', ['method' => $method]);
            throw new \Exception('خدمة UniRate غير متاحة حالياً. يرجى المحاولة لاحقاً.');
        }

        if ($statusCode !== 200) {
            $errorMessage = $data['message'] ?? $data['error'] ?? 'خطأ غير معروف من API';
            Log::error('UniRate API error', [
                'method' => $method,
                'status' => $statusCode,
                'response' => substr($body, 0, 500),
            ]);
            throw new \Exception("خطأ من UniRate API: {$errorMessage}");
        }

        return $data;
    }

    /**
     * Check if API is available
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


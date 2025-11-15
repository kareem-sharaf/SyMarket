<?php

namespace App\Providers\PriceProvider;

use GuzzleHttp\Client;
use Illuminate\Support\Facades\Log;

class UniRateProvider implements PriceProviderInterface
{
    protected string $baseUrl = 'https://api.unirateapi.com/api';

    public function __construct(
        private readonly Client $http,
        private readonly string $apiKey
    ) {}

    public function fetchCryptos(): array
    {
        return [];
    }

    public function fetchCurrencies(): array
    {
        try {
            // UniRate API endpoint: GET /api/rates
            $endpoint = $this->baseUrl . '/rates';

            // Try multiple authentication methods
            // Method 1: Query parameter (most common)
            $resp = $this->http->get($endpoint, [
                'query' => [
                    'api_key' => $this->apiKey,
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
                return [];
            }

            // Extract rates from response
            // Possible response structures:
            // - { "rates": { "USD": 1, "EUR": 0.85, ... }, "base": "USD", "date": "..." }
            // - { "data": { "rates": { ... } }, "success": true }
            // - { "rates": { ... } }
            $rates = $data['rates'] ?? $data['data']['rates'] ?? $data['data'] ?? [];
            $baseCurrency = $data['base'] ?? 'USD';

            if (empty($rates) || !is_array($rates)) {
                Log::warning('UniRate API: No rates found in response', [
                    'endpoint' => $endpoint,
                    'response_structure' => array_keys($data),
                ]);
                return [];
            }

            // Fetch all currencies from API response
            $rows = [];

            foreach ($rates as $symbol => $rateValue) {
                // Skip if symbol is not a valid string or is empty
                if (!is_string($symbol) || empty($symbol)) {
                    continue;
                }

                // Convert rate to float
                $rate = (float) $rateValue;

                // If base currency is not USD and this is the base currency, set rate to 1.0
                if ($symbol === $baseCurrency) {
                    $rate = 1.0;
                }

                // Get currency name
                $name = $this->getCurrencyName($symbol);

                $rows[] = [
                    'symbol' => strtoupper($symbol),
                    'name' => $name,
                    'rate' => $rate,
                    'change_percent' => 0.0, // Will be improved with historical data later
                ];
            }

            Log::info('UniRate API: Successfully fetched currencies', [
                'endpoint' => $endpoint,
                'count' => count($rows),
            ]);

            return $rows;
        } catch (\Exception $e) {
            Log::error('UniRate API exception', [
                'endpoint' => $this->baseUrl . '/rates',
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return [];
        }
    }

    public function fetchStocks(): array
    {
        return [];
    }

    /**
     * Get currency name from symbol
     */
    private function getCurrencyName(string $symbol): string
    {
        $currencyNames = [
            'USD' => 'US Dollar',
            'EUR' => 'Euro',
            'GBP' => 'British Pound',
            'JPY' => 'Japanese Yen',
            'AUD' => 'Australian Dollar',
            'CAD' => 'Canadian Dollar',
            'CHF' => 'Swiss Franc',
            'CNY' => 'Chinese Yuan',
            'INR' => 'Indian Rupee',
            'SGD' => 'Singapore Dollar',
            'HKD' => 'Hong Kong Dollar',
            'NZD' => 'New Zealand Dollar',
            'MXN' => 'Mexican Peso',
            'BRL' => 'Brazilian Real',
            'ZAR' => 'South African Rand',
            'RUB' => 'Russian Ruble',
            'KRW' => 'South Korean Won',
            'TRY' => 'Turkish Lira',
            'AED' => 'UAE Dirham',
            'SAR' => 'Saudi Riyal',
            'EGP' => 'Egyptian Pound',
            'ILS' => 'Israeli Shekel',
            'PLN' => 'Polish Zloty',
            'SEK' => 'Swedish Krona',
            'NOK' => 'Norwegian Krone',
            'DKK' => 'Danish Krone',
            'THB' => 'Thai Baht',
            'MYR' => 'Malaysian Ringgit',
            'IDR' => 'Indonesian Rupiah',
            'PHP' => 'Philippine Peso',
            'VND' => 'Vietnamese Dong',
            'SYP' => 'Syrian Pound',
            'IQD' => 'Iraqi Dinar',
            'JOD' => 'Jordanian Dinar',
            'LBP' => 'Lebanese Pound',
            'KWD' => 'Kuwaiti Dinar',
            'BHD' => 'Bahraini Dinar',
            'OMR' => 'Omani Rial',
            'QAR' => 'Qatari Riyal',
            'PKR' => 'Pakistani Rupee',
            'BDT' => 'Bangladeshi Taka',
            'LKR' => 'Sri Lankan Rupee',
            'NPR' => 'Nepalese Rupee',
            'AFN' => 'Afghan Afghani',
            'IRR' => 'Iranian Rial',
            'AZN' => 'Azerbaijani Manat',
            'AMD' => 'Armenian Dram',
            'GEL' => 'Georgian Lari',
            'KZT' => 'Kazakhstani Tenge',
            'UZS' => 'Uzbekistani Som',
            'TJS' => 'Tajikistani Somoni',
            'TMT' => 'Turkmenistani Manat',
            'KGS' => 'Kyrgystani Som',
            'MNT' => 'Mongolian Tugrik',
            'XOF' => 'West African CFA Franc',
            'XAF' => 'Central African CFA Franc',
            'NGN' => 'Nigerian Naira',
            'KES' => 'Kenyan Shilling',
            'UGX' => 'Ugandan Shilling',
            'TZS' => 'Tanzanian Shilling',
            'ETB' => 'Ethiopian Birr',
            'GHS' => 'Ghanaian Cedi',
            'XCD' => 'East Caribbean Dollar',
            'ARS' => 'Argentine Peso',
            'CLP' => 'Chilean Peso',
            'COP' => 'Colombian Peso',
            'PEN' => 'Peruvian Sol',
            'UYU' => 'Uruguayan Peso',
            'VES' => 'Venezuelan Bolívar',
            'BOB' => 'Bolivian Boliviano',
            'PYG' => 'Paraguayan Guaraní',
            'GYD' => 'Guyanese Dollar',
            'SRD' => 'Surinamese Dollar',
            'TTD' => 'Trinidad and Tobago Dollar',
            'JMD' => 'Jamaican Dollar',
            'BBD' => 'Barbadian Dollar',
            'BZD' => 'Belize Dollar',
            'BMD' => 'Bermudan Dollar',
            'BSD' => 'Bahamian Dollar',
            'CUP' => 'Cuban Peso',
            'DOP' => 'Dominican Peso',
            'HTG' => 'Haitian Gourde',
            'CRC' => 'Costa Rican Colón',
            'PAB' => 'Panamanian Balboa',
            'NIO' => 'Nicaraguan Córdoba',
            'HNL' => 'Honduran Lempira',
            'GTQ' => 'Guatemalan Quetzal',
            'BWP' => 'Botswanan Pula',
            'SZL' => 'Swazi Lilangeni',
            'LSL' => 'Lesotho Loti',
            'NAD' => 'Namibian Dollar',
            'MZN' => 'Mozambican Metical',
            'MGA' => 'Malagasy Ariary',
            'MUR' => 'Mauritian Rupee',
            'SCR' => 'Seychellois Rupee',
            'MVR' => 'Maldivian Rufiyaa',
            'MOP' => 'Macanese Pataca',
            'MMK' => 'Myanma Kyat',
            'LAK' => 'Laotian Kip',
            'KHR' => 'Cambodian Riel',
            'BND' => 'Brunei Dollar',
            'FJD' => 'Fijian Dollar',
            'PGK' => 'Papua New Guinean Kina',
            'SBD' => 'Solomon Islands Dollar',
            'VUV' => 'Vanuatu Vatu',
            'WST' => 'Samoan Tala',
            'TOP' => 'Tongan Pa\'anga',
            'XPF' => 'CFP Franc',
            'ISK' => 'Icelandic Króna',
            'CZK' => 'Czech Koruna',
            'HUF' => 'Hungarian Forint',
            'RON' => 'Romanian Leu',
            'BGN' => 'Bulgarian Lev',
            'HRK' => 'Croatian Kuna',
            'RSD' => 'Serbian Dinar',
            'BAM' => 'Bosnia-Herzegovina Convertible Mark',
            'MKD' => 'Macedonian Denar',
            'ALL' => 'Albanian Lek',
            'MDL' => 'Moldovan Leu',
            'UAH' => 'Ukrainian Hryvnia',
            'BYN' => 'Belarusian Ruble',
            'BYR' => 'Belarusian Ruble (old)',
        ];

        return $currencyNames[strtoupper($symbol)] ?? strtoupper($symbol);
    }
}

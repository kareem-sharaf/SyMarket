<?php

namespace App\Http\Controllers;

use App\Models\CurrencyConversion;
use App\Services\UniRateService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\HtmlString;

class UniRateController extends Controller
{
    public function __construct(
        private readonly UniRateService $unirateService
    ) {}

    /**
     * Display exchange rates page
     * عرض صفحة أسعار الصرف
     */
    public function rates(Request $request)
    {
        $allowedBases = ['EUR', 'USD', 'GBP', 'JPY', 'CHF'];
        $featuredCurrencies = ['USD', 'EUR', 'GBP', 'JPY', 'CHF'];

        $requestedBase = strtoupper($request->get('base', $allowedBases[0]));
        $base = in_array($requestedBase, $allowedBases, true) ? $requestedBase : $allowedBases[0];

        try {
            $query = [];
            if ($base !== 'EUR') {
                $query['from'] = $base;
            }

            $response = Http::timeout(10)
                ->acceptJson()
                ->get('https://api.frankfurter.app/latest', $query);

            if ($response->failed()) {
                throw new \RuntimeException(__('messages.unirate.error'));
            }

            $data = $response->json();

            if (!is_array($data) || empty($data['rates'])) {
                throw new \RuntimeException(__('messages.unirate.no_data'));
            }

            $currenciesList = $this->getCurrenciesList();
            $rates = collect($data['rates']);

            if (!$rates->has($base)) {
                $rates->put($base, 1);
            }

            $displayDate = Carbon::parse($data['date'] ?? now())
                ->locale(app()->getLocale())
                ->translatedFormat('Y-m-d');

            $rows = $rates
                ->map(function ($rate, $code) use ($currenciesList, $featuredCurrencies, $base, $displayDate) {
                    $name = $currenciesList[$code] ?? $this->getCurrencyName($code);
                    $flagCode = $this->resolveCurrencyFlag($code);

                    return [
                        'currency' => new HtmlString(sprintf(
                            '<div class="flex items-center gap-2"><img src="https://flagcdn.com/24x18/%s.webp" alt="%s" class="w-5 h-3 object-cover rounded border border-gray-200"><div><div class="font-semibold text-gray-900">%s</div><div class="text-xs text-gray-500">%s</div></div></div>',
                            e($flagCode),
                            e(__('messages.unirate.flag_alt', ['code' => $code])),
                            e($code),
                            e($name)
                        )),
                        'rate' => number_format((float) $rate, 4),
                        'date' => $displayDate,
                        'search' => strtolower($code . ' ' . $name),
                        'attributes' => [
                            'data-code' => $code,
                            'data-featured' => in_array($code, $featuredCurrencies, true) ? 'true' : 'false',
                        ],
                    ];
                })
                ->sortBy(function ($row) use ($featuredCurrencies) {
                    $code = $row['attributes']['data-code'] ?? null;
                    return [
                        in_array($code, $featuredCurrencies, true) ? 0 : 1,
                        $code,
                    ];
                })
                ->values();

            $columns = [
                ['key' => 'currency', 'label' => __('messages.unirate.currency')],
                ['key' => 'rate', 'label' => __('messages.unirate.rate'), 'class' => 'text-right font-semibold'],
                ['key' => 'date', 'label' => __('messages.unirate.date'), 'class' => 'text-right'],
            ];

            return view('unirate.rates', [
                'columns' => $columns,
                'rows' => $rows,
                'base' => $base,
                'baseOptions' => $allowedBases,
                'timestamp' => Carbon::parse($data['date'] ?? now()),
                'currencies' => $currenciesList,
                'featuredCurrencies' => $featuredCurrencies,
                'myConversions' => CurrencyConversion::where('user_id', Auth::id())
                    ->latest('converted_at')
                    ->take(20)
                    ->get(),
            ]);
        } catch (\Exception $e) {
            return view('unirate.rates', [
                'error' => $e->getMessage(),
                'currencies' => $this->getCurrenciesList(),
                'columns' => [],
                'rows' => collect(),
                'base' => $base,
                'baseOptions' => $allowedBases,
                'featuredCurrencies' => $featuredCurrencies,
                'myConversions' => CurrencyConversion::where('user_id', Auth::id())
                    ->latest('converted_at')
                    ->take(20)
                    ->get(),
            ]);
        }
    }

    /**
     * Display currency converter page
     * عرض صفحة تحويل العملات
     */
    public function converter()
    {
        $conversions = CurrencyConversion::where('user_id', Auth::id())
            ->latest('converted_at')
            ->take(20)
            ->get();

        return view('unirate.converter', [
            'currencies' => $this->getCurrenciesList(),
            'myConversions' => $conversions,
        ]);
    }

    /**
     * Perform currency conversion (AJAX)
     * تنفيذ تحويل العملة
     */
    public function convert(Request $request)
    {
        // Normalize input first
        $request->merge([
            'from' => strtoupper(trim($request->input('from', ''))),
            'to' => strtoupper(trim($request->input('to', ''))),
        ]);
        
        $validated = $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'from' => 'required|string|size:3|regex:/^[A-Z]{3}$/',
            'to' => 'required|string|size:3|regex:/^[A-Z]{3}$/',
        ], [
            'from.size' => 'العملة الأصلية يجب أن تكون 3 أحرف بالضبط',
            'from.regex' => 'العملة الأصلية يجب أن تكون أحرف إنجليزية فقط',
            'to.size' => 'العملة الهدف يجب أن تكون 3 أحرف بالضبط',
            'to.regex' => 'العملة الهدف يجب أن تكون أحرف إنجليزية فقط',
            'amount.min' => 'المبلغ يجب أن يكون أكبر من 0.01',
        ]);

        try {
            $data = $this->unirateService->convert(
                $validated['amount'],
                $validated['from'],
                $validated['to']
            );

            // Save conversion to database
            CurrencyConversion::create([
                'user_id' => Auth::id(),
                'amount' => $validated['amount'],
                'from_currency' => $validated['from'],
                'to_currency' => $validated['to'],
                'rate' => $data['rate'] ?? $data['exchange_rate'] ?? 0,
                'result' => $data['result'] ?? $data['converted_amount'] ?? 0,
            ]);

            return response()->json([
                'success' => true,
                'data' => $data,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Display historical rates page
     * عرض صفحة الأسعار التاريخية
     */
    public function historical(Request $request)
    {
        $date = $request->get('date', date('Y-m-d'));
        $base = $request->get('base', 'USD');
        $to = $request->get('to');

        try {
            $data = $this->unirateService->getHistoricalRates($date, $base, $to);
            
            return view('unirate.historical', [
                'data' => $data,
                'date' => $date,
                'base' => $base,
                'to' => $to,
                'currencies' => $this->getCurrenciesList(),
            ]);
        } catch (\Exception $e) {
            return view('unirate.historical', [
                'error' => $e->getMessage(),
                'date' => $date,
                'base' => $base,
                'currencies' => $this->getCurrenciesList(),
            ]);
        }
    }

    /**
     * Display time series chart page
     * عرض صفحة المخطط الزمني
     */
    public function timeSeries(Request $request)
    {
        $startDate = $request->get('start_date', date('Y-m-d', strtotime('-30 days')));
        $endDate = $request->get('end_date', date('Y-m-d'));
        $base = $request->get('base', 'USD');
        $to = $request->get('to', 'EUR');

        try {
            $data = $this->unirateService->getTimeSeries($startDate, $endDate, $base, $to);
            
            return view('unirate.timeseries', [
                'data' => $data,
                'startDate' => $startDate,
                'endDate' => $endDate,
                'base' => $base,
                'to' => $to,
                'currencies' => $this->getCurrenciesList(),
            ]);
        } catch (\Exception $e) {
            return view('unirate.timeseries', [
                'error' => $e->getMessage(),
                'startDate' => $startDate,
                'endDate' => $endDate,
                'base' => $base,
                'to' => $to,
                'currencies' => $this->getCurrenciesList(),
            ]);
        }
    }

    /**
     * Display VAT rates page
     * عرض صفحة ضريبة القيمة المضافة
     */
    public function vatRates(Request $request)
    {
        $countryCode = $request->get('country');

        try {
            $data = $this->unirateService->getVatRates($countryCode);
            
            return view('unirate.vat', [
                'vatRates' => $data['rates'] ?? $data['data'] ?? $data ?? [],
                'countryCode' => $countryCode,
            ]);
        } catch (\Exception $e) {
            return view('unirate.vat', [
                'error' => $e->getMessage(),
                'countryCode' => $countryCode,
            ]);
        }
    }

    /**
     * Get currencies list (AJAX)
     * الحصول على قائمة العملات
     */
    public function getCurrencies()
    {
        try {
            $data = $this->unirateService->getCurrencies();
            return response()->json([
                'success' => true,
                'data' => $data,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get currencies list for dropdowns
     */
    private function getCurrenciesList(): array
    {
        return Cache::remember('frankfurter_currencies', 86400, function () {
            try {
                $response = Http::timeout(10)
                    ->acceptJson()
                    ->get('https://api.frankfurter.app/currencies');

                if ($response->failed()) {
                    throw new \RuntimeException('Unable to load currencies');
                }

                $currencies = $response->json();

                if (is_array($currencies)) {
                    return $currencies;
                }
            } catch (\Exception $e) {
                //
            }

            return [
                'USD' => 'US Dollar',
                'EUR' => 'Euro',
                'GBP' => 'British Pound',
                'JPY' => 'Japanese Yen',
                'CHF' => 'Swiss Franc',
                'AED' => 'UAE Dirham',
                'SAR' => 'Saudi Riyal',
                'SYP' => 'Syrian Pound',
            ];
        });
    }

    /**
     * Get currency name from code
     */
    private function getCurrencyName(string $code): string
    {
        $names = [
            'USD' => 'US Dollar', 'EUR' => 'Euro', 'GBP' => 'British Pound',
            'JPY' => 'Japanese Yen', 'AUD' => 'Australian Dollar', 'CAD' => 'Canadian Dollar',
            'CHF' => 'Swiss Franc', 'CNY' => 'Chinese Yuan', 'INR' => 'Indian Rupee',
            'SGD' => 'Singapore Dollar', 'HKD' => 'Hong Kong Dollar', 'NZD' => 'New Zealand Dollar',
            'MXN' => 'Mexican Peso', 'BRL' => 'Brazilian Real', 'ZAR' => 'South African Rand',
            'RUB' => 'Russian Ruble', 'KRW' => 'South Korean Won', 'TRY' => 'Turkish Lira',
            'AED' => 'UAE Dirham', 'SAR' => 'Saudi Riyal', 'EGP' => 'Egyptian Pound',
            'ILS' => 'Israeli Shekel', 'PLN' => 'Polish Zloty', 'SEK' => 'Swedish Krona',
            'NOK' => 'Norwegian Krone', 'DKK' => 'Danish Krone', 'THB' => 'Thai Baht',
            'MYR' => 'Malaysian Ringgit', 'IDR' => 'Indonesian Rupiah', 'PHP' => 'Philippine Peso',
            'VND' => 'Vietnamese Dong', 'SYP' => 'Syrian Pound', 'IQD' => 'Iraqi Dinar',
            'JOD' => 'Jordanian Dinar', 'LBP' => 'Lebanese Pound', 'KWD' => 'Kuwaiti Dinar',
            'BHD' => 'Bahraini Dinar', 'OMR' => 'Omani Rial', 'QAR' => 'Qatari Riyal',
            'PKR' => 'Pakistani Rupee', 'BDT' => 'Bangladeshi Taka', 'LKR' => 'Sri Lankan Rupee',
        ];
        
        return $names[$code] ?? $code;
    }

    private function resolveCurrencyFlag(string $currencyCode): string
    {
        $map = [
            'USD' => 'us',
            'EUR' => 'eu',
            'GBP' => 'gb',
            'JPY' => 'jp',
            'CHF' => 'ch',
            'AUD' => 'au',
            'CAD' => 'ca',
            'NZD' => 'nz',
            'AED' => 'ae',
            'SAR' => 'sa',
            'SYP' => 'sy',
            'EGP' => 'eg',
            'TRY' => 'tr',
            'CNY' => 'cn',
            'INR' => 'in',
            'RUB' => 'ru',
            'ZAR' => 'za',
            'BRL' => 'br',
        ];

        return $map[$currencyCode] ?? strtolower(substr($currencyCode, 0, 2));
    }
}


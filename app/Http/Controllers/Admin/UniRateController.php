<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CurrencyConversion;
use App\Services\UniRateService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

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
        try {
            $base = $request->get('base', 'USD');
            $to = $request->get('to');
            
            $data = $this->unirateService->getRates($base, $to);
            
            return view('admin.unirate.rates', [
                'rates' => $data['rates'] ?? [],
                'base' => $data['base'] ?? $base,
                'timestamp' => $data['timestamp'] ?? $data['date'] ?? now(),
                'currencies' => $this->getCurrenciesList(),
            ]);
        } catch (\Exception $e) {
            return view('admin.unirate.rates', [
                'error' => $e->getMessage(),
                'currencies' => $this->getCurrenciesList(),
            ]);
        }
    }

    /**
     * Display currency converter page
     * عرض صفحة تحويل العملات
     */
    public function converter()
    {
        $conversions = CurrencyConversion::with('user')
            ->latest('converted_at')
            ->take(50)
            ->get();

        return view('admin.unirate.converter', [
            'currencies' => $this->getCurrenciesList(),
            'recentConversions' => $conversions,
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
            Log::error('Currency conversion error', [
                'message' => $e->getMessage(),
                'request' => $request->all(),
            ]);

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
            
            return view('admin.unirate.historical', [
                'data' => $data,
                'date' => $date,
                'base' => $base,
                'to' => $to,
                'currencies' => $this->getCurrenciesList(),
            ]);
        } catch (\Exception $e) {
            return view('admin.unirate.historical', [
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
            
            return view('admin.unirate.timeseries', [
                'data' => $data,
                'startDate' => $startDate,
                'endDate' => $endDate,
                'base' => $base,
                'to' => $to,
                'currencies' => $this->getCurrenciesList(),
            ]);
        } catch (\Exception $e) {
            return view('admin.unirate.timeseries', [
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
            
            return view('admin.unirate.vat', [
                'vatRates' => $data['rates'] ?? $data['data'] ?? $data ?? [],
                'countryCode' => $countryCode,
            ]);
        } catch (\Exception $e) {
            return view('admin.unirate.vat', [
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
        try {
            $data = $this->unirateService->getCurrencies();
            $currencies = $data['currencies'] ?? $data['data'] ?? $data ?? [];
            
            // If currencies is indexed array, convert to associative
            if (!empty($currencies) && is_array($currencies)) {
                $result = [];
                foreach ($currencies as $key => $value) {
                    if (is_array($value)) {
                        // If value is array with 'code' and 'name'
                        $code = $value['code'] ?? $value['symbol'] ?? $key;
                        $name = $value['name'] ?? $value['currency'] ?? $code;
                        $result[$code] = $name;
                    } elseif (is_numeric($key) && is_string($value)) {
                        // If indexed array (like ["USD", "EUR", ...]), use value as both code and name
                        $code = strtoupper(trim($value));
                        // Only include 3-character currency codes (standard ISO codes)
                        if (strlen($code) === 3 && ctype_alpha($code)) {
                            // Use currency name if available, otherwise use code
                            $result[$code] = $this->getCurrencyName($code);
                        }
                    } else {
                        // Already associative
                        $result[$key] = $value;
                    }
                }
                return $result;
            }
            
            return $currencies;
        } catch (\Exception $e) {
            // Fallback to common currencies
            return [
                'USD' => 'US Dollar',
                'EUR' => 'Euro',
                'GBP' => 'British Pound',
                'JPY' => 'Japanese Yen',
                'AED' => 'UAE Dirham',
                'SAR' => 'Saudi Riyal',
                'SYP' => 'Syrian Pound',
            ];
        }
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
}


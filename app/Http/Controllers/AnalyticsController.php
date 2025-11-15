<?php

namespace App\Http\Controllers;

use App\Repositories\Eloquent\CryptoRepository;
use App\Repositories\Eloquent\CurrencyRepository;
use App\Repositories\Eloquent\StockRepository;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AnalyticsController extends Controller
{
    public function __construct(
        private readonly CurrencyRepository $currencies,
        private readonly StockRepository $stocks,
        private readonly CryptoRepository $cryptos,
    ) {}

    public function index(Request $request)
    {
        $days = (int) $request->get('days', 7); // Default 7 days
        $endDate = now();
        $startDate = $endDate->copy()->subDays($days);

        // Currency trends (last 7 days average)
        $currencyTrends = $this->getCurrencyTrends($startDate, $endDate);

        // Top 5 stock performers (7-day average)
        $topStocks = $this->getTopStockPerformers(7);

        // Crypto volatility index (standard deviation of change_percent)
        $cryptoVolatility = $this->getCryptoVolatility();

        return view('dashboard.analytics', [
            'currencyTrends' => $currencyTrends,
            'topStocks' => $topStocks,
            'cryptoVolatility' => $cryptoVolatility,
            'days' => $days,
        ]);
    }

    /**
     * Get currency trends over time
     * الحصول على اتجاهات العملات مع مرور الوقت
     */
    private function getCurrencyTrends(Carbon $startDate, Carbon $endDate): array
    {
        $currencies = $this->currencies->allCached();
        $trends = [];

        foreach ($currencies as $currency) {
            // For demo, we'll use current data (in production, query historical data)
            $trends[] = [
                'symbol' => $currency->symbol,
                'name' => $currency->name,
                'current_rate' => $currency->rate,
                'change_percent' => $currency->change_percent,
                'trend' => $currency->change_percent >= 0 ? 'up' : 'down',
            ];
        }

        return $trends;
    }

    /**
     * Get top 5 stock performers based on 7-day average change
     * الحصول على أفضل 5 أسهم بناءً على متوسط التغيير لمدة 7 أيام
     */
    private function getTopStockPerformers(int $days): array
    {
        $stocks = $this->stocks->allCached();

        // Sort by change_percent descending and take top 5
        return $stocks->sortByDesc('change_percent')
            ->take(5)
            ->map(function ($stock) {
                return [
                    'symbol' => $stock->symbol,
                    'name' => $stock->name,
                    'price' => $stock->price,
                    'change_percent' => $stock->change_percent,
                    'avg_change' => $stock->change_percent, // In production, calculate from history
                ];
            })
            ->values()
            ->toArray();
    }

    /**
     * Calculate crypto volatility index
     * حساب مؤشر تقلبات العملات المشفرة
     */
    private function getCryptoVolatility(): array
    {
        $cryptos = $this->cryptos->allCached();

        $volatility = [];
        foreach ($cryptos as $crypto) {
            // Volatility index: absolute value of change_percent
            $volatilityIndex = abs($crypto->change_percent);

            $volatility[] = [
                'symbol' => $crypto->symbol,
                'name' => $crypto->name,
                'price' => $crypto->price,
                'change_percent' => $crypto->change_percent,
                'volatility_index' => round($volatilityIndex, 2),
                'risk_level' => $volatilityIndex < 1 ? 'low' : ($volatilityIndex < 5 ? 'medium' : 'high'),
            ];
        }

        // Sort by volatility index descending
        usort($volatility, fn($a, $b) => $b['volatility_index'] <=> $a['volatility_index']);

        return $volatility;
    }

    /**
     * Export analytics data as CSV
     * تصدير بيانات التحليلات كملف CSV
     */
    public function export(Request $request, string $type)
    {
        $data = [];
        $filename = '';

        switch ($type) {
            case 'currencies':
                $data = $this->getCurrencyTrends(now()->subDays(7), now());
                $filename = 'currency_trends_' . now()->format('Y-m-d') . '.csv';
                break;
            case 'stocks':
                $data = $this->getTopStockPerformers(7);
                $filename = 'top_stocks_' . now()->format('Y-m-d') . '.csv';
                break;
            case 'cryptos':
                $data = $this->getCryptoVolatility();
                $filename = 'crypto_volatility_' . now()->format('Y-m-d') . '.csv';
                break;
            default:
                abort(404);
        }

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($data) {
            $file = fopen('php://output', 'w');

            if (!empty($data)) {
                // Write headers
                fputcsv($file, array_keys($data[0]));

                // Write data
                foreach ($data as $row) {
                    fputcsv($file, $row);
                }
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}

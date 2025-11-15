<?php

namespace App\Http\Controllers;

use App\Services\GoldApiService;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class MetalPriceController extends Controller
{
    public function __construct(
        private readonly GoldApiService $goldApi
    ) {}

    public function index(Request $request)
    {
        $selectedCurrency = strtoupper($request->query('currency', 'USD'));

        if (!in_array($selectedCurrency, $this->goldApi->supportedCurrencies(), true)) {
            $selectedCurrency = 'USD';
        }

        $prices = $this->goldApi->getPricesForCurrency($selectedCurrency);
        $goldSilverRatio = $this->goldApi->getGoldSilverRatio($selectedCurrency);
        $lastUpdated = $this->resolveLastUpdatedTimestamp($prices);

        return view('dashboard.metals', [
            'prices' => $prices,
            'currency' => $selectedCurrency,
            'currencies' => $this->goldApi->supportedCurrencies(),
            'goldSilverRatio' => $goldSilverRatio,
            'lastUpdated' => $lastUpdated,
            'metalDetails' => $this->metalDetails(),
        ]);
    }

    private function resolveLastUpdatedTimestamp(Collection $prices): ?string
    {
        $timestamp = $prices
            ->map(fn(array $snapshot) => $snapshot['fetched_at'] ?? null)
            ->filter()
            ->max();

        if (!$timestamp) {
            return null;
        }

        if (method_exists($timestamp, 'toDateTimeString')) {
            return $timestamp->toDateTimeString();
        }

        return (string) $timestamp;
    }

    /**
     * @return array<string, array<string, string>>
     */
    private function metalDetails(): array
    {
        return [
            'XAU' => [
                'label' => __('messages.metals.gold'),
                'icon' => 'Au',
                'bg' => 'bg-yellow-100',
                'text' => 'text-yellow-700',
            ],
            'XAG' => [
                'label' => __('messages.metals.silver'),
                'icon' => 'Ag',
                'bg' => 'bg-gray-100',
                'text' => 'text-gray-600',
            ],
            'XPT' => [
                'label' => __('messages.metals.platinum'),
                'icon' => 'Pt',
                'bg' => 'bg-indigo-100',
                'text' => 'text-indigo-600',
            ],
            'XPD' => [
                'label' => __('messages.metals.palladium'),
                'icon' => 'Pd',
                'bg' => 'bg-emerald-100',
                'text' => 'text-emerald-600',
            ],
        ];
    }
}

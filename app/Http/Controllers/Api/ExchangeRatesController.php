<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\CurrencyService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ExchangeRatesController extends Controller
{
    public function __construct(
        private readonly CurrencyService $currencyService
    ) {}

    /**
     * Get exchange rates
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function getRates(Request $request): JsonResponse
    {
        try {
            $base = $request->query('base', 'USD');
            $to = $request->query('to');

            $rates = $this->currencyService->getRates($base, $to);

            return response()->json([
                'success' => true,
                'data' => $rates,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch exchange rates: ' . $e->getMessage(),
                'error' => config('app.debug') ? $e->getTraceAsString() : null,
            ], 500);
        }
    }
}

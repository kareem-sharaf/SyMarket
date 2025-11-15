<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Repositories\Eloquent\CurrencyRepository;
use Illuminate\Http\JsonResponse;

class CurrencyController extends Controller
{
    public function __construct(
        private readonly CurrencyRepository $repository
    ) {
    }

    public function index(): JsonResponse
    {
        $currencies = $this->repository->allCached()->map(function ($currency) {
            return [
                'id' => $currency->id,
                'symbol' => $currency->symbol,
                'name' => $currency->name,
                'rate' => $currency->rate,
                'change_percent' => $currency->change_percent,
                'updated_at' => $currency->updated_at?->toISOString(),
            ];
        });

        return response()->json([
            'success' => true,
            'data' => $currencies,
            'count' => $currencies->count(),
        ]);
    }

    public function show(string $symbol): JsonResponse
    {
        $currency = $this->repository->findBy(['symbol' => $symbol]);

        if (!$currency) {
            return response()->json([
                'success' => false,
                'message' => 'Currency not found',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'id' => $currency->id,
                'symbol' => $currency->symbol,
                'name' => $currency->name,
                'rate' => $currency->rate,
                'change_percent' => $currency->change_percent,
                'updated_at' => $currency->updated_at?->toISOString(),
            ],
        ]);
    }
}


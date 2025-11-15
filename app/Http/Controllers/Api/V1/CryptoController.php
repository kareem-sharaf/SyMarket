<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Crypto;
use App\Repositories\Eloquent\CryptoRepository;
use Illuminate\Http\JsonResponse;

class CryptoController extends Controller
{
    public function __construct(
        private readonly CryptoRepository $repository
    ) {
    }

    public function index(): JsonResponse
    {
        $cryptos = $this->repository->allCached()->map(fn ($crypto) => $this->serializeCrypto($crypto));

        return response()->json([
            'success' => true,
            'data' => $cryptos,
            'count' => $cryptos->count(),
        ]);
    }

    public function show(string $symbol): JsonResponse
    {
        $crypto = $this->repository->findBy(['symbol' => $symbol]);

        if (!$crypto) {
            return response()->json([
                'success' => false,
                'message' => 'Cryptocurrency not found',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $this->serializeCrypto($crypto),
        ]);
    }

    private function serializeCrypto(Crypto $crypto): array
    {
        return [
            'id' => $crypto->id,
            'symbol' => $crypto->symbol,
            'name' => $crypto->name,
            'price' => $crypto->price,
            'change_percent' => $crypto->change_percent,
            'price_change_24h' => $crypto->price_change_24h,
            'price_change_percentage_1h' => $crypto->price_change_percentage_1h,
            'price_change_percentage_7d' => $crypto->price_change_percentage_7d,
            'market_cap' => $crypto->market_cap,
            'market_cap_rank' => $crypto->market_cap_rank,
            'total_volume' => $crypto->total_volume,
            'circulating_supply' => $crypto->circulating_supply,
            'total_supply' => $crypto->total_supply,
            'max_supply' => $crypto->max_supply,
            'high_24h' => $crypto->high_24h,
            'low_24h' => $crypto->low_24h,
            'ath' => $crypto->ath,
            'ath_change_percentage' => $crypto->ath_change_percentage,
            'ath_date' => $crypto->ath_date?->toISOString(),
            'atl' => $crypto->atl,
            'atl_change_percentage' => $crypto->atl_change_percentage,
            'atl_date' => $crypto->atl_date?->toISOString(),
            'last_traded_at' => $crypto->last_traded_at?->toISOString(),
            'image_url' => $crypto->image_url,
            'updated_at' => $crypto->updated_at?->toISOString(),
        ];
    }
}


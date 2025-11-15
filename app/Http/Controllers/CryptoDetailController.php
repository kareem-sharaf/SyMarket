<?php

namespace App\Http\Controllers;

use App\Repositories\Eloquent\CryptoRepository;
use Illuminate\Http\Request;

class CryptoDetailController extends Controller
{
    public function __construct(
        private readonly CryptoRepository $repository
    ) {}

    public function index(Request $request)
    {
        $cryptos = $this->repository->allCached();

        // Search functionality
        $search = $request->get('search', '');
        if ($search) {
            $cryptos = $cryptos->filter(function ($crypto) use ($search) {
                return stripos($crypto->symbol, $search) !== false
                    || stripos($crypto->name, $search) !== false;
            });
        }

        // Sorting
        $sortBy = $request->get('sort_by', 'market_cap_rank');
        $sortOrder = $request->get('sort_order', 'asc');

        $cryptos = $cryptos->sortBy(function ($crypto) use ($sortBy) {
            return match ($sortBy) {
                'market_cap_rank' => $crypto->market_cap_rank ?? PHP_INT_MAX,
                'symbol' => $crypto->symbol,
                'name' => $crypto->name,
                'price' => $crypto->price,
                'change_percent' => $crypto->change_percent,
                'market_cap' => $crypto->market_cap,
                'total_volume' => $crypto->total_volume,
                default => $crypto->symbol,
            };
        }, SORT_REGULAR, $sortOrder === 'desc');

        return view('dashboard.cryptos', [
            'cryptos' => $cryptos->values(),
            'search' => $search,
            'sortBy' => $sortBy,
            'sortOrder' => $sortOrder,
        ]);
    }
}

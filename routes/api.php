<?php

use App\Http\Controllers\Api\DashboardDataController;
use App\Http\Controllers\Api\ExchangeRatesController;
use App\Http\Controllers\Api\V1\ApiTokenController;
use App\Http\Controllers\Api\V1\CryptoController;
use App\Http\Controllers\Api\V1\DashboardDataController as V1DashboardDataController;
use App\Http\Controllers\Api\V1\NewsController;
use App\Http\Controllers\Api\V1\StockController;
use App\Http\Controllers\Api\V1\CurrencyController;
use Illuminate\Support\Facades\Route;

// Combined dashboard data endpoint for AJAX (backward compatibility)
Route::get('/dashboard-data', [DashboardDataController::class, 'index']);

// Exchange Rates endpoint
Route::get('/exchange-rates', [ExchangeRatesController::class, 'getRates'])->name('exchange-rates');

// API v1 routes with rate limiting
Route::prefix('v1')->name('api.v1.')->middleware(['throttle:60,1'])->group(function () {
    // Public endpoints (no authentication required)
    Route::get('/dashboard-data', [V1DashboardDataController::class, 'index'])->name('dashboard-data');

    // Currency endpoints
    Route::get('/currencies', [CurrencyController::class, 'index'])->name('currencies.index');
    Route::get('/currencies/{symbol}', [CurrencyController::class, 'show'])->name('currencies.show');

    // Stock endpoints (higher rate limit for heavy endpoints)
    Route::middleware('throttle:30,1')->group(function () {
        Route::get('/stocks', [StockController::class, 'index'])->name('stocks.index');
        Route::get('/stocks/search', [StockController::class, 'search'])->name('stocks.search');
        Route::get('/stocks/portfolio/virtual', [StockController::class, 'portfolio'])->name('stocks.portfolio');
        Route::get('/stocks/{symbol}/quote', [StockController::class, 'quote'])->name('stocks.quote');
        Route::get('/stocks/{symbol}/overview', [StockController::class, 'overview'])->name('stocks.overview');
        Route::get('/stocks/{symbol}/intraday', [StockController::class, 'intraday'])->name('stocks.intraday');
        Route::get('/stocks/{symbol}/daily', [StockController::class, 'daily'])->name('stocks.daily');
        Route::get('/stocks/{symbol}', [StockController::class, 'show'])->name('stocks.show');
    });

    // Cryptocurrency endpoints (higher rate limit for heavy endpoints)
    Route::middleware('throttle:30,1')->group(function () {
        Route::get('/cryptos', [CryptoController::class, 'index'])->name('cryptos.index');
        Route::get('/cryptos/{symbol}', [CryptoController::class, 'show'])->name('cryptos.show');
    });

    // News endpoints
    Route::get('/news', [NewsController::class, 'index'])->name('news.index');
    Route::get('/news/{id}', [NewsController::class, 'show'])->name('news.show');

    // Protected endpoints (require authentication via Sanctum)
    Route::middleware('auth:sanctum')->group(function () {
        // API token management
        Route::post('/tokens', [ApiTokenController::class, 'store'])->name('tokens.store');
        Route::delete('/tokens', [ApiTokenController::class, 'destroy'])->name('tokens.destroy');
    });

    // Ads tracking (public, no auth required for view tracking)
    // تتبع الإعلانات (عام، لا يتطلب مصادقة لتتبع المشاهدات)
    Route::post('/ads/{ad}/view', function (\App\Models\Ad $ad) {
        $ad->incrementViews();
        return response()->json(['success' => true]);
    })->name('ads.view');

    Route::post('/ads/{ad}/click', function (\App\Models\Ad $ad) {
        $ad->incrementClicks();
        return response()->json(['success' => true]);
    })->name('ads.click');
});

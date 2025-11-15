<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AlertController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\NewsController;
use Illuminate\Support\Facades\Route;

// Public Routes
// المسارات العامة
Route::get('/about', [\App\Http\Controllers\AboutController::class, 'index'])->name('about');
Route::get('/contact', [\App\Http\Controllers\ContactController::class, 'index'])->name('contact');
Route::post('/contact', [\App\Http\Controllers\ContactController::class, 'store'])->name('contact.store');

// Locale switcher
Route::post('/locale', [LocaleController::class, 'switch'])->name('locale.switch');

// Authentication Routes (public)
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

// Protected Dashboard Routes
Route::middleware('auth')->group(function () {
    // Main dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Detailed section pages
    Route::prefix('dashboard')->name('dashboard.')->group(function () {
        Route::get('/currencies', [\App\Http\Controllers\CurrencyDetailController::class, 'index'])->name('currencies');
        Route::get('/stocks', [\App\Http\Controllers\StockDetailController::class, 'index'])->name('stocks');
        Route::get('/cryptos', [\App\Http\Controllers\CryptoDetailController::class, 'index'])->name('cryptos');
        Route::get('/metals', [\App\Http\Controllers\MetalPriceController::class, 'index'])->name('metals');
        Route::get('/news', [NewsController::class, 'index'])->name('news');
        Route::get('/news/{news}', [NewsController::class, 'show'])->name('news.show');
        Route::post('/news/{news}/favorite', [NewsController::class, 'toggleFavorite'])->name('news.favorite');
        Route::get('/analytics', [\App\Http\Controllers\AnalyticsController::class, 'index'])->name('analytics');
        Route::get('/analytics/export/{type}', [\App\Http\Controllers\AnalyticsController::class, 'export'])->name('analytics.export');
    });

    // User preferences
    Route::prefix('preferences')->name('preferences.')->group(function () {
        Route::get('/', [\App\Http\Controllers\UserPreferenceController::class, 'index'])->name('index');
        Route::post('/', [\App\Http\Controllers\UserPreferenceController::class, 'update'])->name('update');
    });

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::prefix('alerts')->name('alerts.')->group(function () {
        Route::get('/', [AlertController::class, 'index'])->name('index');
        Route::post('/', [AlertController::class, 'store'])->name('store');
        Route::delete('/{alert}', [AlertController::class, 'destroy'])->name('destroy');
    });

    // UniRate API Features for Users
    // ميزات UniRate API للمستخدمين
    Route::prefix('unirate')->name('unirate.')->group(function () {
        Route::get('/rates', [\App\Http\Controllers\UniRateController::class, 'rates'])->name('rates');
        Route::get('/converter', [\App\Http\Controllers\UniRateController::class, 'converter'])->name('converter');
        Route::post('/convert', [\App\Http\Controllers\UniRateController::class, 'convert'])->name('convert');
        Route::get('/historical', [\App\Http\Controllers\UniRateController::class, 'historical'])->name('historical');
        Route::get('/timeseries', [\App\Http\Controllers\UniRateController::class, 'timeSeries'])->name('timeseries');
        Route::get('/vat', [\App\Http\Controllers\UniRateController::class, 'vatRates'])->name('vat');
        Route::get('/currencies', [\App\Http\Controllers\UniRateController::class, 'getCurrencies'])->name('currencies');
    });

    // Admin routes - requires admin role
    // مسارات المدير - تتطلب صلاحيات المدير
    Route::prefix('admin')->name('admin.')->middleware(\App\Http\Middleware\EnsureUserIsAdmin::class)->group(function () {
        Route::get('/', [AdminController::class, 'index'])->name('index');
        Route::get('/news', [AdminController::class, 'news'])->name('news');
        Route::post('/news', [AdminController::class, 'newsStore'])->name('news.store');
        Route::put('/news/{news}', [AdminController::class, 'newsUpdate'])->name('news.update');
        Route::delete('/news/{news}', [AdminController::class, 'newsDestroy'])->name('news.destroy');
        Route::get('/alerts', [AdminController::class, 'alerts'])->name('alerts');

        // User Management CRUD
        // إدارة المستخدمين (CRUD)
        Route::get('/users', [AdminController::class, 'users'])->name('users');
        Route::get('/users/create', [AdminController::class, 'createUser'])->name('users.create');
        Route::post('/users', [AdminController::class, 'storeUser'])->name('users.store');
        Route::get('/users/{user}/edit', [AdminController::class, 'editUser'])->name('users.edit');
        Route::put('/users/{user}', [AdminController::class, 'updateUser'])->name('users.update');
        Route::delete('/users/{user}', [AdminController::class, 'destroyUser'])->name('users.destroy');

        // Ads Management CRUD
        // إدارة الإعلانات (CRUD)
        Route::get('/ads', [AdminController::class, 'ads'])->name('ads');
        Route::get('/ads/create', [AdminController::class, 'createAd'])->name('ads.create');
        Route::post('/ads', [AdminController::class, 'storeAd'])->name('ads.store');
        Route::get('/ads/{ad}/edit', [AdminController::class, 'editAd'])->name('ads.edit');
        Route::put('/ads/{ad}', [AdminController::class, 'updateAd'])->name('ads.update');
        Route::delete('/ads/{ad}', [AdminController::class, 'destroyAd'])->name('ads.destroy');

        // Exchange Rates Management
        // إدارة أسعار الصرف
        Route::get('/exchange-rates', [AdminController::class, 'exchangeRates'])->name('exchange-rates');

        // UniRate API Features
        // ميزات UniRate API
        Route::prefix('unirate')->name('unirate.')->group(function () {
            Route::get('/rates', [\App\Http\Controllers\Admin\UniRateController::class, 'rates'])->name('rates');
            Route::get('/converter', [\App\Http\Controllers\Admin\UniRateController::class, 'converter'])->name('converter');
            Route::post('/convert', [\App\Http\Controllers\Admin\UniRateController::class, 'convert'])->name('convert');
            Route::get('/historical', [\App\Http\Controllers\Admin\UniRateController::class, 'historical'])->name('historical');
            Route::get('/timeseries', [\App\Http\Controllers\Admin\UniRateController::class, 'timeSeries'])->name('timeseries');
            Route::get('/vat', [\App\Http\Controllers\Admin\UniRateController::class, 'vatRates'])->name('vat');
            Route::get('/currencies', [\App\Http\Controllers\Admin\UniRateController::class, 'getCurrencies'])->name('currencies');
        });
    });
});

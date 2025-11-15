<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use App\Jobs\RefreshCryptosJob;
use App\Jobs\RefreshCurrenciesJob;
use App\Jobs\RefreshStocksJob;
use App\Jobs\RefreshNewsJob;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote')->hourly();

// Scheduler for periodic price updates
Schedule::job(RefreshCryptosJob::class)->everyFiveMinutes();
Schedule::job(RefreshCurrenciesJob::class)->everyTenMinutes();
Schedule::job(RefreshStocksJob::class)->everyTenMinutes();
Schedule::job(RefreshNewsJob::class)->hourly();

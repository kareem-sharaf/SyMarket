@php
    $symbol = $symbol ?? null;
@endphp

<div id="stock-chart-wrapper" class="bg-white rounded-lg shadow border border-gray-100 p-5"
    data-symbol="{{ $symbol }}">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-4">
        <div>
            <h3 class="text-lg font-semibold text-gray-900">{{ __('messages.stocks.chart.title') }}</h3>
            <p class="text-xs text-gray-500">
                {{ __('messages.stocks.chart.subtitle') }}
            </p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <select id="stock-chart-mode"
                class="px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                <option value="intraday" selected>{{ __('messages.stocks.chart.mode_intraday') }}</option>
                <option value="daily">{{ __('messages.stocks.chart.mode_daily') }}</option>
            </select>
            <select id="stock-chart-interval"
                class="px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                <option value="1min">1m</option>
                <option value="5min" selected>5m</option>
                <option value="15min">15m</option>
                <option value="30min">30m</option>
                <option value="60min">60m</option>
            </select>
            <button id="stock-chart-refresh"
                class="inline-flex items-center gap-2 px-3 py-2 text-sm bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                </svg>
                {{ __('messages.stocks.chart.reload') }}
            </button>
        </div>
    </div>

    <div class="relative">
        <div id="stock-chart-loading"
            class="absolute inset-0 hidden bg-white bg-opacity-80 backdrop-blur-sm flex flex-col items-center justify-center gap-2 text-sm text-gray-600 z-10">
            <svg class="w-6 h-6 animate-spin text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
            </svg>
            <span>{{ __('messages.stocks.chart.loading') }}</span>
        </div>

        <canvas id="stock-price-chart" height="260" aria-label="Stock price chart" role="img"></canvas>
    </div>

    <p id="stock-chart-helper" class="mt-3 text-xs text-gray-400">
        {{ $symbol ? __('messages.stocks.chart.helper_tip') : __('messages.stocks.chart.helper_select') }}
    </p>
</div>

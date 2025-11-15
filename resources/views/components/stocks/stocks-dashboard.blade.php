@php
    $stats = $stats ?? ['total' => 0, 'positive' => 0, 'negative' => 0];
    $topMovers = $topMovers ?? ['gainers' => collect(), 'losers' => collect()];
    $selectedStock = $selectedStock ?? null;
    $portfolio = $portfolio ?? ['total_value' => 0, 'positions' => []];
@endphp

<div id="stocks-dashboard" class="space-y-8">
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
        <div>
            <h2 class="text-3xl font-bold text-gray-900">{{ __('messages.stocks.dashboard_title') }}</h2>
            <p class="text-sm text-gray-500 mt-2">
                {{ __('messages.stocks.dashboard_subtitle') }}
            </p>
            <p id="stocks-last-refresh" class="text-xs text-gray-400 mt-1">
                {{ __('messages.stocks.last_updated_label') }}: —
            </p>
        </div>
        <div class="w-full lg:w-auto flex flex-col sm:flex-row gap-3">
            <div class="relative flex-1">
                <span class="absolute inset-y-0 left-3 flex items-center text-gray-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-4.35-4.35M5 11a6 6 0 1112 0 6 6 0 01-12 0z" />
                    </svg>
                </span>
                <input id="stock-search" type="search" value="{{ $search }}"
                    placeholder="{{ __('messages.stocks.search_placeholder') }}"
                    class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent shadow-sm">
            </div>
            <div class="flex gap-3">
                <select id="stock-sort-by"
                    class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                    <option value="symbol" @selected($sortBy === 'symbol')>{{ __('messages.stocks.sort.symbol') }}</option>
                    <option value="name" @selected($sortBy === 'name')>{{ __('messages.stocks.sort.name') }}</option>
                    <option value="price" @selected($sortBy === 'price')>{{ __('messages.stocks.sort.price') }}</option>
                    <option value="change_percent" @selected($sortBy === 'change_percent')>{{ __('messages.stocks.sort.change_percent') }}</option>
                    <option value="volume" @selected($sortBy === 'volume')>{{ __('messages.stocks.sort.volume') }}</option>
                    <option value="market_cap" @selected($sortBy === 'market_cap')>{{ __('messages.stocks.sort.market_cap') }}</option>
                </select>
                <select id="stock-sort-dir"
                    class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                    <option value="asc" @selected($sortOrder === 'asc')>{{ __('messages.stocks.sort.ascending') }}</option>
                    <option value="desc" @selected($sortOrder === 'desc')>{{ __('messages.stocks.sort.descending') }}</option>
                </select>
            </div>
            <button id="stock-refresh-btn"
                class="flex items-center justify-center gap-2 px-5 py-2 bg-green-600 text-white rounded-lg shadow hover:bg-green-700 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                </svg>
                {{ __('messages.stocks.refresh') }}
            </button>
        </div>
    </div>

    <div id="stocks-error-banner" class="hidden bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg">
        <div class="flex items-start gap-2">
            <svg class="w-5 h-5 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
            </svg>
            <span id="stocks-error-message" class="text-sm font-medium"></span>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-white border-l-4 border-blue-500 rounded-lg shadow p-5">
            <p class="text-xs uppercase tracking-wide text-gray-500">{{ __('messages.stocks.tracked_symbols') }}</p>
            <p id="total-stocks-count" class="text-3xl font-bold text-gray-900 mt-2">{{ $stats['total'] }}</p>
            <p class="text-xs text-gray-400 mt-1">{{ __('messages.stocks.config_notice') }}</p>
        </div>
        <div class="bg-white border-l-4 border-green-500 rounded-lg shadow p-5">
            <p class="text-xs uppercase tracking-wide text-gray-500">{{ __('messages.stocks.advancers') }}</p>
            <p id="positive-stocks-count" class="text-3xl font-bold text-green-600 mt-2">{{ $stats['positive'] }}</p>
            <p class="text-xs text-gray-400 mt-1">{{ __('messages.stocks.advancers_hint') }}</p>
        </div>
        <div class="bg-white border-l-4 border-red-500 rounded-lg shadow p-5">
            <p class="text-xs uppercase tracking-wide text-gray-500">{{ __('messages.stocks.decliners') }}</p>
            <p id="negative-stocks-count" class="text-3xl font-bold text-red-600 mt-2">{{ $stats['negative'] }}</p>
            <p class="text-xs text-gray-400 mt-1">{{ __('messages.stocks.decliners_hint') }}</p>
        </div>
    </div>

    <div>
        <div class="flex items-center justify-between mb-3">
            <h3 class="text-xl font-semibold text-gray-900">{{ __('messages.stocks.top_movers') }}</h3>
            <span class="text-xs text-gray-400">{{ __('messages.stocks.top_movers_hint') }}</span>
        </div>
        <div id="stock-cards-container" class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
            @php
                $movers = $topMovers['gainers']->merge($topMovers['losers'] ?? collect())->take(6);
            @endphp
            @forelse ($movers as $mover)
                @include('components.stocks.stock-card', ['stock' => $mover])
            @empty
                <div
                    class="col-span-full bg-white rounded-lg border border-dashed border-gray-200 p-10 text-center text-gray-500">
                    {{ __('messages.stocks.no_live_data') }}
                </div>
            @endforelse
        </div>
    </div>

    <div class="grid lg:grid-cols-3 gap-6 items-start">
        <div class="lg:col-span-2 space-y-6">
            @include('components.stocks.stocks-table', [
                'stocks' => $stocks,
                'sortBy' => $sortBy,
                'sortOrder' => $sortOrder,
                'selectedStock' => $selectedStock,
            ])
        </div>
        <div class="space-y-6">
            @include('components.stocks.stock-detail', ['stock' => $selectedStock])
            @include('components.stocks.stock-chart', ['symbol' => $selectedStock?->symbol])
        </div>
    </div>

    <div>
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-xl font-semibold text-gray-900">{{ __('messages.stocks.virtual_portfolio') }}</h3>
            <span id="portfolio-total-value" class="text-sm text-gray-500">
                {{ __('messages.stocks.portfolio_total_value', [
                    'value' => $portfolio['total_value'] ? '$' . number_format($portfolio['total_value'], 2) : '—',
                ]) }}
            </span>
        </div>
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">
                                {{ __('messages.stocks.portfolio_columns.symbol') }}</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">
                                {{ __('messages.stocks.portfolio_columns.company') }}</th>
                            <th
                                class="px-4 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wide">
                                {{ __('messages.stocks.portfolio_columns.shares') }}</th>
                            <th
                                class="px-4 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wide">
                                {{ __('messages.stocks.portfolio_columns.price') }}</th>
                            <th
                                class="px-4 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wide">
                                {{ __('messages.stocks.portfolio_columns.value') }}</th>
                            <th
                                class="px-4 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wide">
                                {{ __('messages.stocks.portfolio_columns.weight') }}</th>
                            <th
                                class="px-4 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wide">
                                {{ __('messages.stocks.portfolio_columns.change_percent') }}</th>
                        </tr>
                    </thead>
                    <tbody id="stock-portfolio-body" class="divide-y divide-gray-200 bg-white">
                        @forelse ($portfolio['positions'] as $position)
                            <tr data-symbol="{{ $position['symbol'] }}">
                                <td class="px-4 py-3 text-sm font-semibold text-gray-900">{{ $position['symbol'] }}</td>
                                <td class="px-4 py-3 text-sm text-gray-500">{{ $position['name'] }}</td>
                                <td class="px-4 py-3 text-sm text-right text-gray-700">
                                    {{ number_format($position['shares'], 2) }}</td>
                                <td class="px-4 py-3 text-sm text-right text-gray-900">
                                    ${{ number_format($position['price'], 2) }}</td>
                                <td class="px-4 py-3 text-sm text-right font-semibold text-gray-900">
                                    ${{ number_format($position['value'], 2) }}</td>
                                <td class="px-4 py-3 text-sm text-right text-gray-500">
                                    {{ number_format($position['weight'], 2) }}%</td>
                                <td
                                    class="px-4 py-3 text-sm text-right {{ ($position['change_percent'] ?? 0) >= 0 ? 'text-green-600' : 'text-red-600' }}">
                                    {{ ($position['change_percent'] ?? 0) >= 0 ? '+' : '' }}{{ number_format($position['change_percent'] ?? 0, 2) }}%
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-8 text-center text-gray-500 text-sm">
                                    {{ __('messages.stocks.portfolio_empty') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@extends('layouts.app')

@section('content')
    <div id="dashboard-content" class="space-y-8">
        <div class="grid gap-6 lg:grid-cols-[1.2fr_0.8fr]">
            <section class="card card-hover p-6">
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <p class="badge bg-primary-500/10 text-primary-600 dark:bg-primary-500/20 dark:text-primary-200">
                            {{ __('messages.dashboard.title') }}
                        </p>
                        <h2 class="mt-3 text-2xl font-bold text-[var(--text-primary)]">
                            {{ __('messages.dashboard.subtitle') ?? 'Intelligent insights across every market layer' }}
                        </h2>
                        <div class="mt-4 flex flex-wrap items-center gap-4 text-xs sm:text-sm text-[var(--text-secondary)]">
                            <div
                                class="inline-flex items-center gap-2 rounded-full bg-success-500/10 px-3 py-1 text-success-600 dark:bg-success-500/15 dark:text-success-300">
                                <span class="inline-flex h-2.5 w-2.5 rounded-full bg-success-500 animate-pulse"></span>
                                {{ __('messages.dashboard.real_time_active') ?? 'Live updates enabled' }}
                            </div>
                            <span class="flex items-center gap-2">
                                <svg class="h-4 w-4 text-primary-500" fill="none" stroke="currentColor"
                                    stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 8v4l2 2m6-2a8 8 0 11-16 0 8 8 0 0116 0z" />
                                </svg>
                                <span id="last-update">{{ __('messages.general.loading') }}</span>
                            </span>
                            <span class="flex items-center gap-2">
                                <svg class="h-4 w-4 text-warning-500" fill="none" stroke="currentColor"
                                    stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M13 16h-1v-4h-1m1-4h.01M12 20a8 8 0 100-16 8 8 0 000 16z" />
                                </svg>
                                {{ __('messages.dashboard.macro_snapshot') ?? 'Macros refreshed every 120 seconds' }}
                            </span>
                        </div>
                    </div>
                    <div class="flex flex-col items-stretch gap-3 sm:flex-row">
                        <button onclick="window.openCustomizeModal()"
                            class="inline-flex items-center justify-center gap-2 rounded-xl border border-neutral-200 px-4 py-3 text-sm font-semibold text-[var(--text-primary)] shadow-sm transition hover:border-primary-300 hover:text-primary-600 dark:border-neutral-700 dark:bg-neutral-900/60 dark:hover:border-primary-400">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4" />
                            </svg>
                            {{ __('messages.dashboard.customize') }}
                        </button>
                        <button onclick="window.refreshDashboard()"
                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-primary-500 px-4 py-3 text-sm font-semibold text-white shadow-lg shadow-primary-500/25 transition hover:bg-primary-600 focus:outline-none focus:ring-2 focus:ring-primary-200 dark:focus:ring-primary-500/30">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                            </svg>
                            {{ __('messages.dashboard.refresh') }}
                        </button>
                    </div>
                </div>

                @if (isset($unirateApiAvailable) && !$unirateApiAvailable)
                    <div id="unirateAlert"
                        class="mt-4 flex items-start gap-3 rounded-2xl border border-warning-400/40 bg-warning-100/40 p-4 text-xs sm:text-sm text-warning-800 dark:border-warning-500/40 dark:bg-warning-500/10 dark:text-warning-200">
                        <span
                            class="mt-1 inline-flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-xl bg-warning-500/20 text-warning-600 dark:bg-warning-500/15 dark:text-warning-200">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M12 9v2m0 4h.01M5.455 19h13.09L12 4.5 5.455 19z" />
                            </svg>
                        </span>
                        <div class="flex-1">
                            <p class="font-semibold">
                                {{ __('messages.general.warning') }} — {{ __('messages.dashboard.warning_unirate') }}
                            </p>
                        </div>
                        <button
                            class="rounded-lg px-2 py-1 text-xs font-semibold text-warning-700 hover:bg-warning-200/40 dark:text-warning-200 dark:hover:bg-warning-500/20"
                            onclick="document.getElementById('unirateAlert').classList.add('hidden')">
                            {{ __('messages.general.dismiss') ?? 'Dismiss' }}
                        </button>
                    </div>
                @endif
            </section>

            <aside class="card card-hover flex flex-col justify-between gap-4 p-6">
                <div>
                    <h3 class="text-lg font-semibold text-[var(--text-primary)]">
                        {{ __('messages.dashboard.quick_links') ?? 'Quick navigation' }}
                    </h3>
                    <p class="mt-2 text-sm text-[var(--text-secondary)]">
                        {{ __('messages.dashboard.quick_links_hint') ?? 'Jump straight to detailed analytics and tools.' }}
                    </p>
                    <div class="mt-5 grid grid-cols-2 gap-3 text-xs font-semibold">
                        <a href="{{ route('dashboard.stocks') }}"
                            class="group flex flex-col items-start gap-2 rounded-2xl border border-primary-500/15 bg-primary-500/5 px-4 py-3 text-primary-600 transition hover:-translate-y-0.5 hover:border-primary-500/30 hover:bg-primary-500/10 dark:text-primary-300">
                            <span
                                class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-primary-500/15 text-primary-500">
                                💰
                            </span>
                            {{ __('messages.nav.stocks') }}
                        </a>
                        <a href="{{ route('dashboard.currencies') }}"
                            class="group flex flex-col items-start gap-2 rounded-2xl border border-success-500/15 bg-success-500/5 px-4 py-3 text-success-600 transition hover:-translate-y-0.5 hover:border-success-500/30 hover:bg-success-500/10 dark:text-success-300">
                            <span
                                class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-success-500/15 text-success-500">
                                🪙
                            </span>
                            {{ __('messages.nav.currencies') }}
                        </a>
                        <a href="{{ route('dashboard.cryptos') }}"
                            class="group flex flex-col items-start gap-2 rounded-2xl border border-warning-500/15 bg-warning-500/5 px-4 py-3 text-warning-600 transition hover:-translate-y-0.5 hover:border-warning-500/30 hover:bg-warning-500/10 dark:text-warning-300">
                            <span
                                class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-warning-500/15 text-warning-500">
                                🪙
                            </span>
                            {{ __('messages.nav.cryptos') }}
                        </a>
                        <a href="{{ route('dashboard.metals') }}"
                            class="group flex flex-col items-start gap-2 rounded-2xl border border-amber-500/15 bg-amber-500/5 px-4 py-3 text-amber-600 transition hover:-translate-y-0.5 hover:border-amber-500/30 hover:bg-amber-500/10 dark:text-amber-300">
                            <span
                                class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-amber-500/15 text-amber-500">
                                🥇
                            </span>
                            {{ __('messages.nav.metals') }}
                        </a>
                        <a href="{{ route('dashboard.news') }}"
                            class="group flex flex-col items-start gap-2 rounded-2xl border border-primary-500/15 bg-primary-500/5 px-4 py-3 text-primary-600 transition hover:-translate-y-0.5 hover:border-primary-500/30 hover:bg-primary-500/10 dark:text-primary-300">
                            <span
                                class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-primary-500/15 text-primary-500">
                                📰
                            </span>
                            {{ __('messages.nav.news') }}
                        </a>
                    </div>
                </div>
                <div class="rounded-2xl border border-[var(--card-border)] bg-[var(--layout-bg)]/70 p-4 text-sm">
                    <p class="font-semibold text-[var(--text-primary)]">
                        {{ __('messages.dashboard.settings_cta') ?? 'Personalize your experience' }}
                    </p>
                    <p class="mt-2 text-xs text-[var(--text-secondary)]">
                        {{ __('messages.dashboard.settings_hint') ?? 'Visit settings to adjust language, theme, and default landing tabs.' }}
                    </p>
                    @if (Route::has('settings'))
                        <a href="{{ route('settings') }}"
                            class="mt-3 inline-flex items-center gap-2 text-xs font-semibold text-primary-500 hover:text-primary-600">
                            {{ __('messages.dashboard.open_settings') ?? 'Go to settings' }}
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="1.8"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                            </svg>
                        </a>
                    @endif
                </div>
            </aside>
        </div>

        <!-- Summary cards -->
        <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <article class="card card-hover p-5">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-xs uppercase tracking-wide text-[var(--text-secondary)]">
                            {{ __('messages.dashboard.total_assets') }}</p>
                        <p class="mt-2 text-3xl font-bold text-[var(--text-primary)]">{{ $totalAssets }}</p>
                        <p class="mt-1 text-xs text-[var(--text-secondary)]">{{ __('messages.dashboard.tracked_items') }}
                        </p>
                    </div>
                    <span
                        class="inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-primary-500/10 text-primary-500">
                        📊
                    </span>
                </div>
                <div class="mt-4 flex items-center justify-between text-xs text-[var(--text-secondary)]">
                    <span>{{ __('messages.dashboard.avg_currency_change') ?? 'Avg FX Δ' }}</span>
                    <span
                        class="{{ $avgCurrencyChange >= 0 ? 'text-success-600 dark:text-success-300' : 'text-danger-500' }}">
                        {{ $avgCurrencyChange >= 0 ? '+' : '' }}{{ number_format($avgCurrencyChange, 2) }}%
                    </span>
                </div>
            </article>

            <article class="card card-hover p-5 border border-transparent">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-xs uppercase tracking-wide text-[var(--text-secondary)]">
                            {{ __('messages.dashboard.avg_stock_change') }}
                        </p>
                        <p
                            class="mt-2 text-3xl font-bold {{ $avgStockChange >= 0 ? 'text-success-600 dark:text-success-300' : 'text-danger-500' }}">
                            {{ $avgStockChange >= 0 ? '+' : '' }}{{ number_format($avgStockChange, 2) }}%
                        </p>
                        <p class="mt-1 text-xs text-[var(--text-secondary)]">{{ __('messages.dashboard.stocks_average') }}
                        </p>
                    </div>
                    <span
                        class="inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-success-500/10 text-success-500 shadow-inner shadow-success-500/20">
                        📈
                    </span>
                </div>
                <div class="mt-4 grid grid-cols-2 gap-3 text-xs text-[var(--text-secondary)]">
                    <div>
                        <p>{{ __('messages.dashboard.top_gainer') }}</p>
                        @if ($topGainers->isNotEmpty())
                            <p class="mt-1 font-semibold text-[var(--text-primary)]">{{ $topGainers->first()['symbol'] }}
                            </p>
                        @else
                            <p class="mt-1 text-[var(--text-secondary)]">{{ __('messages.dashboard.no_data') }}</p>
                        @endif
                    </div>
                    <div>
                        <p>{{ __('messages.dashboard.top_loser') ?? 'Top Loser' }}</p>
                        @if ($topLosers->isNotEmpty())
                            <p class="mt-1 font-semibold text-danger-500">{{ $topLosers->first()['symbol'] }}</p>
                        @else
                            <p class="mt-1 text-[var(--text-secondary)]">{{ __('messages.dashboard.no_data') }}</p>
                        @endif
                    </div>
                </div>
            </article>

            <article class="card card-hover p-5">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-xs uppercase tracking-wide text-[var(--text-secondary)]">
                            {{ __('messages.dashboard.avg_crypto_change') }}
                        </p>
                        <p
                            class="mt-2 text-3xl font-bold {{ $avgCryptoChange >= 0 ? 'text-success-600 dark:text-success-300' : 'text-danger-500' }}">
                            {{ $avgCryptoChange >= 0 ? '+' : '' }}{{ number_format($avgCryptoChange, 2) }}%
                        </p>
                        <p class="mt-1 text-xs text-[var(--text-secondary)]">{{ __('messages.dashboard.cryptos') }}</p>
                    </div>
                    <span
                        class="inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-warning-500/10 text-warning-500">
                        🔐
                    </span>
                </div>
                <div class="mt-4 text-xs text-[var(--text-secondary)]">
                    <p>{{ __('messages.dashboard.crypto_liquidity') ?? '24h Liquidity' }}</p>
                    <p class="mt-1 font-semibold text-[var(--text-primary)]">
                        {{ $cryptos->sum('total_volume') ? '$' . number_format($cryptos->sum('total_volume'), 0) : __('messages.general.not_available') }}
                    </p>
                </div>
            </article>

            <article class="card card-hover p-5">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-xs uppercase tracking-wide text-[var(--text-secondary)]">
                            {{ __('messages.dashboard.alerts_status') ?? 'Alerts Health' }}</p>
                        <p class="mt-2 text-3xl font-bold text-[var(--text-primary)]">
                            {{ $topGainers->count() + $topLosers->count() }}
                        </p>
                        <p class="mt-1 text-xs text-[var(--text-secondary)]">
                            {{ __('messages.dashboard.alerts_cta') ?? 'Signals tracking opportunities & risks' }}</p>
                    </div>
                    <span
                        class="inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-danger-500/10 text-danger-500">
                        🔔
                    </span>
                </div>
                <div class="mt-4 flex items-center justify-between text-xs text-[var(--text-secondary)]">
                    <a href="{{ route('alerts.index') }}"
                        class="inline-flex items-center gap-1 text-primary-500 hover:text-primary-600">
                        {{ __('messages.dashboard.manage_alerts') ?? 'Manage alerts' }}
                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="1.8"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>
                    <span
                        class="inline-flex items-center gap-2 rounded-full bg-neutral-200/60 px-3 py-1 text-[var(--text-secondary)] dark:bg-neutral-800">
                        {{ __('messages.dashboard.alerts_active') ?? 'Real-time' }}
                    </span>
                </div>
            </article>
        </section>

        <!-- Dashboard Tabs -->
        <section class="card p-4 sm:p-6">
            <div class="flex flex-wrap items-center gap-2">
                @php
                    $tabs = [
                        'overview' => [
                            'label' => __('messages.dashboard.tab_overview') ?? 'Overview',
                            'icon' => 'M3 13h5l2 3 4-6 3 4h4',
                        ],
                        'stocks' => [
                            'label' => __('messages.nav.stocks'),
                            'icon' => 'M4 19h16M4 5h4v14H4zm6 4h4v10h-4zm6-6h4v16h-4z',
                        ],
                        'cryptos' => [
                            'label' => __('messages.nav.cryptos'),
                            'icon' => 'M12 3a9 9 0 100 18 9 9 0 000-18zm0 0v18m0-9h9M3 12h9',
                        ],
                        'currencies' => [
                            'label' => __('messages.nav.currencies'),
                            'icon' => 'M4 6h16M4 10h16M4 14h16M4 18h16',
                        ],
                        'news' => ['label' => __('messages.nav.news'), 'icon' => 'M4 4h16v16H4zM8 8h8M8 12h8M8 16h4'],
                    ];
                @endphp
                @foreach ($tabs as $tab => $meta)
                    <button type="button" data-dashboard-tab="{{ $tab }}"
                        class="dashboard-tab inline-flex items-center gap-2 rounded-2xl border border-transparent px-4 py-2 text-sm font-semibold text-[var(--text-secondary)] transition hover:border-primary-300 hover:text-primary-600 focus:outline-none focus:ring-2 focus:ring-primary-200 dark:hover:text-primary-300"
                        {{ $loop->first ? 'data-active="true"' : '' }}>
                        <span
                            class="inline-flex h-8 w-8 items-center justify-center rounded-xl bg-primary-500/10 text-primary-500">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $meta['icon'] }}" />
                            </svg>
                        </span>
                        {{ $meta['label'] }}
                    </button>
                @endforeach
            </div>

            <div class="mt-6 space-y-10">
                <div data-dashboard-panel="overview" class="dashboard-panel grid gap-6 lg:grid-cols-2">
                    <div class="card p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-xs uppercase tracking-wide text-[var(--text-secondary)]">
                                    {{ __('messages.dashboard.market_breadth') ?? 'Market breadth' }}</p>
                                <h3 class="mt-2 text-lg font-semibold text-[var(--text-primary)]">
                                    {{ __('messages.dashboard.market_breadth_subtitle') ?? 'Advancers vs decliners' }}</h3>
                            </div>
                            <span
                                class="inline-flex items-center gap-2 rounded-full bg-success-500/10 px-3 py-1 text-xs font-semibold text-success-600 dark:bg-success-500/15 dark:text-success-300">
                                {{ $topGainers->count() }} ↑ / {{ $topLosers->count() }} ↓
                            </span>
                        </div>
                        <canvas id="breadth-chart" class="mt-6 h-52 w-full"></canvas>
                    </div>

                    <div class="card p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-xs uppercase tracking-wide text-[var(--text-secondary)]">
                                    {{ __('messages.dashboard.asset_allocation') ?? 'Asset allocation snapshot' }}</p>
                                <h3 class="mt-2 text-lg font-semibold text-[var(--text-primary)]">
                                    {{ __('messages.dashboard.asset_allocation_subtitle') ?? 'Distribution by asset class' }}
                                </h3>
                            </div>
                            <button
                                class="inline-flex items-center gap-2 rounded-full bg-primary-500/10 px-3 py-1 text-xs font-semibold text-primary-500 hover:bg-primary-500/15">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h10v10H7z" />
                                </svg>
                                {{ __('messages.dashboard.compare') ?? 'Compare' }}
                            </button>
                        </div>
                        <canvas id="allocation-chart" class="mt-6 h-52 w-full"></canvas>
                    </div>

                    @if (($cardPreferences['stocks'] ?? true) && $topGainers->isNotEmpty())
                        <div class="card p-6 lg:col-span-2">
                            <div class="flex flex-wrap items-center justify-between gap-3">
                                <h3 class="text-lg font-semibold text-[var(--text-primary)]">
                                    {{ __('messages.dashboard.top_movers') ?? 'Top movers' }}</h3>
                                <div class="flex items-center gap-2 text-xs text-[var(--text-secondary)]">
                                    <span
                                        class="inline-flex items-center gap-1 rounded-full bg-success-500/10 px-3 py-1 text-success-600 dark:bg-success-500/15 dark:text-success-300">
                                        ↑ {{ __('messages.dashboard.top_gainer') }}
                                    </span>
                                    <span
                                        class="inline-flex items-center gap-1 rounded-full bg-danger-500/10 px-3 py-1 text-danger-500 dark:bg-danger-500/15 dark:text-danger-200">
                                        ↓ {{ __('messages.dashboard.top_loser') ?? 'Top loser' }}
                                    </span>
                                </div>
                            </div>
                            <div class="mt-6 grid gap-3 sm:grid-cols-2 xl:grid-cols-3">
                                @foreach ($topGainers as $asset)
                                    <div class="rounded-2xl border border-success-500/15 bg-success-500/5 px-4 py-3">
                                        <p class="text-xs text-success-500">{{ strtoupper($asset['type']) }}</p>
                                        <p class="mt-1 text-lg font-semibold text-[var(--text-primary)]">
                                            {{ $asset['symbol'] }}</p>
                                        <p class="text-xs text-[var(--text-secondary)]">{{ $asset['name'] }}</p>
                                        <p class="mt-3 text-sm font-semibold text-success-600">
                                            +{{ number_format($asset['change'], 2) }}%
                                        </p>
                                    </div>
                                @endforeach
                                @foreach ($topLosers as $asset)
                                    <div class="rounded-2xl border border-danger-500/15 bg-danger-500/5 px-4 py-3">
                                        <p class="text-xs text-danger-500">{{ strtoupper($asset['type']) }}</p>
                                        <p class="mt-1 text-lg font-semibold text-[var(--text-primary)]">
                                            {{ $asset['symbol'] }}</p>
                                        <p class="text-xs text-[var(--text-secondary)]">{{ $asset['name'] }}</p>
                                        <p class="mt-3 text-sm font-semibold text-danger-500">
                                            {{ number_format($asset['change'], 2) }}%
                                        </p>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                @if ($cardPreferences['stocks'] ?? true)
                    <div data-dashboard-panel="stocks" class="dashboard-panel hidden space-y-6">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <div>
                                <h3 class="text-lg font-semibold text-[var(--text-primary)]">
                                    {{ __('messages.dashboard.stock_prices') }}</h3>
                                <p class="text-sm text-[var(--text-secondary)]">
                                    {{ __('messages.dashboard.stock_panel_hint') ?? 'Watchlist with live change indicators' }}
                                </p>
                            </div>
                            <button onclick="window.navigateToSection('stocks')"
                                class="inline-flex items-center gap-2 rounded-xl border border-primary-300 px-3 py-2 text-xs font-semibold text-primary-600 hover:bg-primary-500/10">
                                {{ __('messages.dashboard.open_full_view') ?? 'Open full view' }}
                                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="1.8"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                                </svg>
                            </button>
                        </div>

                        <div id="stocks-container" class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
                            @foreach ($stocks as $stock)
                                <div
                                    class="card card-hover border-l-4 {{ $stock->change_percent >= 0 ? 'border-success-500/80' : 'border-danger-500/80' }} p-5">
                                    <div class="flex items-start justify-between">
                                        <div>
                                            <p class="text-xs uppercase tracking-wide text-[var(--text-secondary)]">
                                                {{ $stock->name }}
                                            </p>
                                            <p class="mt-1 text-2xl font-bold text-[var(--text-primary)]">
                                                {{ $stock->symbol }}</p>
                                        </div>
                                        <span
                                            class="stocks-arrow inline-flex h-10 w-10 items-center justify-center rounded-xl {{ $stock->change_percent >= 0 ? 'bg-success-500/10 text-success-500' : 'bg-danger-500/10 text-danger-500' }}">
                                            @if ($stock->change_percent >= 0)
                                                <svg class="h-5 w-5" fill="none" stroke="currentColor"
                                                    stroke-width="1.8" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M5 15l7-7 7 7" />
                                                </svg>
                                            @else
                                                <svg class="h-5 w-5" fill="none" stroke="currentColor"
                                                    stroke-width="1.8" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M19 9l-7 7-7-7" />
                                                </svg>
                                            @endif
                                        </span>
                                    </div>
                                    <div class="mt-4 flex items-end justify-between">
                                        <p class="stocks-price text-2xl font-semibold text-[var(--text-primary)]">
                                            ${{ number_format($stock->price, 2) }}
                                        </p>
                                        <p
                                            class="stocks-change text-sm font-semibold {{ $stock->change_percent >= 0 ? 'text-success-600 dark:text-success-300' : 'text-danger-500' }}">
                                            {{ $stock->change_percent >= 0 ? '+' : '' }}{{ number_format($stock->change_percent, 2) }}%
                                        </p>
                                    </div>
                                    <div
                                        class="mt-3 flex items-center justify-between text-xs text-[var(--text-secondary)]">
                                        <span>{{ __('messages.dashboard.volume_24h') }}</span>
                                        <span>{{ $stock->volume ? number_format($stock->volume) : '—' }}</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if ($cardPreferences['cryptos'] ?? true)
                    <div data-dashboard-panel="cryptos" class="dashboard-panel hidden space-y-6">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <div>
                                <h3 class="text-lg font-semibold text-[var(--text-primary)]">
                                    {{ __('messages.dashboard.cryptocurrency_prices') }}</h3>
                                <p class="text-sm text-[var(--text-secondary)]">
                                    {{ __('messages.dashboard.crypto_panel_hint') ?? 'Monitor market cap leaders with live metrics' }}
                                </p>
                            </div>
                            <button onclick="window.navigateToSection('cryptos')"
                                class="inline-flex items-center gap-2 rounded-xl border border-warning-400/60 px-3 py-2 text-xs font-semibold text-warning-600 hover:bg-warning-500/10">
                                {{ __('messages.dashboard.open_full_view') ?? 'Open full view' }}
                                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="1.8"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                                </svg>
                            </button>
                        </div>

                        <div id="cryptos-container" class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
                            @foreach ($cryptos->take(9) as $crypto)
                                <div
                                    class="card card-hover border-l-4 {{ $crypto->change_percent >= 0 ? 'border-success-500/80' : 'border-danger-500/80' }} p-5">
                                    <div class="flex items-start justify-between">
                                        <div class="flex items-start gap-3">
                                            <div
                                                class="flex h-12 w-12 items-center justify-center rounded-2xl border border-neutral-200 bg-neutral-100 dark:border-neutral-700 dark:bg-neutral-800">
                                                @if ($crypto->image_url)
                                                    <img src="{{ $crypto->image_url }}" alt="{{ $crypto->name }}"
                                                        class="h-12 w-12 rounded-xl object-cover">
                                                @else
                                                    <span
                                                        class="text-sm font-semibold text-[var(--text-secondary)]">{{ $crypto->symbol }}</span>
                                                @endif
                                            </div>
                                            <div>
                                                <p class="text-xs uppercase tracking-wide text-[var(--text-secondary)]">
                                                    {{ $crypto->market_cap_rank ? '#' . $crypto->market_cap_rank : '—' }}
                                                </p>
                                                <p class="text-lg font-semibold text-[var(--text-primary)]">
                                                    {{ $crypto->name }}</p>
                                                <p class="text-xs text-[var(--text-secondary)]">{{ $crypto->symbol }}</p>
                                            </div>
                                        </div>
                                        <span
                                            class="cryptos-arrow inline-flex h-10 w-10 items-center justify-center rounded-xl {{ $crypto->change_percent >= 0 ? 'bg-success-500/10 text-success-500' : 'bg-danger-500/10 text-danger-500' }}">
                                            @if ($crypto->change_percent >= 0)
                                                <svg class="h-5 w-5" fill="none" stroke="currentColor"
                                                    stroke-width="1.8" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M5 15l7-7 7 7" />
                                                </svg>
                                            @else
                                                <svg class="h-5 w-5" fill="none" stroke="currentColor"
                                                    stroke-width="1.8" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M19 9l-7 7-7-7" />
                                                </svg>
                                            @endif
                                        </span>
                                    </div>
                                    <div class="mt-4 flex items-end justify-between">
                                        <p class="cryptos-price text-2xl font-semibold text-[var(--text-primary)]">
                                            ${{ number_format($crypto->price ?? 0, 2) }}
                                        </p>
                                        <p
                                            class="cryptos-change text-sm font-semibold {{ $crypto->change_percent >= 0 ? 'text-success-600 dark:text-success-300' : 'text-danger-500' }}">
                                            {{ $crypto->change_percent >= 0 ? '+' : '' }}{{ number_format($crypto->change_percent ?? 0, 2) }}%
                                        </p>
                                    </div>
                                    <div class="mt-3 grid grid-cols-2 gap-4 text-xs text-[var(--text-secondary)]">
                                        <div>
                                            <p>{{ __('messages.dashboard.market_cap') }}</p>
                                            <p class="mt-1 font-semibold text-[var(--text-primary)]">
                                                {{ $crypto->market_cap ? '$' . number_format($crypto->market_cap, 0) : __('messages.general.not_available') }}
                                            </p>
                                        </div>
                                        <div>
                                            <p>{{ __('messages.dashboard.volume_24h') }}</p>
                                            <p class="mt-1 font-semibold text-[var(--text-primary)]">
                                                {{ $crypto->total_volume ? '$' . number_format($crypto->total_volume, 0) : __('messages.general.not_available') }}
                                            </p>
                                        </div>
                                        <div>
                                            <p>{{ __('messages.dashboard.change_1h') }}</p>
                                            <p
                                                class="mt-1 font-semibold {{ ($crypto->price_change_percentage_1h ?? 0) >= 0 ? 'text-success-600 dark:text-success-300' : 'text-danger-500' }}">
                                                {{ ($crypto->price_change_percentage_1h ?? 0) >= 0 ? '+' : '' }}{{ number_format($crypto->price_change_percentage_1h ?? 0, 2) }}%
                                            </p>
                                        </div>
                                        <div>
                                            <p>{{ __('messages.dashboard.change_7d') }}</p>
                                            <p
                                                class="mt-1 font-semibold {{ ($crypto->price_change_percentage_7d ?? 0) >= 0 ? 'text-success-600 dark:text-success-300' : 'text-danger-500' }}">
                                                {{ ($crypto->price_change_percentage_7d ?? 0) >= 0 ? '+' : '' }}{{ number_format($crypto->price_change_percentage_7d ?? 0, 2) }}%
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if ($cardPreferences['currencies'] ?? true)
                    <div data-dashboard-panel="currencies" class="dashboard-panel hidden space-y-6">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <div>
                                <h3 class="text-lg font-semibold text-[var(--text-primary)]">
                                    {{ __('messages.dashboard.currency_exchange_rates') }}</h3>
                                <p class="text-sm text-[var(--text-secondary)]">
                                    {{ __('messages.dashboard.currency_panel_hint') ?? 'Track the strongest FX moves in real time' }}
                                </p>
                            </div>
                            <button onclick="window.navigateToSection('currencies')"
                                class="inline-flex items-center gap-2 rounded-xl border border-primary-400/60 px-3 py-2 text-xs font-semibold text-primary-600 hover:bg-primary-500/10">
                                {{ __('messages.dashboard.open_full_view') ?? 'Open full view' }}
                                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="1.8"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                                </svg>
                            </button>
                        </div>

                        <div id="currencies-container" class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
                            @foreach ($currencySnapshot as $currency)
                                <div
                                    class="card card-hover border-l-4 {{ ($currency['change_percent'] ?? 0) >= 0 ? 'border-success-500/80' : 'border-danger-500/80' }} p-5">
                                    <div class="flex items-center justify-between">
                                        <div>
                                            <p class="text-xs uppercase tracking-wide text-[var(--text-secondary)]">
                                                {{ $currency['name'] }}</p>
                                            <p class="mt-1 text-2xl font-bold text-[var(--text-primary)]">
                                                {{ $currency['symbol'] }}</p>
                                        </div>
                                        <span
                                            class="inline-flex h-10 w-10 items-center justify-center rounded-xl {{ ($currency['change_percent'] ?? 0) >= 0 ? 'bg-success-500/10 text-success-500' : 'bg-danger-500/10 text-danger-500' }}">
                                            💱
                                        </span>
                                    </div>
                                    <div class="mt-4 flex items-end justify-between">
                                        <p class="currencies-price text-xl font-semibold text-[var(--text-primary)]">
                                            {{ number_format($currency['rate'] ?? 0, 4) }}
                                        </p>
                                        <p
                                            class="currencies-change text-sm font-semibold {{ ($currency['change_percent'] ?? 0) >= 0 ? 'text-success-600 dark:text-success-300' : 'text-danger-500' }}">
                                            {{ ($currency['change_percent'] ?? 0) >= 0 ? '+' : '' }}{{ number_format($currency['change_percent'] ?? 0, 2) }}%
                                        </p>
                                    </div>
                                    <p class="mt-3 text-xs text-[var(--text-secondary)]">
                                        {{ __('messages.dashboard.updated_at') ?? 'Updated' }}:
                                        {{ $currency['updated_at']?->copy()->locale(app()->getLocale())->diffForHumans() ?? __('messages.general.just_now') }}
                                    </p>
                                </div>
                            @endforeach
                        </div>

                        @php
                            $currencyTableColumns = [
                                ['key' => 'symbol', 'label' => __('messages.dashboard.currency_table.symbol')],
                                ['key' => 'name', 'label' => __('messages.dashboard.currency_table.name')],
                                [
                                    'key' => 'rate',
                                    'label' => __('messages.dashboard.currency_table.rate'),
                                    'class' => 'text-right font-semibold',
                                ],
                                [
                                    'key' => 'change',
                                    'label' => __('messages.dashboard.currency_table.change'),
                                    'class' => 'text-right',
                                ],
                                [
                                    'key' => 'updated',
                                    'label' => __('messages.dashboard.currency_table.updated'),
                                    'class' => 'text-right',
                                ],
                            ];

                            $currencyTableRows = collect($currencySnapshot ?? collect())->map(function ($currency) {
                                $change = $currency['change_percent'] ?? 0;
                                $changeHtml = new \Illuminate\Support\HtmlString(
                                    sprintf(
                                        '<span class="font-semibold %s">%s%s%%</span>',
                                        $change >= 0 ? 'text-success-600 dark:text-success-300' : 'text-danger-500',
                                        $change >= 0 ? '+' : '',
                                        number_format($change ?? 0, 2),
                                    ),
                                );

                                $updatedAt = $currency['updated_at'] ?? null;
                                $updatedDisplay = $updatedAt
                                    ? $updatedAt
                                        ->copy()
                                        ->locale(app()->getLocale())
                                        ->translatedFormat('Y-m-d H:i')
                                    : __('messages.general.just_now');

                                return [
                                    'symbol' => $currency['symbol'] ?? '—',
                                    'name' => $currency['name'] ?? '—',
                                    'rate' => number_format($currency['rate'] ?? 0, 4),
                                    'change' => $changeHtml,
                                    'updated' => $updatedDisplay,
                                    'search' => strtolower(
                                        ($currency['symbol'] ?? '') . ' ' . ($currency['name'] ?? ''),
                                    ),
                                    'attributes' => [
                                        'data-code' => $currency['symbol'] ?? '',
                                    ],
                                ];
                            });
                        @endphp

                        <x-table id="dashboard-currencies-snapshot" :columns="$currencyTableColumns" :rows="$currencyTableRows" searchable="true"
                            :searchPlaceholder="__('messages.pages.currencies.search_placeholder')" />
                    </div>
                @endif

                @if ($cardPreferences['news'] ?? true)
                    <div data-dashboard-panel="news" class="dashboard-panel hidden space-y-6">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <div>
                                <h3 class="text-lg font-semibold text-[var(--text-primary)]">
                                    {{ __('messages.dashboard.latest_news') }}</h3>
                                <p class="text-sm text-[var(--text-secondary)]">
                                    {{ __('messages.dashboard.news_panel_hint') ?? 'Curated financial headlines with quick actions' }}
                                </p>
                            </div>
                            <button onclick="window.navigateToSection('news')"
                                class="inline-flex items-center gap-2 rounded-xl border border-primary-400/60 px-3 py-2 text-xs font-semibold text-primary-600 hover:bg-primary-500/10">
                                {{ __('messages.dashboard.open_full_view') ?? 'Open full view' }}
                                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="1.8"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                                </svg>
                            </button>
                        </div>

                        <div id="news-container" class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
                            @forelse ($news as $item)
                                <article class="card card-hover flex flex-col overflow-hidden">
                                    @if ($item->image_url)
                                        <div class="h-36 w-full overflow-hidden">
                                            <img src="{{ $item->image_url }}" alt="{{ $item->title }}"
                                                class="h-full w-full object-cover transition duration-500 hover:scale-105" />
                                        </div>
                                    @endif
                                    <div class="flex flex-1 flex-col p-5">
                                        <div class="flex items-center gap-2 text-xs text-[var(--text-secondary)]">
                                            <span
                                                class="badge bg-primary-500/10 text-primary-500">{{ $item->source ?? __('messages.general.unknown') }}</span>
                                            <span>{{ $item->published_at?->diffForHumans() ?? __('messages.general.just_now') }}</span>
                                        </div>
                                        <h4 class="mt-3 text-lg font-semibold text-[var(--text-primary)] line-clamp-2">
                                            {{ $item->title }}</h4>
                                        @if ($item->content)
                                            <p class="mt-2 text-sm text-[var(--text-secondary)] line-clamp-3">
                                                {{ \Illuminate\Support\Str::limit(strip_tags($item->content), 160) }}
                                            </p>
                                        @endif
                                        <div class="mt-auto flex items-center justify-between pt-4">
                                            <a href="{{ route('dashboard.news.show', $item) }}"
                                                class="text-sm font-semibold text-primary-500 hover:text-primary-600">
                                                {{ __('messages.general.read_more') ?? 'Read more' }}
                                            </a>
                                            <button type="button"
                                                class="inline-flex items-center gap-2 rounded-xl border border-primary-200 px-3 py-1 text-xs font-semibold text-primary-500 hover:bg-primary-500/10">
                                                ⭐
                                                {{ __('messages.dashboard.save_favorite') ?? 'Favorite' }}
                                            </button>
                                        </div>
                                    </div>
                                </article>
                            @empty
                                <div
                                    class="rounded-2xl border border-dashed border-[var(--card-border)] p-10 text-center text-sm text-[var(--text-secondary)]">
                                    {{ __('messages.dashboard.no_news') ?? 'No news stories yet. Check back soon.' }}
                                </div>
                            @endforelse
                        </div>
                    </div>
                @endif
            </div>
        </section>
    </div>

    </div>

    <div id="dashboard-skeleton" data-skeleton class="hidden space-y-6">
        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            @for ($i = 0; $i < 4; $i++)
                <div class="card animate-pulse bg-neutral-200/60 p-5 dark:bg-neutral-800/70">
                    <div class="h-4 w-24 rounded bg-white/40 dark:bg-neutral-700/60"></div>
                    <div class="mt-4 h-6 w-32 rounded bg-white/60 dark:bg-neutral-700"></div>
                    <div class="mt-4 h-3 w-48 rounded bg-white/40 dark:bg-neutral-700/60"></div>
                </div>
            @endfor
        </div>
        <div class="card animate-pulse h-64 bg-neutral-200/60 dark:bg-neutral-800/70"></div>
        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
            @for ($i = 0; $i < 3; $i++)
                <div class="card animate-pulse h-56 bg-neutral-200/60 dark:bg-neutral-800/70"></div>
            @endfor
        </div>
    </div>

    <!-- Customize Dashboard Modal -->
    <div id="customizeModal"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-neutral-900/70 p-4 backdrop-blur">
        <div class="w-full max-w-xl rounded-3xl border border-[var(--card-border)] bg-[var(--card-bg)] p-6 shadow-2xl">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="badge bg-primary-500/10 text-primary-600 dark:bg-primary-500/15 dark:text-primary-200">
                        {{ __('messages.dashboard.customize_dashboard') }}</p>
                    <h3 class="mt-2 text-xl font-semibold text-[var(--text-primary)]">
                        {{ __('messages.dashboard.customize_title') ?? 'Select the sections you want to keep visible' }}
                    </h3>
                    <p class="mt-1 text-sm text-[var(--text-secondary)]">
                        {{ __('messages.dashboard.customize_subtitle') ?? 'Toggle modules to streamline your daily workflow.' }}
                    </p>
                </div>
                <button onclick="window.closeCustomizeModal()"
                    class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-neutral-200 text-neutral-400 hover:text-primary-500 dark:border-neutral-700">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <form id="customizeForm" class="mt-6 space-y-4" onsubmit="return window.savePreferences(event)">
                <div class="grid gap-4 sm:grid-cols-2">
                    @php
                        $modules = [
                            'currencies' => [
                                'label' => __('messages.dashboard.card_toggle.currencies'),
                                'icon' => '💱',
                            ],
                            'stocks' => ['label' => __('messages.dashboard.card_toggle.stocks'), 'icon' => '📈'],
                            'cryptos' => ['label' => __('messages.dashboard.card_toggle.cryptos'), 'icon' => '🪙'],
                            'news' => ['label' => __('messages.dashboard.card_toggle.news'), 'icon' => '📰'],
                        ];
                    @endphp
                    @foreach ($modules as $key => $meta)
                        <label
                            class="module-toggle card flex cursor-pointer items-center justify-between gap-3 rounded-2xl border px-4 py-3 transition {{ $cardPreferences[$key] ?? true ? 'ring-2 ring-primary-200 dark:ring-primary-500/30' : '' }}">
                            <div class="flex items-center gap-3">
                                <span
                                    class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-primary-500/10 text-lg">
                                    {{ $meta['icon'] }}
                                </span>
                                <div>
                                    <p class="text-sm font-semibold text-[var(--text-primary)]">{{ $meta['label'] }}</p>
                                    <p class="text-xs text-[var(--text-secondary)]">
                                        {{ __('messages.dashboard.module_hint_' . $key) ?? 'Show in dashboard view' }}
                                    </p>
                                </div>
                            </div>
                            <input type="checkbox" name="dashboard_cards[]" value="{{ $key }}"
                                {{ $cardPreferences[$key] ?? true ? 'checked' : '' }}
                                class="peer h-5 w-5 rounded border-neutral-300 text-primary-500 focus:ring-primary-400 dark:border-neutral-600">
                        </label>
                    @endforeach
                </div>

                <div class="flex flex-col-reverse items-stretch gap-3 sm:flex-row sm:justify-end">
                    <button type="button" onclick="window.closeCustomizeModal()"
                        class="rounded-xl border border-neutral-200 px-4 py-3 text-sm font-semibold text-[var(--text-secondary)] hover:border-primary-300 dark:border-neutral-700">
                        {{ __('messages.dashboard.cancel') }}
                    </button>
                    <button type="submit"
                        class="rounded-xl bg-primary-500 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-primary-500/25 hover:bg-primary-600">
                        {{ __('messages.dashboard.save') }}
                    </button>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
        <script>
            window.SyMarketMetrics = {
                topGainersCount: {{ $topGainers->count() }},
                topLosersCount: {{ $topLosers->count() }},
                allocation: {
                    stocks: {{ $stocks->count() }},
                    cryptos: {{ $cryptos->count() }},
                    currencies: {{ $currencies->count() }},
                },
            };
        </script>
        @vite('resources/js/dashboard.js')
        <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js" defer></script>
        <style>
            .price-changed {
                animation: pricePulse 1s ease-in-out;
            }

            @keyframes pricePulse {

                0%,
                100% {
                    transform: scale(1);
                }

                50% {
                    transform: scale(1.05);
                }
            }
        </style>
    @endpush
@endsection

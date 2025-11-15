@extends('layouts.app')

@section('content')
    <div class="space-y-8">
        <div class="flex flex-col gap-6 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="badge bg-primary-500/10 text-primary-600 dark:bg-primary-500/15 dark:text-primary-200">
                    {{ __('messages.stocks.page_title') }}
                </p>
                <h2 class="mt-3 text-3xl font-bold text-[var(--text-primary)]">
                    {{ __('messages.stocks.page_heading') ?? 'Equities intelligence workspace' }}
                </h2>
                <p class="mt-1 text-sm text-[var(--text-secondary)]">
                    {{ __('messages.stocks.page_subtitle') }}
                </p>
            </div>
            <a href="{{ route('dashboard') }}"
                class="inline-flex items-center gap-2 rounded-xl border border-primary-200 bg-primary-500/10 px-4 py-2 text-sm font-semibold text-primary-600 transition hover:bg-primary-500/20 dark:border-primary-500/20 dark:text-primary-300">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                {{ __('messages.pages.shared.back_to_dashboard') }}
            </a>
        </div>

        @include('components.stocks.stocks-dashboard', [
            'stocks' => $stocks,
            'stats' => $stats,
            'topMovers' => $topMovers,
            'portfolio' => $portfolio,
            'search' => $search,
            'sortBy' => $sortBy,
            'sortOrder' => $sortOrder,
            'selectedStock' => $selectedStock,
            'initialSymbol' => $initialSymbol,
        ])
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    @vite('resources/js/stocks.js')
    @php
        $stocksConfig = [
            'initialSymbol' => $initialSymbol,
            'api' => [
                'index' => route('api.v1.stocks.index'),
                'search' => route('api.v1.stocks.search'),
                'quote' => route('api.v1.stocks.quote', ['symbol' => '__SYMBOL__']),
                'overview' => route('api.v1.stocks.overview', ['symbol' => '__SYMBOL__']),
                'intraday' => route('api.v1.stocks.intraday', ['symbol' => '__SYMBOL__']),
                'daily' => route('api.v1.stocks.daily', ['symbol' => '__SYMBOL__']),
                'portfolio' => route('api.v1.stocks.portfolio'),
                'show' => route('api.v1.stocks.show', ['symbol' => '__SYMBOL__']),
            ],
            'refreshIntervalMinutes' => (int) (config('stocks.cache_ttl.quote', 600) / 60),
        ];
    @endphp
    <script>
        window.SyMarket = window.SyMarket || {};
        window.SyMarket.stocks = @json($stocksConfig);
    </script>
@endpush

@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-3xl font-bold text-gray-900">{{ __('messages.analytics_page.title') }}</h2>
            <p class="text-sm text-gray-500 mt-1">{{ __('messages.analytics_page.subtitle') }}</p>
        </div>
        <a href="{{ route('dashboard') }}" class="text-blue-600 hover:text-blue-800 flex items-center space-x-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            <span>{{ __('messages.pages.shared.back_to_dashboard') }}</span>
        </a>
    </div>

    <!-- Currency Trends Chart -->
    <div class="bg-white rounded-lg shadow-lg p-6 mb-6">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-xl font-semibold text-gray-900">{{ __('messages.analytics_page.currency_trends.title') }}</h3>
            <div class="flex gap-2">
                <a href="{{ route('dashboard.analytics.export', 'currencies') }}" 
                   class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 text-sm">
                    {{ __('messages.analytics_page.export_csv') }}
                </a>
            </div>
        </div>
        <canvas id="currencyChart" height="80"></canvas>
    </div>

    <!-- Top Stock Performers -->
    <div class="bg-white rounded-lg shadow-lg p-6 mb-6">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-xl font-semibold text-gray-900">{{ __('messages.analytics_page.top_stocks.title') }}</h3>
            <a href="{{ route('dashboard.analytics.export', 'stocks') }}" 
               class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 text-sm">
                {{ __('messages.analytics_page.export_csv') }}
            </a>
        </div>
        <canvas id="stocksChart" height="80"></canvas>
    </div>

    <!-- Crypto Volatility Index -->
    <div class="bg-white rounded-lg shadow-lg p-6 mb-6">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-xl font-semibold text-gray-900">{{ __('messages.analytics_page.crypto_volatility.title') }}</h3>
            <a href="{{ route('dashboard.analytics.export', 'cryptos') }}" 
               class="bg-yellow-600 text-white px-4 py-2 rounded-lg hover:bg-yellow-700 text-sm">
                {{ __('messages.analytics_page.export_csv') }}
            </a>
        </div>
        <canvas id="cryptoVolatilityChart" height="80"></canvas>
    </div>

</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
    // Currency Trends Chart
    const currencyData = @json($currencyTrends);
    const ctx1 = document.getElementById('currencyChart').getContext('2d');
    new Chart(ctx1, {
        type: 'line',
        data: {
            labels: currencyData.map(c => c.symbol),
            datasets: [{
                label: 'Change %',
                data: currencyData.map(c => c.change_percent),
                borderColor: 'rgb(59, 130, 246)',
                backgroundColor: 'rgba(59, 130, 246, 0.1)',
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: { display: true }
            }
        }
    });

    // Top Stocks Chart
    const stocksData = @json($topStocks);
    const ctx2 = document.getElementById('stocksChart').getContext('2d');
    new Chart(ctx2, {
        type: 'bar',
        data: {
            labels: stocksData.map(s => s.symbol),
            datasets: [{
                label: 'Change %',
                data: stocksData.map(s => s.change_percent),
                backgroundColor: stocksData.map(s => s.change_percent >= 0 ? 'rgba(34, 197, 94, 0.8)' : 'rgba(239, 68, 68, 0.8)')
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: { display: false }
            }
        }
    });

    // Crypto Volatility Chart
    const cryptoData = @json($cryptoVolatility);
    const ctx3 = document.getElementById('cryptoVolatilityChart').getContext('2d');
    new Chart(ctx3, {
        type: 'doughnut',
        data: {
            labels: cryptoData.map(c => c.symbol),
            datasets: [{
                data: cryptoData.map(c => c.volatility_index),
                backgroundColor: [
                    'rgba(239, 68, 68, 0.8)',
                    'rgba(234, 179, 8, 0.8)',
                    'rgba(34, 197, 94, 0.8)',
                ]
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true
        }
    });
</script>
@endpush
@endsection


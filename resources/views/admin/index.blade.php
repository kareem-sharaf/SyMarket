@extends('layouts.app')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-6">
            <h2 class="text-3xl font-bold text-gray-900">{{ __('messages.admin_page.heading') }}</h2>
            <p class="text-sm text-gray-500 mt-1">{{ __('messages.admin_page.subheading') }}</p>
        </div>

        @if (session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                {{ session('error') }}
            </div>
        @endif

        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <!-- Total Users -->
            <div class="bg-white rounded-lg shadow-lg p-6 border-l-4 border-blue-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 uppercase tracking-wide">{{ __('messages.admin_page.stats.total_users') }}</p>
                        <p class="text-3xl font-bold text-gray-900 mt-2">{{ $stats['users_count'] }}</p>
                        <p class="text-xs text-gray-400 mt-1">
                            {{ __('messages.admin_page.stats.users_breakdown', ['admins' => $stats['admin_count'], 'users' => $stats['user_count']]) }}
                        </p>
                    </div>
                    <div class="bg-blue-100 rounded-full p-3">
                        <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z">
                            </path>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Total Alerts -->
            <div class="bg-white rounded-lg shadow-lg p-6 border-l-4 border-yellow-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 uppercase tracking-wide">{{ __('messages.admin_page.stats.total_alerts') }}</p>
                        <p class="text-3xl font-bold text-gray-900 mt-2">{{ $stats['alerts_count'] }}</p>
                        <p class="text-xs text-gray-400 mt-1">{{ __('messages.admin_page.stats.total_alerts_hint') }}</p>
                    </div>
                    <div class="bg-yellow-100 rounded-full p-3">
                        <svg class="w-8 h-8 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9">
                            </path>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Total News -->
            <div class="bg-white rounded-lg shadow-lg p-6 border-l-4 border-green-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 uppercase tracking-wide">{{ __('messages.admin_page.stats.total_news') }}</p>
                        <p class="text-3xl font-bold text-gray-900 mt-2">{{ $stats['news_count'] }}</p>
                        <p class="text-xs text-gray-400 mt-1">{{ __('messages.admin_page.stats.total_news_hint') }}</p>
                    </div>
                    <div class="bg-green-100 rounded-full p-3">
                        <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z">
                            </path>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Average Price Changes -->
            <div class="bg-white rounded-lg shadow-lg p-6 border-l-4 border-purple-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 uppercase tracking-wide">{{ __('messages.admin_page.stats.avg_stock_change') }}</p>
                        <p class="text-3xl font-bold {{ $avgStockChange >= 0 ? 'text-green-600' : 'text-red-600' }} mt-2">
                            {{ $avgStockChange >= 0 ? '+' : '' }}{{ $avgStockChange }}%
                        </p>
                        <p class="text-xs text-gray-400 mt-1">{{ __('messages.admin_page.stats.avg_stock_hint') }}</p>
                    </div>
                    <div class="bg-purple-100 rounded-full p-3">
                        <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts Row -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
            <!-- Users by Role Chart -->
            <div class="bg-white rounded-lg shadow-lg p-6">
                <h3 class="text-xl font-semibold text-gray-900 mb-4">{{ __('messages.admin_page.charts.users_by_role') }}</h3>
                <canvas id="usersChart" height="200"></canvas>
            </div>

            <!-- Asset Counts Chart -->
            <div class="bg-white rounded-lg shadow-lg p-6">
                <h3 class="text-xl font-semibold text-gray-900 mb-4">{{ __('messages.admin_page.charts.asset_counts') }}</h3>
                <canvas id="assetsChart" height="200"></canvas>
            </div>
        </div>

        <!-- UniRate API Features -->
        <div class="bg-white rounded-lg shadow-lg p-6 mb-8">
            <h3 class="text-xl font-semibold text-gray-900 mb-4">{{ __('messages.admin_page.unirate.title') }}</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
                <a href="{{ route('admin.unirate.rates') }}"
                    class="bg-blue-50 hover:bg-blue-100 border border-blue-200 rounded-lg p-4 transition-colors">
                    <div class="flex items-center space-x-3">
                        <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                            </path>
                        </svg>
                        <div>
                            <div class="font-semibold text-gray-900">{{ __('messages.admin_page.unirate.cards.rates.title') }}</div>
                            <div class="text-xs text-gray-500">{{ __('messages.admin_page.unirate.cards.rates.subtitle') }}</div>
                        </div>
                    </div>
                </a>
                <a href="{{ route('admin.unirate.converter') }}"
                    class="bg-green-50 hover:bg-green-100 border border-green-200 rounded-lg p-4 transition-colors">
                    <div class="flex items-center space-x-3">
                        <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path>
                        </svg>
                        <div>
                            <div class="font-semibold text-gray-900">{{ __('messages.admin_page.unirate.cards.converter.title') }}</div>
                            <div class="text-xs text-gray-500">{{ __('messages.admin_page.unirate.cards.converter.subtitle') }}</div>
                        </div>
                    </div>
                </a>
                <a href="{{ route('admin.unirate.historical') }}"
                    class="bg-purple-50 hover:bg-purple-100 border border-purple-200 rounded-lg p-4 transition-colors">
                    <div class="flex items-center space-x-3">
                        <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <div>
                            <div class="font-semibold text-gray-900">{{ __('messages.admin_page.unirate.cards.historical.title') }}</div>
                            <div class="text-xs text-gray-500">{{ __('messages.admin_page.unirate.cards.historical.subtitle') }}</div>
                        </div>
                    </div>
                </a>
                <a href="{{ route('admin.unirate.timeseries') }}"
                    class="bg-yellow-50 hover:bg-yellow-100 border border-yellow-200 rounded-lg p-4 transition-colors">
                    <div class="flex items-center space-x-3">
                        <svg class="w-8 h-8 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z">
                            </path>
                        </svg>
                        <div>
                            <div class="font-semibold text-gray-900">{{ __('messages.admin_page.unirate.cards.timeseries.title') }}</div>
                            <div class="text-xs text-gray-500">{{ __('messages.admin_page.unirate.cards.timeseries.subtitle') }}</div>
                        </div>
                    </div>
                </a>
                <a href="{{ route('admin.unirate.vat') }}"
                    class="bg-red-50 hover:bg-red-100 border border-red-200 rounded-lg p-4 transition-colors">
                    <div class="flex items-center space-x-3">
                        <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                            </path>
                        </svg>
                        <div>
                            <div class="font-semibold text-gray-900">{{ __('messages.admin_page.unirate.cards.vat.title') }}</div>
                            <div class="text-xs text-gray-500">{{ __('messages.admin_page.unirate.cards.vat.subtitle') }}</div>
                        </div>
                    </div>
                </a>
            </div>
        </div>

        <!-- Recent News Table -->
        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                <h3 class="text-xl font-semibold text-gray-900">{{ __('messages.admin_page.recent_news.title') }}</h3>
                <a href="{{ route('admin.news') }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                    {{ __('messages.admin_page.recent_news.view_all') }}
                </a>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                {{ __('messages.admin_page.recent_news.table.title') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                {{ __('messages.admin_page.recent_news.table.source') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                {{ __('messages.admin_page.recent_news.table.published') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                {{ __('messages.admin_page.recent_news.table.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($recentNews as $item)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900">{{ Str::limit($item->title, 50) }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-500">{{ $item->source ?? __('messages.general.not_available') }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-500">
                                        {{ $item->published_at ? $item->published_at->format('Y-m-d') : __('messages.general.not_available') }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <a href="{{ route('admin.news') }}"
                                        class="text-blue-600 hover:text-blue-900">{{ __('messages.admin_page.recent_news.view') }}</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-4 text-center text-gray-500">{{ __('messages.admin_page.recent_news.empty') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
        <script>
            // Users by Role Chart
            const usersCtx = document.getElementById('usersChart').getContext('2d');
            new Chart(usersCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Admins', 'Users'],
                    datasets: [{
                        data: [{{ $chartData['users_by_role']['admins'] }},
                            {{ $chartData['users_by_role']['users'] }}
                        ],
                        backgroundColor: ['#3B82F6', '#10B981'],
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                }
            });

            // Asset Counts Chart
            const assetsCtx = document.getElementById('assetsChart').getContext('2d');
            new Chart(assetsCtx, {
                type: 'bar',
                data: {
                    labels: ['Currencies', 'Stocks', 'Cryptos'],
                    datasets: [{
                        label: 'Count',
                        data: [
                            {{ $chartData['asset_counts']['currencies'] }},
                            {{ $chartData['asset_counts']['stocks'] }},
                            {{ $chartData['asset_counts']['cryptos'] }}
                        ],
                        backgroundColor: ['#3B82F6', '#10B981', '#F59E0B'],
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });
        </script>
    @endpush
@endsection

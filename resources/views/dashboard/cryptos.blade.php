@extends('layouts.app')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h2 class="text-3xl font-bold text-gray-900">{{ __('messages.cryptos_page.title') }}</h2>
                <p class="text-sm text-gray-500 mt-1">{{ __('messages.cryptos_page.subtitle') }}</p>
            </div>
            <a href="{{ route('dashboard') }}" class="text-yellow-600 hover:text-yellow-800 flex items-center space-x-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18">
                    </path>
                </svg>
                <span>{{ __('messages.pages.shared.back_to_dashboard') }}</span>
            </a>
        </div>

        <!-- Search and Filter -->
        <div class="bg-white rounded-lg shadow-lg p-6 mb-6">
            <form method="GET" action="{{ route('dashboard.cryptos') }}" class="flex flex-col md:flex-row gap-4">
                <div class="flex-1">
                    <input type="text" name="search" value="{{ $search }}"
                        placeholder="{{ __('messages.cryptos_page.search_placeholder') }}"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-transparent">
                </div>
                <div class="flex gap-2">
                    <select name="sort_by"
                        class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-500">
                        <option value="market_cap_rank" {{ $sortBy === 'market_cap_rank' ? 'selected' : '' }}>
                            {{ __('messages.cryptos_page.sort.market_cap_rank') }}</option>
                        <option value="symbol" {{ $sortBy === 'symbol' ? 'selected' : '' }}>
                            {{ __('messages.cryptos_page.sort.symbol') }}</option>
                        <option value="name" {{ $sortBy === 'name' ? 'selected' : '' }}>
                            {{ __('messages.cryptos_page.sort.name') }}</option>
                        <option value="price" {{ $sortBy === 'price' ? 'selected' : '' }}>
                            {{ __('messages.cryptos_page.sort.price') }}</option>
                        <option value="change_percent" {{ $sortBy === 'change_percent' ? 'selected' : '' }}>
                            {{ __('messages.cryptos_page.sort.change_percent') }}</option>
                        <option value="market_cap" {{ $sortBy === 'market_cap' ? 'selected' : '' }}>
                            {{ __('messages.cryptos_page.sort.market_cap') }}</option>
                        <option value="total_volume" {{ $sortBy === 'total_volume' ? 'selected' : '' }}>
                            {{ __('messages.cryptos_page.sort.total_volume') }}</option>
                    </select>
                    <select name="sort_order"
                        class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-500">
                        <option value="asc" {{ $sortOrder === 'asc' ? 'selected' : '' }}>
                            {{ __('messages.cryptos_page.sort_order.asc') }}</option>
                        <option value="desc" {{ $sortOrder === 'desc' ? 'selected' : '' }}>
                            {{ __('messages.cryptos_page.sort_order.desc') }}</option>
                    </select>
                    <button type="submit"
                        class="bg-yellow-600 text-white px-6 py-2 rounded-lg hover:bg-yellow-700">{{ __('messages.cryptos_page.filter') }}</button>
                    <a href="{{ route('dashboard.cryptos') }}"
                        class="bg-gray-200 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-300">{{ __('messages.cryptos_page.reset') }}</a>
                </div>
            </form>
        </div>

        <!-- Table -->
        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                {{ __('messages.cryptos_page.table.rank') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                {{ __('messages.cryptos_page.table.asset') }}</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                {{ __('messages.cryptos_page.table.price') }}</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                {{ __('messages.cryptos_page.table.change_1h') }}</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                {{ __('messages.cryptos_page.table.change_24h') }}</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                {{ __('messages.cryptos_page.table.change_7d') }}</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                {{ __('messages.cryptos_page.table.market_cap') }}</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                {{ __('messages.cryptos_page.table.volume_24h') }}</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                {{ __('messages.cryptos_page.table.supply') }}</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                {{ __('messages.cryptos_page.table.ath') }}</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                {{ __('messages.cryptos_page.table.atl') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                {{ __('messages.cryptos_page.table.updated') }}</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($cryptos as $crypto)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900">
                                    {{ $crypto->market_cap_rank ? '#' . $crypto->market_cap_rank : '—' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div
                                            class="w-10 h-10 rounded-full bg-gray-100 flex items-center justify-center overflow-hidden border border-gray-200">
                                            @if ($crypto->image_url)
                                                <img src="{{ $crypto->image_url }}" alt="{{ $crypto->name }}"
                                                    class="w-10 h-10 object-cover">
                                            @else
                                                <span
                                                    class="text-xs font-semibold text-gray-500">{{ $crypto->symbol }}</span>
                                            @endif
                                        </div>
                                        <div class="ml-3">
                                            <div class="text-sm font-bold text-gray-900">{{ $crypto->name }}</div>
                                            <div class="text-xs uppercase text-gray-500 tracking-wide">{{ $crypto->symbol }}
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right">
                                    <div class="text-sm font-semibold text-gray-900">
                                        ${{ number_format($crypto->price ?? 0, 2) }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right">
                                    <span
                                        class="text-sm font-semibold {{ ($crypto->price_change_percentage_1h ?? 0) >= 0 ? 'text-green-600' : 'text-red-600' }}">
                                        {{ ($crypto->price_change_percentage_1h ?? 0) >= 0 ? '+' : '' }}{{ number_format($crypto->price_change_percentage_1h ?? 0, 2) }}%
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right">
                                    <span
                                        class="text-sm font-semibold {{ ($crypto->change_percent ?? 0) >= 0 ? 'text-green-600' : 'text-red-600' }}">
                                        {{ ($crypto->change_percent ?? 0) >= 0 ? '+' : '' }}{{ number_format($crypto->change_percent ?? 0, 2) }}%
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right">
                                    <span
                                        class="text-sm font-semibold {{ ($crypto->price_change_percentage_7d ?? 0) >= 0 ? 'text-green-600' : 'text-red-600' }}">
                                        {{ ($crypto->price_change_percentage_7d ?? 0) >= 0 ? '+' : '' }}{{ number_format($crypto->price_change_percentage_7d ?? 0, 2) }}%
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right">
                                    <div class="text-sm text-gray-900 font-semibold">
                                    {{ $crypto->market_cap ? '$' . number_format($crypto->market_cap, 0) : __('messages.general.not_available') }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right">
                                    <div class="text-sm text-gray-900 font-semibold">
                                    {{ $crypto->total_volume ? '$' . number_format($crypto->total_volume, 0) : __('messages.general.not_available') }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right">
                                    <div class="text-sm text-gray-900 font-medium">
                                        {{ $crypto->circulating_supply ? number_format($crypto->circulating_supply, 0) : __('messages.general.not_available') }}
                                        <span class="text-xs text-gray-400">/</span>
                                        {{ $crypto->max_supply ? number_format($crypto->max_supply, 0) : __('messages.general.not_available') }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right">
                                    <div class="text-sm text-gray-900 font-semibold">
                                        {{ $crypto->ath ? '$' . number_format($crypto->ath, 2) : __('messages.general.not_available') }}
                                    </div>
                                    <div class="text-xs text-gray-500">
                                        {{ $crypto->ath_date ? $crypto->ath_date->format('Y-m-d') : '' }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right">
                                    <div class="text-sm text-gray-900 font-semibold">
                                        {{ $crypto->atl ? '$' . number_format($crypto->atl, 2) : __('messages.general.not_available') }}
                                    </div>
                                    <div class="text-xs text-gray-500">
                                        {{ $crypto->atl_date ? $crypto->atl_date->format('Y-m-d') : '' }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $crypto->last_traded_at?->diffForHumans() ?? $crypto->updated_at?->diffForHumans() ?? __('messages.general.not_available') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="12" class="px-6 py-12 text-center text-gray-500">
                                    <p class="text-lg">{{ __('messages.cryptos_page.empty_title') }}</p>
                                    <p class="text-sm mt-2">{{ __('messages.cryptos_page.empty_subtitle') }}</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($cryptos->count() > 0)
                <div class="bg-gray-50 px-6 py-4 border-t border-gray-200">
                    <p class="text-sm text-gray-600">
                        {!! trans_choice('messages.cryptos_page.footer', $cryptos->count(), ['count' => $cryptos->count()]) !!}
                    </p>
                </div>
            @endif
        </div>
    </div>
@endsection

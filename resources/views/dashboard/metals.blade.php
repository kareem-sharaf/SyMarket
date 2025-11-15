@extends('layouts.app')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
            <div>
                <h2 class="text-3xl font-bold text-gray-900">{{ __('messages.metals.title') }}</h2>
                <p class="text-sm text-gray-500 mt-1">
                    {{ __('messages.metals.subtitle', ['currency' => $currency]) }}
                </p>
                @if ($lastUpdated)
                    <p class="text-xs text-gray-400 mt-1">{{ __('messages.unirate.last_updated') }}: {{ $lastUpdated }}</p>
                @endif
            </div>
            <a href="{{ route('dashboard') }}" class="text-blue-600 hover:text-blue-800 flex items-center space-x-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18">
                    </path>
                </svg>
                <span>Back to Dashboard</span>
            </a>
        </div>

        <div class="grid md:grid-cols-3 gap-6 mb-6">
            <div class="md:col-span-2 bg-white rounded-lg shadow-lg p-6">
                <form method="GET" action="{{ route('dashboard.metals') }}" class="flex flex-col sm:flex-row gap-4">
                    <div class="flex-1">
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            {{ __('messages.metals.select_currency') }}
                        </label>
                        <select name="currency"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                            @foreach ($currencies as $code)
                                <option value="{{ $code }}" {{ $currency === $code ? 'selected' : '' }}>
                                    {{ $code }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex items-end">
                        <button type="submit"
                            class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition">
                            {{ __('messages.metals.update_button') }}
                        </button>
                    </div>
                </form>
                @if ($prices->contains(fn ($snapshot) => isset($snapshot['stale']) && $snapshot['stale']))
                    <p class="mt-4 text-sm text-amber-600">
                        {{ __('messages.metals.cached_notice') }}
                    </p>
                @endif
            </div>

            <div class="bg-white rounded-lg shadow-lg p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-2">{{ __('messages.metals.gold_silver_ratio') }}</h3>
                @if ($goldSilverRatio)
                    <p class="text-3xl font-bold text-gray-900">{{ number_format($goldSilverRatio, 2) }}</p>
                    <p class="text-sm text-gray-500 mt-1">{{ __('messages.metals.ratio_description') }}</p>
                @else
                    <p class="text-gray-500">{{ __('messages.metals.ratio_unavailable') }}</p>
                @endif
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                {{ __('messages.metals.metal') }}
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                {{ __('messages.metals.price_per_ounce') }}
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                {{ __('messages.metals.price_per_gram') }}
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                {{ __('messages.metals.carat_24') }}
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                {{ __('messages.metals.carat_21') }}
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                {{ __('messages.metals.carat_18') }}
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                {{ __('messages.metals.status') }}
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse ($prices as $snapshot)
                            @php
                                $detail = $metalDetails[$snapshot['metal']] ?? [
                                    'label' => $snapshot['metal'],
                                    'icon' => $snapshot['metal'],
                                    'bg' => 'bg-gray-100',
                                    'text' => 'text-gray-600',
                                ];
                            @endphp
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center gap-3">
                                        <span
                                            class="flex items-center justify-center w-10 h-10 rounded-full font-semibold {{ $detail['bg'] }} {{ $detail['text'] }}">
                                            {{ $detail['icon'] }}
                                        </span>
                                        <div>
                                            <p class="text-sm font-bold text-gray-900">{{ $detail['label'] }}</p>
                                            <p class="text-xs text-gray-500">{{ $snapshot['metal'] }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ $currency }}
                                    {{ number_format($snapshot['price_per_ounce'], 2) }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ $currency }}
                                    {{ number_format($snapshot['price_per_gram'], 2) }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ $currency }}
                                    {{ number_format($snapshot['carats']['24'], 2) }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ $currency }}
                                    {{ number_format($snapshot['carats']['21'], 2) }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ $currency }}
                                    {{ number_format($snapshot['carats']['18'], 2) }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if (!empty($snapshot['stale']))
                                        <span
                                            class="inline-flex items-center px-2 py-1 text-xs font-semibold text-amber-700 bg-amber-100 rounded-full">
                                            {{ __('messages.metals.status_cached') }}
                                        </span>
                                    @else
                                        <span
                                            class="inline-flex items-center px-2 py-1 text-xs font-semibold text-green-700 bg-green-100 rounded-full">
                                            {{ __('messages.metals.status_live') }}
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center text-gray-500">
                                    <p class="text-lg">{{ __('messages.metals.empty_title') }}</p>
                                    <p class="text-sm mt-2">{{ __('messages.metals.empty_subtitle') }}</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection



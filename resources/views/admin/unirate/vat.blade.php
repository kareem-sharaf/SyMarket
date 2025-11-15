@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-6">
        <h2 class="text-3xl font-bold text-gray-900">{{ __('messages.unirate_pages.vat.title') }}</h2>
        <p class="text-sm text-gray-500 mt-1">{{ __('messages.unirate_pages.vat.subtitle') }}</p>
    </div>

    @if(isset($error))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <strong>{{ __('messages.unirate_pages.common.error_prefix') }}:</strong> {{ $error }}
        </div>
    @endif

    <div class="bg-white rounded-lg shadow-lg p-6 mb-6">
        <form method="GET" action="{{ route('admin.unirate.vat') }}" class="flex flex-col md:flex-row gap-4">
            <div class="flex-1">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    {{ __('messages.unirate_pages.vat.search_label') }}
                </label>
                <input type="text"
                       name="country"
                       value="{{ $countryCode ?? '' }}"
                       placeholder="{{ __('messages.unirate_pages.vat.search_placeholder') }}"
                       maxlength="3"
                       class="w-full uppercase border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            </div>
            <div class="flex items-end gap-2">
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition-colors">
                    {{ __('messages.unirate_pages.vat.search') }}
                </button>
                <a href="{{ route('admin.unirate.vat') }}" class="bg-gray-300 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-400 transition-colors">
                    {{ __('messages.unirate_pages.vat.reset') }}
                </a>
            </div>
        </form>
    </div>

    @if(isset($vatRates) && !empty($vatRates))
        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">
                    @if($countryCode)
                        {{ __('messages.unirate_pages.vat.table_title_country', ['country' => $countryCode]) }}
                    @else
                        {{ __('messages.unirate_pages.vat.table_title') }}
                    @endif
                </h3>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                {{ __('messages.unirate_pages.vat.table_headers.code') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                {{ __('messages.unirate_pages.vat.table_headers.name') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                {{ __('messages.unirate_pages.vat.table_headers.rate') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                {{ __('messages.unirate_pages.vat.table_headers.status') }}</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($vatRates as $country)
                            @php
                                $code = $country['code'] ?? $country['country_code'] ?? '';
                                $name = $country['name'] ?? $country['country_name'] ?? '';
                                $rate = $country['rate'] ?? $country['vat_rate'] ?? 0;
                                $active = $country['active'] ?? true;
                            @endphp
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-bold text-gray-900">{{ $code }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-500">{{ $name }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-semibold text-gray-900">{{ number_format($rate, 2) }}%</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($active)
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                            {{ __('messages.unirate_pages.vat.status_active') }}
                                        </span>
                                    @else
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">
                                            {{ __('messages.unirate_pages.vat.status_inactive') }}
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @else
        <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded">
            @if($countryCode)
                {{ __('messages.unirate_pages.vat.empty_country', ['country' => $countryCode]) }}
            @else
                {{ __('messages.unirate_pages.vat.empty') }}
            @endif
        </div>
    @endif
</div>
@endsection


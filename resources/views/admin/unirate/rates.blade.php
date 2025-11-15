@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-6">
        <h2 class="text-3xl font-bold text-gray-900">{{ __('messages.unirate.current_rates') }}</h2>
        <p class="text-sm text-gray-500 mt-1">{{ __('messages.unirate.description') }}</p>
    </div>

    @if(isset($error))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <strong>{{ __('messages.unirate_pages.common.error_prefix') }}:</strong> {{ $error }}
        </div>
    @endif

    <div class="bg-white rounded-lg shadow-lg p-6 mb-6">
        <form method="GET" action="{{ route('admin.unirate.rates') }}" class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    {{ __('messages.unirate.base_currency') }}
                </label>
                <select name="base" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    @foreach($currencies as $code => $name)
                        <option value="{{ $code }}" {{ (request('base', 'USD') === $code) ? 'selected' : '' }}>
                            {{ $code }} - {{ $name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    {{ __('messages.unirate_pages.historical.target_label') }}
                </label>
                <select name="to" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">{{ __('messages.unirate.all_currencies') }}</option>
                    @foreach($currencies as $code => $name)
                        <option value="{{ $code }}" {{ request('to') === $code ? 'selected' : '' }}>
                            {{ $code }} - {{ $name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-end">
                <button type="submit" class="w-full bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition-colors">
                    {{ __('messages.unirate.update_rates') }}
                </button>
            </div>
        </form>
    </div>

    @if(isset($rates) && !empty($rates))
        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">
                    {{ __('messages.unirate.current_rates') }} — {{ $base }}
                    <span class="text-sm text-gray-500 font-normal">({{ $timestamp }})</span>
                </h3>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                {{ __('messages.unirate_pages.historical.table_headers.code') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                {{ __('messages.unirate_pages.historical.table_headers.name') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                {{ __('messages.unirate_pages.historical.table_headers.rate') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                {{ __('messages.forms.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($rates as $code => $rate)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-bold text-gray-900">{{ $code }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-500">{{ $currencies[$code] ?? $code }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-semibold text-gray-900">{{ number_format($rate, 4) }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <a href="{{ route('admin.unirate.converter', ['from' => $base, 'to' => $code]) }}"
                                       class="text-blue-600 hover:text-blue-900">
                                        {{ __('messages.unirate_pages.converter.submit') }}
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @else
        <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded">
            {{ __('messages.unirate.no_data') }}
        </div>
    @endif
</div>
@endsection


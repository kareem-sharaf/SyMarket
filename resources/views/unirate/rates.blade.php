@extends('layouts.app')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="mb-6">
            <h2 class="text-3xl font-bold text-gray-900">{{ __('messages.unirate.current_rates') }}</h2>
            <p class="text-sm text-gray-500 mt-1">{{ __('messages.unirate.description') }}</p>
        </div>

        @if (isset($error))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <strong>{{ __('messages.unirate.error') }}:</strong> {{ $error }}
            </div>
        @endif

        <div class="bg-white rounded-lg shadow-lg p-6 mb-6">
            <form method="GET" action="{{ route('unirate.rates') }}" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        {{ __('messages.unirate.base_currency') }}
                    </label>
                    <select id="base-select" name="base"
                        class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        @foreach ($baseOptions as $option)
                            <option value="{{ $option }}" @selected($option === $base)>
                                {{ $option }} - {{ $currencies[$option] ?? $option }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="md:col-span-2 flex items-end justify-end">
                    <button type="submit"
                        class="inline-flex items-center justify-center bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition-colors">
                        {{ __('messages.unirate.update_rates') }}
                    </button>
                </div>
            </form>
        </div>

        <div class="mb-8">
            @include('unirate.partials.converter', [
                'currencies' => $currencies,
                'conversions' => $myConversions ?? collect(),
                'convertRoute' => route('unirate.convert'),
                'showRecent' => true,
            ])
        </div>

        @php
            $rowCollection = collect($rows ?? []);
        @endphp

        @if ($rowCollection->isNotEmpty())
            <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                <div
                    class="px-6 py-4 border-b border-gray-200 flex flex-col md:flex-row md:items-center md:justify-between gap-3">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">
                            {{ __('messages.unirate.current_rates') }} — {{ $base }}
                        </h3>
                        <p class="text-sm text-gray-500">
                            {{ __('messages.unirate.last_updated') }}:
                            {{ $timestamp->locale(app()->getLocale())->translatedFormat('Y-m-d H:i') }}
                        </p>
                    </div>
                    <div class="flex items-center gap-3">
                        <p class="text-sm text-gray-500">{{ __('messages.unirate.featured_notice') }}</p>
                        <button type="button" data-feature-toggle
                            class="inline-flex items-center px-3 py-2 border border-blue-600 text-blue-600 text-sm rounded-lg hover:bg-blue-50 transition-colors">
                            {{ __('messages.unirate.show_all') }}
                        </button>
                    </div>
                </div>
                <div class="p-6">
                    <x-table id="unirate-rates-table" :columns="$columns" :rows="$rowCollection" searchable="true"
                        :searchPlaceholder="__('messages.unirate.search_placeholder')" />
                </div>
            </div>
        @else
            <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded">
                {{ __('messages.unirate.no_data') }}
            </div>
        @endif
    </div>

    @push('scripts')
        <style>
            .featured-hidden {
                display: none !important;
            }
        </style>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const wrapper = document.querySelector('[data-table-wrapper="unirate-rates-table"]');
                const toggleBtn = document.querySelector('[data-feature-toggle]');
                const baseSelect = document.getElementById('base-select');
                const featuredCurrencies = @json($featuredCurrencies ?? []);
                const lastSearchKey = 'unirate:last-search-term';
                const lastCurrencyKey = 'unirate:last-currency';
                const lastBaseKey = 'unirate:last-base';

                if (!wrapper) {
                    return;
                }

                const rows = Array.from(wrapper.querySelectorAll('[data-table-row="unirate-rates-table"]'));
                const searchInput = wrapper.querySelector('[data-table-search="unirate-rates-table"]');
                let showingAll = false;
                let currentTerm = localStorage.getItem(lastSearchKey) || '';

                if (baseSelect) {
                    const savedBase = localStorage.getItem(lastBaseKey);
                    if (savedBase && baseSelect.value !== savedBase) {
                        const option = Array.from(baseSelect.options).find(opt => opt.value === savedBase);
                        if (option) {
                            baseSelect.value = savedBase;
                        }
                    }

                    baseSelect.addEventListener('change', function() {
                        localStorage.setItem(lastBaseKey, this.value);
                        this.form.submit();
                    });
                }

                const applyFeaturedFilter = () => {
                    const shouldFilter = !showingAll && !currentTerm;

                    rows.forEach(row => {
                        const code = row.getAttribute('data-code');
                        const isFeatured = featuredCurrencies.includes(code);
                        if (shouldFilter && !isFeatured) {
                            row.classList.add('featured-hidden');
                        } else {
                            row.classList.remove('featured-hidden');
                        }
                    });

                    if (toggleBtn) {
                        toggleBtn.textContent = showingAll ?
                            '{{ __('messages.unirate.show_featured') }}' :
                            '{{ __('messages.unirate.show_all') }}';
                    }
                };

                const reorderLastSearched = () => {
                    const lastCurrency = localStorage.getItem(lastCurrencyKey);
                    if (!lastCurrency) {
                        return;
                    }
                    const targetRow = wrapper.querySelector(`[data-code="${lastCurrency}"]`);
                    if (targetRow && targetRow.parentNode) {
                        targetRow.parentNode.insertBefore(targetRow, targetRow.parentNode.firstChild);
                    }
                };

                wrapper.addEventListener('table:filtered', (event) => {
                    currentTerm = event.detail.term || '';
                    if (currentTerm) {
                        const firstVisible = rows.find(row => !row.classList.contains('hidden'));
                        if (firstVisible) {
                            localStorage.setItem(lastCurrencyKey, firstVisible.getAttribute('data-code'));
                        }
                        localStorage.setItem(lastSearchKey, currentTerm);
                    } else {
                        localStorage.removeItem(lastSearchKey);
                    }
                    applyFeaturedFilter();
                });

                if (toggleBtn) {
                    toggleBtn.addEventListener('click', () => {
                        showingAll = !showingAll;
                        if (!showingAll && searchInput) {
                            searchInput.value = '';
                            searchInput.dispatchEvent(new Event('input', {
                                bubbles: true
                            }));
                        } else {
                            applyFeaturedFilter();
                        }
                    });
                }

                reorderLastSearched();

                if (currentTerm && searchInput) {
                    searchInput.value = currentTerm;
                    searchInput.dispatchEvent(new Event('input', {
                        bubbles: true
                    }));
                } else {
                    applyFeaturedFilter();
                }
            });
        </script>
    @endpush
@endsection

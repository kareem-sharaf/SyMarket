@extends('layouts.app')

@section('content')
    @php
        $currenciesTranslations = [
            'show_all' => __('messages.pages.currencies.show_all'),
            'show_featured' => __('messages.pages.currencies.show_featured'),
        ];
    @endphp
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <h2 class="text-3xl font-bold text-gray-900">{{ __('messages.pages.currencies.title') }}</h2>
                <p class="text-sm text-gray-500 mt-1">
                    {{ __('messages.pages.currencies.subtitle') }}
                </p>
            </div>
            <a href="{{ route('dashboard') }}"
                class="inline-flex items-center gap-2 text-blue-600 hover:text-blue-800 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18">
                    </path>
                </svg>
                <span>{{ __('messages.pages.shared.back_to_dashboard') }}</span>
            </a>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-6 grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <p class="text-sm text-gray-500 uppercase tracking-wide">{{ __('messages.pages.currencies.total') }}</p>
                <p class="text-2xl font-semibold text-gray-900 mt-1">{{ number_format($totalCurrencies) }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500 uppercase tracking-wide">{{ __('messages.pages.currencies.featured') }}</p>
                <div class="mt-1 text-sm text-gray-900 font-medium flex flex-wrap gap-2">
                    @foreach ($featuredCurrencies as $code)
                        <span class="px-2 py-1 rounded-full bg-blue-50 text-blue-700 text-xs uppercase">{{ $code }}</span>
                    @endforeach
                </div>
            </div>
            <div>
                <p class="text-sm text-gray-500 uppercase tracking-wide">{{ __('messages.pages.currencies.last_updated') }}</p>
                <p class="text-sm text-gray-900 mt-1">
                    {{ $timestamp->locale(app()->getLocale())->translatedFormat('Y-m-d H:i') }}
                </p>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 flex flex-col md:flex-row md:items-center md:justify-between gap-3">
                <div>
                    <h3 class="text-lg font-semibold text-gray-900">{{ __('messages.pages.currencies.spot_rates_title') }}</h3>
                    <p class="text-sm text-gray-500">
                        {{ __('messages.pages.currencies.spot_rates_subtitle') }}
                    </p>
                </div>
                <div class="flex items-center gap-3">
                    <p class="text-sm text-gray-500 hidden sm:block">{{ __('messages.pages.currencies.featured_default') }}</p>
                    <button type="button" data-feature-toggle
                        class="inline-flex items-center px-3 py-2 border border-blue-600 text-blue-600 text-sm rounded-lg hover:bg-blue-50 transition-colors"
                        data-show-all="{{ $currenciesTranslations['show_all'] }}"
                        data-show-featured="{{ $currenciesTranslations['show_featured'] }}">
                        {{ $currenciesTranslations['show_all'] }}
                    </button>
                </div>
            </div>
            <div class="p-6">
                <x-table id="dashboard-currencies-table" :columns="$columns" :rows="$rows" searchable="true"
                    :searchPlaceholder="__('messages.pages.currencies.search_placeholder')" />
            </div>
        </div>
    </div>

    @push('scripts')
        <style>
            .featured-hidden {
                display: none !important;
            }
        </style>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const tableId = 'dashboard-currencies-table';
                const wrapper = document.querySelector('[data-table-wrapper="' + tableId + '"]');
                const toggleBtn = document.querySelector('[data-feature-toggle]');
                const featuredCurrencies = @json($featuredCurrencies);
                const lastSearchKey = 'dashboard:currencies:last-search';
                const lastCurrencyKey = 'dashboard:currencies:last-code';

                if (!wrapper) {
                    return;
                }

                const rows = Array.from(wrapper.querySelectorAll('[data-table-row="' + tableId + '"]'));
                const searchInput = wrapper.querySelector('[data-table-search="' + tableId + '"]');
                let showingAll = false;
                let currentTerm = localStorage.getItem(lastSearchKey) || '';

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
                        toggleBtn.textContent = showingAll ? toggleBtn.dataset.showFeatured : toggleBtn.dataset.showAll;
                    }
                };

                const reorderLastViewed = () => {
                    const lastCurrency = localStorage.getItem(lastCurrencyKey);
                    if (!lastCurrency) {
                        return;
                    }
                    const targetRow = wrapper.querySelector('[data-code="' + lastCurrency + '"]');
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
                        toggleBtn.textContent = showingAll ? toggleBtn.dataset.showFeatured : toggleBtn.dataset.showAll;
                    });
                }

                if (searchInput) {
                    if (currentTerm) {
                        searchInput.value = currentTerm;
                        searchInput.dispatchEvent(new Event('input', {
                            bubbles: true
                        }));
                    }

                    searchInput.addEventListener('input', () => {
                        const term = searchInput.value.trim();
                        currentTerm = term;
                        if (!term) {
                            localStorage.removeItem(lastSearchKey);
                        } else {
                            localStorage.setItem(lastSearchKey, term);
                        }
                    });
                }

                reorderLastViewed();
                applyFeaturedFilter();
            });
        </script>
    @endpush
@endsection

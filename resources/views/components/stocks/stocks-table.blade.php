@php
    $stocks = $stocks ?? collect();
    $sortBy = $sortBy ?? 'symbol';
    $sortOrder = $sortOrder ?? 'asc';
@endphp

<div class="bg-white rounded-lg shadow border border-gray-100">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 px-5 py-4 border-b border-gray-100">
        <div>
            <h3 class="text-lg font-semibold text-gray-900">{{ __('messages.stocks.watchlist.title') }}</h3>
            <p class="text-xs text-gray-500">{{ __('messages.stocks.watchlist.subtitle') }}</p>
        </div>
        <div class="flex flex-wrap gap-2 text-xs text-gray-500">
            <span class="inline-flex items-center gap-1 px-2 py-1 bg-green-100 text-green-700 rounded">
                <span class="w-2 h-2 bg-green-500 rounded-full"></span>
                {{ __('messages.stocks.watchlist.legend_rising') }}
            </span>
            <span class="inline-flex items-center gap-1 px-2 py-1 bg-red-100 text-red-700 rounded">
                <span class="w-2 h-2 bg-red-500 rounded-full"></span>
                {{ __('messages.stocks.watchlist.legend_falling') }}
            </span>
            <span class="inline-flex items-center gap-1 px-2 py-1 bg-gray-100 text-gray-600 rounded">
                <span class="w-2 h-2 bg-gray-400 rounded-full"></span>
                {{ __('messages.stocks.watchlist.legend_flat') }}
            </span>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table id="stocks-table" class="min-w-full divide-y divide-gray-200" data-sort-by="{{ $sortBy }}"
            data-sort-order="{{ $sortOrder }}">
            <thead class="bg-gray-50 text-xs font-semibold text-gray-500 uppercase tracking-wide">
                <tr>
                    <th scope="col" class="px-5 py-3 text-left">{{ __('messages.stocks.watchlist.header_symbol') }}</th>
                    <th scope="col" class="px-5 py-3 text-left">{{ __('messages.stocks.watchlist.header_company') }}</th>
                    <th scope="col" class="px-5 py-3 text-right">{{ __('messages.stocks.watchlist.header_price') }}</th>
                    <th scope="col" class="px-5 py-3 text-right">{{ __('messages.stocks.watchlist.header_change') }}</th>
                    <th scope="col" class="px-5 py-3 text-right">{{ __('messages.stocks.watchlist.header_change_percent') }}</th>
                    <th scope="col" class="px-5 py-3 text-right">{{ __('messages.stocks.watchlist.header_volume') }}</th>
                    <th scope="col" class="px-5 py-3 text-right">{{ __('messages.stocks.watchlist.header_market_cap') }}</th>
                    <th scope="col" class="px-5 py-3 text-right">{{ __('messages.stocks.watchlist.header_updated') }}</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-100 text-sm text-gray-700">
                @forelse ($stocks as $stock)
                    @php
                        $changePercent = $stock->change_percent ?? 0;
                        $change = $stock->change ?? 0;
                        $isPositive = $changePercent > 0;
                        $isNegative = $changePercent < 0;
                        $selected =
                            isset($selectedStock) &&
                            $selectedStock &&
                            strtoupper($selectedStock->symbol) === strtoupper($stock->symbol);
                    @endphp
                    <tr data-symbol="{{ $stock->symbol }}"
                        class="stock-row {{ $selected ? 'bg-green-50/60' : 'hover:bg-gray-50 cursor-pointer transition-colors' }}">
                        <td class="px-5 py-3 font-semibold text-gray-900 uppercase tracking-wide">{{ $stock->symbol }}
                        </td>
                        <td class="px-5 py-3 text-gray-500">{{ $stock->name }}</td>
                        <td class="px-5 py-3 text-right font-semibold text-gray-900 stocks-price"
                            data-value="{{ $stock->price ?? 0 }}">
                            {{ $stock->price !== null ? '$' . number_format($stock->price, 2) : '—' }}
                        </td>
                        <td
                            class="px-5 py-3 text-right {{ $isPositive ? 'text-green-600' : ($isNegative ? 'text-red-600' : 'text-gray-500') }}">
                            {{ $change !== null ? ($change > 0 ? '+' : '') . number_format($change, 2) : '—' }}
                        </td>
                        <td class="px-5 py-3 text-right stocks-change"
                            data-value="{{ $changePercent !== null ? number_format($changePercent, 4, '.', '') : '' }}">
                            @if ($changePercent !== null)
                                <span
                                    class="inline-flex items-center justify-end gap-1 {{ $isPositive ? 'text-green-600' : ($isNegative ? 'text-red-600' : 'text-gray-500') }}">
                                    @if ($isPositive)
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M5 15l7-7 7 7" />
                                        </svg>
                                    @elseif ($isNegative)
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 9l-7 7-7-7" />
                                        </svg>
                                    @else
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M4 12h16" />
                                        </svg>
                                    @endif
                                    {{ ($changePercent > 0 ? '+' : '') . number_format($changePercent, 2) }}%
                                </span>
                            @else
                                —
                            @endif
                        </td>
                        <td class="px-5 py-3 text-right">{{ $stock->volume ? number_format($stock->volume) : '—' }}
                        </td>
                        <td class="px-5 py-3 text-right">
                            {{ $stock->market_cap ? '$' . number_format($stock->market_cap / 1_000_000_000, 2) . 'B' : '—' }}
                        </td>
                        <td class="px-5 py-3 text-right text-xs text-gray-400">
                            {{ optional($stock->updated_at)->diffForHumans() ?? '—' }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-5 py-10 text-center text-gray-500">
                            {{ __('messages.stocks.watchlist.empty') }}
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div id="stocks-table-footer"
        class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 px-5 py-4 border-t border-gray-100 text-xs text-gray-500">
        <span>
            {!! __('messages.stocks.watchlist.footer_counts', [
                'visible' => '<strong id="stocks-visible-count">' . $stocks->count() . '</strong>',
                'total' => '<strong id="stocks-total-count">' . $stocks->count() . '</strong>',
            ]) !!}
        </span>
        <span>
            {{ __('messages.stocks.watchlist.footer_tip') }}
        </span>
    </div>
</div>

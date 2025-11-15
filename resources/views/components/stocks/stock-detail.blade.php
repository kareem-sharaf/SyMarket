@php
    $stock = $stock ?? null;
@endphp

<div id="stock-detail-panel" class="bg-white rounded-lg shadow border border-gray-100 p-5"
    data-symbol="{{ $stock?->symbol }}">
    <div class="flex items-start justify-between gap-4 border-b border-gray-100 pb-4 mb-4">
        <div>
            <p class="text-xs uppercase tracking-wide text-gray-400">{{ __('messages.stocks.detail.selected_ticker') }}</p>
            <h3 id="stock-detail-symbol" class="text-2xl font-bold text-gray-900">
                {{ $stock?->symbol ?? __('messages.stocks.detail.select_prompt') }}
            </h3>
            <p id="stock-detail-name" class="text-sm text-gray-500 mt-1">
                {{ $stock?->name ?? __('messages.stocks.detail.click_prompt') }}
            </p>
        </div>
        <div class="text-right">
            <p id="stock-detail-price" class="text-3xl font-semibold text-gray-900">
                {{ $stock?->price !== null ? '$' . number_format($stock->price, 2) : '—' }}
            </p>
            <p id="stock-detail-change"
                class="text-sm font-medium {{ ($stock?->change_percent ?? 0) >= 0 ? 'text-green-600' : 'text-red-600' }}">
                @if ($stock)
                    {{ ($stock->change ?? 0) > 0 ? '+' : '' }}{{ number_format($stock->change ?? 0, 2) }}
                    ({{ ($stock->change_percent ?? 0) > 0 ? '+' : '' }}{{ number_format($stock->change_percent ?? 0, 2) }}%)
                @else
                    —
                @endif
            </p>
            <p id="stock-detail-updated" class="text-xs text-gray-400">
                @if ($stock?->updated_at)
                    {{ __('messages.stocks.detail.updated', ['time' => $stock->updated_at->diffForHumans()]) }}
                @else
                    {{ __('messages.stocks.detail.awaiting_update') }}
                @endif
            </p>
        </div>
    </div>

    <div class="grid grid-cols-2 gap-4 text-xs text-gray-500">
        <div>
            <p class="font-semibold uppercase text-gray-400">{{ __('messages.stocks.detail.open') }}</p>
            <p id="stock-detail-open" class="text-sm text-gray-900">
                {{ $stock?->open !== null ? '$' . number_format($stock->open, 2) : '—' }}
            </p>
        </div>
        <div>
            <p class="font-semibold uppercase text-gray-400">{{ __('messages.stocks.detail.previous_close') }}</p>
            <p id="stock-detail-previous-close" class="text-sm text-gray-900">
                {{ $stock?->previous_close !== null ? '$' . number_format($stock->previous_close, 2) : '—' }}
            </p>
        </div>
        <div>
            <p class="font-semibold uppercase text-gray-400">{{ __('messages.stocks.detail.day_range') }}</p>
            <p id="stock-detail-range" class="text-sm text-gray-900">
                @if ($stock && $stock->low !== null && $stock->high !== null)
                    {{ '$' . number_format($stock->low, 2) }} - {{ '$' . number_format($stock->high, 2) }}
                @else
                    —
                @endif
            </p>
        </div>
        <div>
            <p class="font-semibold uppercase text-gray-400">{{ __('messages.stocks.volume') }}</p>
            <p id="stock-detail-volume" class="text-sm text-gray-900">
                {{ $stock?->volume ? number_format($stock->volume) : '—' }}
            </p>
        </div>
    </div>

    <div class="mt-5 space-y-4">
        <div>
            <h4 class="text-sm font-semibold text-gray-400 uppercase">{{ __('messages.stocks.detail.company_fundamentals') }}</h4>
            <dl class="mt-3 grid grid-cols-2 gap-x-4 gap-y-2 text-sm text-gray-600" id="stock-fundamentals">
                <div>
                    <dt class="text-gray-400 uppercase text-xs">{{ __('messages.stocks.market_cap') }}</dt>
                    <dd id="stock-detail-market-cap" class="text-gray-900">
                        {{ $stock?->market_cap ? '$' . number_format($stock->market_cap / 1_000_000_000, 2) . 'B' : '—' }}
                    </dd>
                </div>
                <div>
                    <dt class="text-gray-400 uppercase text-xs">{{ __('messages.stocks.detail.pe_ratio') }}</dt>
                    <dd id="stock-detail-pe" class="text-gray-900">
                        {{ $stock?->pe_ratio !== null ? number_format($stock->pe_ratio, 2) : '—' }}
                    </dd>
                </div>
                <div>
                    <dt class="text-gray-400 uppercase text-xs">{{ __('messages.stocks.detail.peg_ratio') }}</dt>
                    <dd id="stock-detail-peg" class="text-gray-900">
                        {{ $stock?->peg_ratio !== null ? number_format($stock->peg_ratio, 2) : '—' }}
                    </dd>
                </div>
                <div>
                    <dt class="text-gray-400 uppercase text-xs">{{ __('messages.stocks.detail.dividend_yield') }}</dt>
                    <dd id="stock-detail-dividend" class="text-gray-900">
                        {{ $stock?->dividend_yield !== null ? number_format($stock->dividend_yield * 100, 2) . '%' : '—' }}
                    </dd>
                </div>
                <div>
                    <dt class="text-gray-400 uppercase text-xs">{{ __('messages.stocks.detail.profit_margin') }}</dt>
                    <dd id="stock-detail-profit-margin" class="text-gray-900">
                        {{ $stock?->profit_margin !== null ? number_format($stock->profit_margin * 100, 2) . '%' : '—' }}
                    </dd>
                </div>
                <div>
                    <dt class="text-gray-400 uppercase text-xs">{{ __('messages.stocks.detail.eps') }}</dt>
                    <dd id="stock-detail-eps" class="text-gray-900">
                        {{ $stock?->eps !== null ? number_format($stock->eps, 2) : '—' }}
                    </dd>
                </div>
                <div>
                    <dt class="text-gray-400 uppercase text-xs">{{ __('messages.stocks.detail.beta') }}</dt>
                    <dd id="stock-detail-beta" class="text-gray-900">
                        {{ $stock?->beta !== null ? number_format($stock->beta, 2) : '—' }}
                    </dd>
                </div>
                <div>
                    <dt class="text-gray-400 uppercase text-xs">{{ __('messages.stocks.detail.sector') }}</dt>
                    <dd id="stock-detail-sector" class="text-gray-900">
                        {{ $stock?->sector ?? '—' }}
                    </dd>
                </div>
                <div>
                    <dt class="text-gray-400 uppercase text-xs">{{ __('messages.stocks.detail.industry') }}</dt>
                    <dd id="stock-detail-industry" class="text-gray-900">
                        {{ $stock?->industry ?? '—' }}
                    </dd>
                </div>
                <div>
                    <dt class="text-gray-400 uppercase text-xs">{{ __('messages.stocks.detail.target_price') }}</dt>
                    <dd id="stock-detail-target-price" class="text-gray-900">
                        {{ $stock?->analyst_target_price !== null ? '$' . number_format($stock->analyst_target_price, 2) : '—' }}
                    </dd>
                </div>
            </dl>
        </div>

        <div class="bg-gray-50 border border-dashed border-gray-200 rounded-lg p-4 text-xs text-gray-500">
            <p class="font-semibold text-gray-600 uppercase tracking-wide">{{ __('messages.stocks.detail.earnings_calendar') }}</p>
            <p id="stock-detail-calendar" class="mt-2">
                @if ($stock && ($stock->latest_quarter || $stock->fiscal_year_end))
                    {{ __('messages.stocks.detail.latest_quarter') }}: <span
                        class="font-medium text-gray-700">{{ $stock->latest_quarter ?? '—' }}</span><br>
                    {{ __('messages.stocks.detail.fiscal_year_end') }}: <span
                        class="font-medium text-gray-700">{{ $stock->fiscal_year_end ?? '—' }}</span>
                @else
                    {{ __('messages.stocks.detail.calendar_placeholder') }}
                @endif
            </p>
        </div>
    </div>
</div>

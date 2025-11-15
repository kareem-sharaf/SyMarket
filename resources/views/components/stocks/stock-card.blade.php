@php
    $changePercent = $stock->change_percent ?? 0;
    $isPositive = $changePercent >= 0;
@endphp

<div class="card card-hover cursor-pointer border-l-4 {{ $isPositive ? 'border-success-500/80' : 'border-danger-500/80' }} p-5 stock-card"
    data-symbol="{{ $stock->symbol }}">
    <div class="flex items-start justify-between gap-4">
        <div>
            <p class="text-xs uppercase tracking-wide text-[var(--text-secondary)]">{{ __('messages.stocks.ticker') }}</p>
            <p class="mt-1 text-2xl font-bold text-[var(--text-primary)]">{{ $stock->symbol }}</p>
            <p class="mt-1 text-sm text-[var(--text-secondary)]">{{ $stock->name ?? '—' }}</p>
        </div>
        <div class="text-right">
            <p class="text-lg font-semibold text-[var(--text-primary)]">
                ${{ number_format($stock->price ?? 0, 2) }}
            </p>
            <div class="mt-1 flex items-center justify-end gap-1">
                <span class="{{ $isPositive ? 'text-success-500' : 'text-danger-500' }}">
                    @if ($isPositive)
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7" />
                        </svg>
                    @else
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    @endif
                </span>
                <span class="text-sm font-semibold {{ $isPositive ? 'text-success-600 dark:text-success-300' : 'text-danger-500' }}">
                    {{ $isPositive ? '+' : '' }}{{ number_format($changePercent, 2) }}%
                </span>
            </div>
        </div>
    </div>
    <div class="mt-4 grid grid-cols-2 gap-3 text-xs text-[var(--text-secondary)]">
        <div>
            <p class="font-medium uppercase text-[var(--text-secondary)]/80">{{ __('messages.stocks.volume') }}</p>
            <p class="text-sm font-semibold text-[var(--text-primary)]">{{ $stock->volume ? number_format($stock->volume) : '—' }}</p>
        </div>
        <div>
            <p class="font-medium uppercase text-[var(--text-secondary)]/80">{{ __('messages.stocks.market_cap') }}</p>
            <p class="text-sm font-semibold text-[var(--text-primary)]">
                {{ $stock->market_cap ? '$' . number_format($stock->market_cap / 1_000_000_000, 2) . 'B' : '—' }}
            </p>
        </div>
    </div>
</div>


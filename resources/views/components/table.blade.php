@props([
    'columns' => [],
    'rows' => [],
    'searchable' => false,
    'searchPlaceholder' => __('messages.tables.search_placeholder'),
    'emptyText' => __('messages.tables.no_results'),
    'id' => uniqid('table-'),
])

@php
    $columnCollection = collect($columns)->map(function ($column) {
        return array_merge([
            'key' => null,
            'label' => '',
            'class' => '',
            'format' => null,
        ], $column);
    });

    $rowCollection = collect($rows);
@endphp

<div class="space-y-4" data-table-wrapper="{{ $id }}">
    @if ($searchable)
        <div class="flex items-center justify-between">
            <div class="relative w-full sm:w-72">
                <span class="pointer-events-none absolute inset-y-0 left-4 flex items-center text-neutral-400">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-4.35-4.35m0 0a7 7 0 10-9.9 0 7 7 0 009.9 0z"></path>
                    </svg>
                </span>
                <input type="search" data-table-search="{{ $id }}"
                    class="w-full rounded-2xl border border-neutral-200 bg-[var(--card-bg)] pl-11 pr-3 py-2.5 text-sm text-[var(--text-primary)] shadow-inner shadow-neutral-900/5 focus:border-primary-400 focus:outline-none focus:ring-2 focus:ring-primary-100 dark:border-neutral-700 dark:bg-neutral-900/70 dark:text-neutral-100 dark:focus:border-primary-400 dark:focus:ring-primary-500/20"
                    placeholder="{{ $searchPlaceholder }}">
            </div>
        </div>
    @endif

    <div class="card overflow-hidden">
        <table class="min-w-full divide-y divide-neutral-200 dark:divide-neutral-800 text-sm">
            <thead class="bg-neutral-100/70 text-xs uppercase tracking-wide text-neutral-500 dark:bg-neutral-900/70 dark:text-neutral-400">
                <tr>
                    @foreach ($columnCollection as $column)
                        <th scope="col"
                            class="px-6 py-4 text-left font-semibold {{ $column['class'] }}">
                            {{ $column['label'] }}
                        </th>
                    @endforeach
                </tr>
            </thead>
            <tbody class="bg-[var(--card-bg)] divide-y divide-neutral-100 dark:divide-neutral-800" data-table-body="{{ $id }}">
                @forelse ($rowCollection as $row)
                    @php
                        $rowAttributes = collect($row['attributes'] ?? [])->mapWithKeys(function ($value, $key) {
                            return [$key => $value];
                        });
                        $searchContent = strtolower($row['search'] ?? collect($columnCollection)
                            ->map(function ($column) use ($row) {
                                $value = data_get($row, $column['key']);
                                return is_string($value) ? $value : (is_numeric($value) ? (string) $value : '');
                            })
                            ->implode(' '));
                    @endphp
                    <tr data-table-row="{{ $id }}" data-search="{{ $searchContent }}"
                        @foreach ($rowAttributes as $attr => $value)
                            {{ $attr }}="{{ e($value) }}"
                        @endforeach>
                        @foreach ($columnCollection as $column)
                            @php
                                $value = data_get($row, $column['key']);
                                $isHtml = $value instanceof \Illuminate\Support\HtmlString;
                            @endphp
                            <td class="px-6 py-4 whitespace-nowrap text-[var(--text-secondary)] {{ $column['class'] }}">
                                @if ($isHtml)
                                    {!! $value !!}
                                @elseif (is_string($value) || is_numeric($value))
                                    {{ $value }}
                                @elseif (is_null($value))
                                    —
                                @else
                                    {{ json_encode($value) }}
                                @endif
                            </td>
                        @endforeach
                    </tr>
                @empty
                    <tr data-table-empty="{{ $id }}">
                        <td colspan="{{ $columnCollection->count() }}" class="px-6 py-6 text-center text-sm text-[var(--text-secondary)]">
                            {{ $emptyText }}
                        </td>
                    </tr>
                @endforelse
                @if ($rowCollection->isNotEmpty())
                    <tr data-table-empty="{{ $id }}" class="hidden">
                        <td colspan="{{ $columnCollection->count() }}" class="px-6 py-6 text-center text-sm text-[var(--text-secondary)]">
                            {{ $emptyText }}
                        </td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>
</div>

@pushOnce('table-component-scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('[data-table-wrapper]').forEach(function (wrapper) {
                const id = wrapper.getAttribute('data-table-wrapper');
                const searchInput = wrapper.querySelector('[data-table-search="' + id + '"]');
                const rows = wrapper.querySelectorAll('[data-table-row="' + id + '"]');
                const emptyRows = wrapper.querySelectorAll('[data-table-empty="' + id + '"]');

                const applyFilter = () => {
                    const term = (searchInput?.value || '').toLowerCase();
                    let visibleCount = 0;

                    rows.forEach(row => {
                        const search = row.getAttribute('data-search') || '';
                        const matches = !term || search.includes(term);
                        row.classList.toggle('hidden', !matches);
                        if (matches) {
                            visibleCount++;
                        }
                    });

                    emptyRows.forEach(emptyRow => {
                        emptyRow.classList.toggle('hidden', visibleCount !== 0);
                    });

                    wrapper.dispatchEvent(new CustomEvent('table:filtered', {
                        detail: {
                            visibleCount,
                            totalCount: rows.length,
                            term
                        }
                    }));
                };

                if (searchInput) {
                    searchInput.addEventListener('input', applyFilter);
                }

                applyFilter();
            });
        });
    </script>
@endPushOnce


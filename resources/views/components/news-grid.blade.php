@props([
    'news',
    'favoriteIds' => [],
])

@php
    $favoriteIds = collect($favoriteIds)->map(fn ($id) => (int) $id)->all();
@endphp

@if ($news->isEmpty())
    <div class="border border-dashed border-gray-300 rounded-lg p-12 text-center bg-gray-50">
        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h4l2-2h6a2 2 0 012 2v2" />
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 13h6m-6 4h6m-6-8h6" />
        </svg>
        <h3 class="mt-4 text-lg font-semibold text-gray-700">{{ __('messages.news_page.empty_title') }}</h3>
        <p class="mt-2 text-sm text-gray-500">{{ __('messages.news_page.empty_subtitle') }}</p>
    </div>
@else
    <div class="grid gap-6 grid-cols-1 sm:grid-cols-2 xl:grid-cols-3">
        @foreach ($news as $item)
            <x-news-card :news="$item" :is-favorite="in_array($item->id, $favoriteIds, true)" />
        @endforeach
    </div>

    @if (method_exists($news, 'hasPages') && $news->hasPages())
        <div class="pt-6">
            {{ $news->onEachSide(1)->links() }}
        </div>
    @endif

    <div class="flex items-center justify-between text-sm text-gray-500">
        <div>
            {{ __('messages.news_page.showing', ['count' => $news->count()]) }}
        </div>
        @if (method_exists($news, 'total'))
            <div>
                {{ __('messages.news_page.total_results', ['total' => $news->total()]) }}
            </div>
        @endif
    </div>
@endif


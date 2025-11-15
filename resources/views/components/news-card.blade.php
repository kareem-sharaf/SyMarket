@props([
    'news',
    'isFavorite' => false,
])

@php
    $articleUrl = $news->url ?: route('dashboard.news.show', $news);
    $internalUrl = route('dashboard.news.show', $news);
    $shareText = rawurlencode($news->title);
    $shareUrl = rawurlencode($articleUrl);
    $source = $news->source ?: __('messages.news_card.unknown_source');
    $published = $news->published_at?->timezone(config('app.timezone'))?->translatedFormat(__('messages.news_card.published_format'));
@endphp

<article class="flex flex-col bg-white border border-gray-200 rounded-xl overflow-hidden shadow-sm hover:shadow-lg transition group">
    <div class="relative h-48 bg-gray-100">
        @if ($news->image)
            <img src="{{ $news->image }}" alt="{{ $news->title }}"
                class="h-full w-full object-cover transition duration-300 group-hover:scale-105"
                loading="lazy"
                onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1520607162513-77705c0f0d4a?auto=format&fit=crop&w=900&q=80';">
        @else
            <div class="h-full w-full bg-gradient-to-br from-purple-100 via-blue-100 to-pink-100 flex items-center justify-center">
                <svg class="h-12 w-12 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
            </div>
        @endif
        @if ($news->category)
            <span
                class="absolute top-3 left-3 inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-white/90 text-purple-700 shadow">
                {{ \Illuminate\Support\Str::title(__($news->category)) }}
            </span>
        @endif
    </div>

    <div class="flex-1 flex flex-col p-5 space-y-4">
        <div class="space-y-2">
            <div class="flex items-center justify-between text-xs text-gray-500">
                <span class="flex items-center gap-1">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 0c-3.33 0-6 2.69-6 6v2h12v-2c0-3.31-2.67-6-6-6z" />
                    </svg>
                    {{ $source }}
                </span>
                @if ($published)
                    <span class="flex items-center gap-1">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        {{ $published }}
                    </span>
                @endif
            </div>
            <h3 class="text-lg font-semibold text-gray-900 leading-tight group-hover:text-purple-600 transition">
                {{ $news->title }}
            </h3>
            @if ($news->description)
                <p class="text-sm text-gray-600 leading-relaxed">
                    {{ \Illuminate\Support\Str::limit($news->description, 160) }}
                </p>
            @elseif ($news->content)
                <p class="text-sm text-gray-600 leading-relaxed">
                    {{ \Illuminate\Support\Str::limit(strip_tags($news->content), 160) }}
                </p>
            @endif
        </div>

        <div class="mt-auto flex items-center justify-between">
            <div class="flex items-center gap-2">
                <button type="button" data-news-id="{{ $news->id }}"
                    class="js-toggle-favorite inline-flex items-center justify-center h-9 w-9 rounded-full border border-gray-200 text-gray-500 hover:text-yellow-500 hover:border-yellow-400 transition {{ $isFavorite ? 'text-yellow-500 border-yellow-400 bg-yellow-50' : '' }}"
                    aria-pressed="{{ $isFavorite ? 'true' : 'false' }}"
                    title="{{ $isFavorite ? __('messages.news_card.remove_favorite') : __('messages.news_card.save_favorite') }}">
                    <svg class="h-5 w-5" fill="{{ $isFavorite ? 'currentColor' : 'none' }}" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L4.98 8.719c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                    </svg>
                </button>
                <div class="relative inline-flex">
                    <button type="button"
                        class="js-share-news inline-flex items-center justify-center h-9 w-9 rounded-full border border-gray-200 text-gray-500 hover:text-blue-500 hover:border-blue-400 transition"
                        data-share-url="{{ $articleUrl }}" data-share-title="{{ $news->title }}">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M4 12v.01M12 4h.01M12 20h.01M19.07 4.93l-7.07 7.07m0 0L6.93 19.07m5.07-7.07h8" />
                        </svg>
                    </button>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ $articleUrl }}" target="_blank" rel="noopener noreferrer"
                    class="inline-flex items-center text-sm font-medium text-purple-600 hover:text-purple-800">
                    {{ __('messages.news_card.open_source') }}
                    <svg class="ml-1 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M13 7h6m0 0v6m0-6L10 16" />
                    </svg>
                </a>
                <a href="{{ $internalUrl }}"
                    class="inline-flex items-center text-sm font-medium text-gray-500 hover:text-gray-700">
                    {{ __('messages.news_card.details') }}
                </a>
            </div>
        </div>
    </div>

    <footer class="border-t border-gray-100 bg-gray-50 px-5 py-3 flex items-center justify-between text-xs text-gray-500">
        <div>
            @if ($news->author)
                <span>{{ __('messages.news_card.by_author', ['author' => $news->author]) }}</span>
            @else
                <span>{{ __('messages.news_card.published_by', ['source' => $source]) }}</span>
            @endif
        </div>
        <div class="flex items-center gap-3">
            <a href="https://twitter.com/intent/tweet?text={{ $shareText }}&url={{ $shareUrl }}" target="_blank"
                rel="noopener noreferrer" class="hover:text-sky-500" title="{{ __('messages.news_card.share_twitter') }}">
                <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24">
                    <path
                        d="M20.055 3.5h-3.392l-4.284 5.955L7.79 3.5H3l6.66 9.273L3.324 20.5h3.393l4.6-6.397 4.682 6.397H21l-7.02-9.586L20.055 3.5z">
                    </path>
                </svg>
            </a>
            <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ $shareUrl }}" target="_blank"
                rel="noopener noreferrer" class="hover:text-blue-600" title="{{ __('messages.news_card.share_linkedin') }}">
                <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24">
                    <path
                        d="M4.98 3.5C3.88 3.5 3 4.38 3 5.48c0 1.09.87 1.98 1.97 1.98h.02c1.1 0 1.98-.89 1.98-1.98C6.97 4.38 6.09 3.5 4.98 3.5zM3.5 8.75h2.95v11.75H3.5V8.75zm6.25 0h2.83v1.6h.04c.39-.74 1.34-1.52 2.76-1.52 2.95 0 3.49 1.94 3.49 4.47v5.95H16.9v-5.28c0-1.26-.02-2.89-1.76-2.89-1.76 0-2.03 1.37-2.03 2.8v5.37h-2.91V8.75z">
                    </path>
                </svg>
            </a>
            <a href="https://www.facebook.com/sharer/sharer.php?u={{ $shareUrl }}" target="_blank"
                rel="noopener noreferrer" class="hover:text-blue-500" title="{{ __('messages.news_card.share_facebook') }}">
                <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24">
                    <path
                        d="M13.5 9H15V6h-1.5c-2.21 0-3.5 1.29-3.5 3.5V11H8v3h2v6h3v-6h2.07l.43-3H13v-1.24C13 9.34 13.17 9 13.5 9z">
                    </path>
                </svg>
            </a>
        </div>
    </footer>
</article>


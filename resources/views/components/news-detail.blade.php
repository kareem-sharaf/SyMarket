@props([
    'news',
    'relatedNews' => collect(),
    'isFavorite' => false,
])

@php
    $articleUrl = $news->url ?: request()->fullUrl();
    $shareText = rawurlencode($news->title);
    $shareUrl = rawurlencode($articleUrl);
@endphp

<article class="bg-white rounded-2xl shadow overflow-hidden">
    @if ($news->image)
        <div class="relative h-72 sm:h-80">
            <img src="{{ $news->image }}" alt="{{ $news->title }}" class="object-cover w-full h-full"
                onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1520607162513-77705c0f0d4a?auto=format&fit=crop&w=1200&q=80';">
            @if ($news->category)
                <span
                    class="absolute top-5 left-5 inline-flex items-center px-4 py-1 rounded-full text-sm font-semibold bg-white/90 text-purple-700 shadow">
                    {{ ucfirst($news->category) }}
                </span>
            @endif
        </div>
    @endif

    <div class="p-6 sm:p-10 space-y-6">
        <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-4">
            <div class="space-y-3">
                <div class="inline-flex items-center gap-2 text-xs font-semibold uppercase tracking-wide text-purple-600">
                    <span>{{ $news->source ?? __('Unknown source') }}</span>
                    <span>•</span>
                    <span>{{ $news->published_at?->format('M d, Y H:i') }}</span>
                </div>
                <h1 class="text-3xl sm:text-4xl font-bold text-gray-900 leading-tight">
                    {{ $news->title }}
                </h1>
                @if ($news->author)
                    <p class="text-sm text-gray-500">{{ __('By :author', ['author' => $news->author]) }}</p>
                @endif
            </div>

            <div class="flex items-center gap-3">
                <button type="button" data-news-id="{{ $news->id }}"
                    class="js-toggle-favorite inline-flex items-center px-4 py-2 rounded-full border border-gray-200 text-sm font-medium {{ $isFavorite ? 'bg-yellow-50 text-yellow-600 border-yellow-400' : 'text-gray-600 hover:text-yellow-500' }}">
                    <svg class="h-5 w-5 mr-2" fill="{{ $isFavorite ? 'currentColor' : 'none' }}" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L4.98 8.719c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                    </svg>
                    {{ $isFavorite ? __('Saved to favorites') : __('Save to favorites') }}
                </button>

                <div class="flex items-center gap-2">
                    <button type="button" class="js-share-news inline-flex items-center px-4 py-2 rounded-full border border-gray-200 text-sm font-medium text-gray-600 hover:text-blue-500"
                        data-share-url="{{ $articleUrl }}" data-share-title="{{ $news->title }}">
                        <svg class="h-5 w-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M4 12v.01M12 4h.01M12 20h.01M19.07 4.93l-7.07 7.07m0 0L6.93 19.07m5.07-7.07h8" />
                        </svg>
                        {{ __('Share') }}
                    </button>
                    <a href="{{ $articleUrl }}" target="_blank" rel="noopener noreferrer"
                        class="inline-flex items-center px-4 py-2 rounded-full bg-purple-600 text-white text-sm font-medium hover:bg-purple-700">
                        {{ __('Read Original') }}
                    </a>
                </div>
            </div>
        </div>

        @if ($news->description)
            <p class="text-lg text-gray-700 leading-relaxed">
                {{ $news->description }}
            </p>
        @endif

        @if ($news->content)
            <div class="prose prose-purple max-w-none text-gray-700">
                {!! nl2br(e($news->content)) !!}
            </div>
        @endif
    </div>
</article>

@if ($relatedNews->isNotEmpty())
    <section class="mt-10">
        <h2 class="text-xl font-semibold text-gray-900 mb-4">{{ __('Related coverage') }}</h2>
        <div class="grid gap-6 grid-cols-1 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($relatedNews as $related)
                <x-news-card :news="$related" :is-favorite="false" />
            @endforeach
        </div>
    </section>
@endif

<footer class="mt-8 text-sm text-gray-500">
    {{ __('Powered by :provider', ['provider' => 'NewsAPI.org']) }}
</footer>


@props([
    'news',
    'categories' => [],
    'sources' => [],
    'search' => '',
    'activeCategory' => null,
    'selectedSource' => null,
    'favoritesOnly' => false,
    'favoriteIds' => [],
    'perPageOptions' => [12, 18, 24, 36],
    'currentPerPage' => 18,
])

<section class="space-y-6">
    <header class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">{{ __('messages.news_page.title') }}</h1>
            <p class="text-gray-500 mt-1">{{ __('messages.news_page.subtitle') }}</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('dashboard') }}"
                class="inline-flex items-center justify-center px-4 py-2 text-sm font-medium text-purple-700 bg-purple-100 rounded-lg hover:bg-purple-200 transition">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                        d="M15 19l-7-7 7-7" />
                </svg>
                {{ __('messages.news_page.back_to_dashboard') }}
            </a>
        </div>
    </header>

    <div class="bg-white rounded-xl shadow p-6 space-y-6">
        <form method="GET" action="{{ route('dashboard.news') }}"
            class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
            <div class="md:col-span-5">
                <label for="news-search" class="block text-sm font-medium text-gray-700">
                    {{ __('messages.news_page.search_label') }}
                </label>
                <div class="mt-1 relative rounded-md shadow-sm">
                    <div class="pointer-events-none absolute inset-y-0 left-0 pl-3 flex items-center">
                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M21 21l-4.35-4.35M4 11a7 7 0 1114 0 7 7 0 01-14 0z" />
                        </svg>
                    </div>
                    <input id="news-search" name="search" type="search" value="{{ $search }}" autocomplete="off"
                        class="block w-full rounded-md border-gray-300 pl-10 focus:border-purple-500 focus:ring-purple-500 sm:text-sm"
                        placeholder="{{ __('messages.news_page.search_placeholder') }}">
                </div>
            </div>

            <div class="md:col-span-3">
                <label for="news-source" class="block text-sm font-medium text-gray-700">
                    {{ __('messages.news_page.source_label') }}
                </label>
                <select id="news-source" name="source"
                    class="mt-1 block w-full rounded-md border-gray-300 focus:border-purple-500 focus:ring-purple-500 sm:text-sm">
                    <option value="">{{ __('messages.news_page.all_sources') }}</option>
                    @foreach ($sources as $source)
                        <option value="{{ $source }}" @selected($selectedSource === $source)>{{ $source }}</option>
                    @endforeach
                </select>
            </div>

            <div class="md:col-span-2">
                <label for="news-per-page" class="block text-sm font-medium text-gray-700">
                    {{ __('messages.news_page.per_page_label') }}
                </label>
                <select id="news-per-page" name="per_page"
                    class="mt-1 block w-full rounded-md border-gray-300 focus:border-purple-500 focus:ring-purple-500 sm:text-sm">
                    @foreach ($perPageOptions as $size)
                        <option value="{{ $size }}" @selected($currentPerPage == $size)>{{ $size }}</option>
                    @endforeach
                </select>
            </div>

            <div class="md:col-span-2 flex gap-3">
                <input type="hidden" name="category" value="{{ $activeCategory }}">
                <label class="inline-flex items-center text-sm font-medium text-gray-700">
                    <input type="checkbox" name="favorites" value="1" @checked($favoritesOnly)
                        class="rounded border-gray-300 text-purple-600 shadow-sm focus:border-purple-500 focus:ring-purple-500">
                    <span class="ml-2">{{ __('messages.news_page.favorites') }}</span>
                </label>
                <button type="submit"
                    class="inline-flex items-center justify-center px-4 py-2 bg-purple-600 text-white text-sm font-medium rounded-md shadow hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-purple-500">
                    {{ __('messages.news_page.apply') }}
                </button>
            </div>
        </form>

        <x-news-categories :categories="$categories" :active="$activeCategory" />

        <x-news-grid :news="$news" :favorite-ids="$favoriteIds" />
    </div>
</section>


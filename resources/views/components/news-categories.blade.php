@props([
    'categories' => [],
    'active' => null,
])

@php
    $currentQuery = request()->except(['category', 'page']);
@endphp

<div>
    <h2 class="text-sm font-semibold text-gray-500 uppercase tracking-wide mb-3">
        {{ __('messages.news_page.categories_heading') }}
    </h2>
    <div class="flex flex-wrap gap-2">
        @php
            $allQuery = array_filter($currentQuery);
            $allUrl = route('dashboard.news', $allQuery);
        @endphp
        <a href="{{ $allUrl }}"
            class="inline-flex items-center px-4 py-2 rounded-full text-sm font-medium transition {{ $active ? 'bg-gray-100 text-gray-600 hover:bg-gray-200' : 'bg-purple-600 text-white shadow' }}">
            {{ __('messages.news_page.all_categories') }}
        </a>

        @foreach ($categories as $category)
            @php
                $query = array_filter(array_merge($currentQuery, ['category' => $category]));
                $url = route('dashboard.news', $query);
                $isActive = $active === $category;
            @endphp
            <a href="{{ $url }}"
                class="inline-flex items-center px-4 py-2 rounded-full text-sm font-medium transition {{ $isActive ? 'bg-purple-600 text-white shadow' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                <span class="capitalize">{{ __($category) }}</span>
            </a>
        @endforeach
    </div>
</div>



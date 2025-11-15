@extends('layouts.app')

@section('content')
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        <nav class="flex items-center text-sm text-gray-500 space-x-2 rtl:space-x-reverse">
            <a href="{{ route('dashboard') }}" class="hover:text-purple-600">{{ __('Dashboard') }}</a>
            <span>/</span>
            <a href="{{ route('dashboard.news') }}" class="hover:text-purple-600">{{ __('Financial News') }}</a>
            <span>/</span>
            <span class="text-gray-700">{{ \Illuminate\Support\Str::limit($news->title, 60) }}</span>
        </nav>

        <x-news-detail :news="$news" :related-news="$relatedNews" :is-favorite="$isFavorite" />
        <x-news-actions-script />
    </div>
@endsection


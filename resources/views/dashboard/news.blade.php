@extends('layouts.app')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        <x-news-dashboard :news="$news" :categories="$categories" :sources="$sources" :search="$search"
            :active-category="$activeCategory" :selected-source="$selectedSource" :favorites-only="$favoritesOnly"
            :favorite-ids="$favoriteIds" :per-page-options="$perPageOptions" :current-per-page="$currentPerPage" />
        <x-news-actions-script />
    </div>
@endsection

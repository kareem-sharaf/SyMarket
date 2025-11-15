@extends('layouts.app')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="mb-6">
            <h2 class="text-3xl font-bold text-gray-900">{{ __('messages.unirate_pages.converter.title') }}</h2>
            <p class="text-sm text-gray-500 mt-1">{{ __('messages.unirate_pages.converter.subtitle') }}</p>
        </div>

        @include('unirate.partials.converter', [
            'currencies' => $currencies,
            'conversions' => $recentConversions,
            'convertRoute' => route('admin.unirate.convert'),
            'showRecent' => true,
        ])
    </div>
@endsection

@extends('layouts.app')

@section('content')
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="bg-white rounded-lg shadow-lg p-8">
            <h1 class="text-4xl font-bold text-gray-900 mb-6">{{ __('messages.pages.about.heading') }}</h1>

            <div class="prose max-w-none">
                <p class="text-lg text-gray-700 mb-4">
                    {{ __('messages.pages.about.intro') }}
                </p>

                <h2 class="text-2xl font-semibold text-gray-900 mt-8 mb-4">{{ __('messages.pages.about.features_heading') }}</h2>
                <ul class="list-disc list-inside space-y-2 text-gray-700">
                    <li>{{ __('messages.pages.about.features_list.realtime') }}</li>
                    <li>{{ __('messages.pages.about.features_list.analytics') }}</li>
                    <li>{{ __('messages.pages.about.features_list.dashboard') }}</li>
                    <li>{{ __('messages.pages.about.features_list.alerts') }}</li>
                    <li>{{ __('messages.pages.about.features_list.news') }}</li>
                </ul>

                <h2 class="text-2xl font-semibold text-gray-900 mt-8 mb-4">{{ __('messages.pages.about.technology_heading') }}</h2>
                <p class="text-gray-700">
                    {{ __('messages.pages.about.technology_description') }}
                </p>
            </div>

            <div class="mt-8">
                <a href="{{ route('contact') }}"
                    class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 inline-block">
                    {{ __('messages.pages.about.cta.contact') }}
                </a>
                <a href="{{ route('dashboard') }}"
                    class="bg-gray-600 text-white px-6 py-3 rounded-lg hover:bg-gray-700 inline-block ml-4">
                    {{ __('messages.pages.about.cta.dashboard') }}
                </a>
            </div>
        </div>
    </div>
@endsection

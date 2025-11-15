@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-3xl font-bold text-gray-900">{{ __('messages.alerts.title') }}</h2>
        <button onclick="document.getElementById('alertModal').classList.remove('hidden')" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            {{ __('messages.alerts.create') }}
        </button>
    </div>

    <!-- Create Alert Modal -->
    <div id="alertModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
            <h3 class="text-lg font-bold mb-4">{{ __('messages.alerts.create_title') }}</h3>
            <form action="{{ route('alerts.store') }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">{{ __('messages.alerts.type') }}</label>
                    <select name="type" required class="w-full border-gray-300 rounded-md">
                        <option value="currency">{{ __('messages.alerts.currency') }}</option>
                        <option value="stock">{{ __('messages.alerts.stock') }}</option>
                        <option value="crypto">{{ __('messages.alerts.crypto') }}</option>
                    </select>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">{{ __('messages.alerts.symbol') }}</label>
                    <input type="text" name="symbol" required class="w-full border-gray-300 rounded-md" placeholder="{{ __('messages.alerts.placeholder_symbol') }}">
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">{{ __('messages.alerts.target_value') }}</label>
                    <input type="number" step="0.01" name="target_value" required class="w-full border-gray-300 rounded-md" placeholder="{{ __('messages.alerts.placeholder_target') }}">
                </div>
                <div class="flex justify-end space-x-2">
                    <button type="button" onclick="document.getElementById('alertModal').classList.add('hidden')" class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400">{{ __('messages.forms.cancel') }}</button>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">{{ __('messages.forms.create') }}</button>
                </div>
            </form>
        </div>
    </div>

    <div class="bg-white shadow overflow-hidden sm:rounded-md">
        <ul class="divide-y divide-gray-200">
            @forelse($alerts as $alert)
            <li class="p-6">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-lg font-semibold">{{ strtoupper($alert->type) }} - {{ $alert->symbol }}</p>
                        <p class="text-sm text-gray-500">{{ __('messages.alerts.target_value') }}: ${{ number_format($alert->target_value, 2) }}</p>
                        @if($alert->notified_at)
                        <p class="text-sm text-green-600">{{ __('messages.alerts.notified') }}: {{ $alert->notified_at->diffForHumans() }}</p>
                        @else
                        <p class="text-sm text-yellow-600">{{ __('messages.alerts.pending') }}</p>
                        @endif
                    </div>
                    <form action="{{ route('alerts.destroy', $alert) }}" method="POST" onsubmit="return confirm('{{ __('messages.general.confirm_delete') }}');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 hover:text-red-800">{{ __('messages.forms.delete') }}</button>
                    </form>
                </div>
            </li>
            @empty
            <li class="p-6 text-center text-gray-500">{{ __('messages.alerts.no_alerts') }}</li>
            @endforelse
        </ul>
    </div>
</div>
@endsection


@extends('layouts.app')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-3xl font-bold text-gray-900 mb-6">All Alerts</h2>

        <div class="bg-white shadow overflow-hidden sm:rounded-md">
            <ul class="divide-y divide-gray-200">
                @forelse($alerts as $alert)
                    <li class="p-6">
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="text-lg font-semibold">{{ strtoupper($alert->type) }} - {{ $alert->symbol }}</p>
                                <p class="text-sm text-gray-500">User: {{ $alert->user->name }}</p>
                                <p class="text-sm text-gray-500">Target: ${{ number_format($alert->target_value, 2) }}</p>
                                @if ($alert->notified_at)
                                    <p class="text-sm text-green-600">Notified: {{ $alert->notified_at->diffForHumans() }}
                                    </p>
                                @else
                                    <p class="text-sm text-yellow-600">Pending</p>
                                @endif
                            </div>
                            <p class="text-sm text-gray-400">{{ $alert->created_at->diffForHumans() }}</p>
                        </div>
                    </li>
                @empty
                    <li class="p-6 text-center text-gray-500">No alerts found.</li>
                @endforelse
            </ul>
        </div>

        <div class="mt-4">
            {{ $alerts->links() }}
        </div>
    </div>
@endsection

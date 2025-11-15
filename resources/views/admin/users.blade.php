@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <h2 class="text-3xl font-bold text-gray-900 mb-6">All Users</h2>

    <div class="bg-white shadow overflow-hidden sm:rounded-md">
        <ul class="divide-y divide-gray-200">
            @forelse($users as $user)
            <li class="p-6">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-lg font-semibold">{{ $user->name }}</p>
                        <p class="text-sm text-gray-500">{{ $user->email }}</p>
                        <p class="text-sm text-gray-400">Alerts: {{ $user->alerts_count }}</p>
                    </div>
                    <p class="text-sm text-gray-400">{{ $user->created_at->diffForHumans() }}</p>
                </div>
            </li>
            @empty
            <li class="p-6 text-center text-gray-500">No users found.</li>
            @endforelse
        </ul>
    </div>

    <div class="mt-4">
        {{ $users->links() }}
    </div>
</div>
@endsection


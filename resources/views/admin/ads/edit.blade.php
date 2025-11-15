@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="mb-6">
        <h2 class="text-3xl font-bold text-gray-900">Edit Ad</h2>
        <p class="text-sm text-gray-500 mt-1">Update advertisement information</p>
    </div>

    <div class="bg-white shadow-lg rounded-lg p-6">
        <form action="{{ route('admin.ads.update', $ad) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="mb-4">
                <label for="title" class="block text-sm font-medium text-gray-700 mb-2">Title *</label>
                <input type="text" name="title" id="title" required value="{{ old('title', $ad->title) }}" 
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
            </div>

            <div class="mb-4">
                <label for="code" class="block text-sm font-medium text-gray-700 mb-2">Ad Code (HTML/JS) *</label>
                <textarea name="code" id="code" required rows="8" 
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 font-mono text-sm">{{ old('code', $ad->code) }}</textarea>
            </div>

            <div class="mb-4">
                <label for="position" class="block text-sm font-medium text-gray-700 mb-2">Position *</label>
                <select name="position" id="position" required 
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    <option value="sidebar" {{ old('position', $ad->position) === 'sidebar' ? 'selected' : '' }}>Sidebar</option>
                    <option value="header" {{ old('position', $ad->position) === 'header' ? 'selected' : '' }}>Header</option>
                    <option value="footer" {{ old('position', $ad->position) === 'footer' ? 'selected' : '' }}>Footer</option>
                </select>
            </div>

            <div class="mb-4">
                <label for="priority" class="block text-sm font-medium text-gray-700 mb-2">Priority</label>
                <input type="number" name="priority" id="priority" value="{{ old('priority', $ad->priority) }}" min="0" 
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
            </div>

            <div class="mb-4">
                <label class="flex items-center space-x-2">
                    <input type="checkbox" name="active" value="1" {{ old('active', $ad->active) ? 'checked' : '' }} class="rounded">
                    <span class="text-sm text-gray-700">Active</span>
                </label>
            </div>

            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label for="starts_at" class="block text-sm font-medium text-gray-700 mb-2">Start Date</label>
                    <input type="datetime-local" name="starts_at" id="starts_at" value="{{ old('starts_at', $ad->starts_at ? $ad->starts_at->format('Y-m-d\TH:i') : '') }}" 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label for="ends_at" class="block text-sm font-medium text-gray-700 mb-2">End Date</label>
                    <input type="datetime-local" name="ends_at" id="ends_at" value="{{ old('ends_at', $ad->ends_at ? $ad->ends_at->format('Y-m-d\TH:i') : '') }}" 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>
            </div>

            <div class="flex justify-end space-x-2">
                <a href="{{ route('admin.ads') }}" class="px-6 py-2 bg-gray-300 rounded-lg hover:bg-gray-400">Cancel</a>
                <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Update Ad</button>
            </div>
        </form>
    </div>
</div>
@endsection


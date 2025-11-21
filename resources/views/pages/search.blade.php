@extends('layouts.app')

@section('title', 'Search Results')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-2xl font-bold mb-4">Search Results</h1>
    <p class="text-gray-600 mb-6">Found {{ $results->total() }} results for {{ $query }}</p>

    <!-- Filters and Sorting -->
    <div class="flex items-center justify-between mb-6">
        <div class="flex items-center gap-4">
            <button class="flex items-center gap-2 px-4 py-2 border rounded-md text-gray-700 hover:bg-gray-100">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                </svg>
                Sort by:
            </button>
            <div class="flex gap-2">
                <button class="px-4 py-2 rounded-md bg-black text-white">Relevance</button>
                <button class="px-4 py-2 rounded-md border text-gray-700 hover:bg-gray-100">Recent</button>
                <button class="px-4 py-2 rounded-md border text-gray-700 hover:bg-gray-100">Popular</button>
            </div>
        </div>
    </div>

    <!-- Tabs -->
    <div class="flex gap-4 border-b mb-6">
        <button class="px-4 py-2 text-gray-700 border-b-2 border-black">Articles ({{ $results->total() }})</button>
        <button class="px-4 py-2 text-gray-700 border-b-2">Users (0)</button>
        <button class="px-4 py-2 text-gray-700 border-b-2">Comments (0)</button>
    </div>

    <!-- Search Results -->
    @if ($results->isEmpty())
        <div class="text-center py-12 text-gray-500">
            <p>No articles found matching your search.</p>
        </div>
    @else
        <ul class="space-y-4">
            @foreach ($results as $article)
                <x-news-card-compact :article="$article" :currentUser="Auth::user()" />
            @endforeach
        </ul>

        <div class="mt-6">
            {{ $results->links() }}
        </div>
    @endif
</div>
@endsection
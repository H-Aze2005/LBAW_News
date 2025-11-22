@extends('layouts.app')

@section('title', 'Search Results')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-2xl font-bold mb-4">Search Results</h1>
    <p class="text-gray-600 mb-6">Found results for {{ $query }}</p>

    <!-- Filters and Sorting (only for articles) -->
    @if($tab === 'articles')
    <div class="flex items-center justify-between mb-6">
        <div class="flex items-center gap-4">
            <div class="flex items-center gap-2 px-4 py-2 border rounded-md text-gray-700">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                </svg>
                Sort by:
            </div>
            <div id="filter-buttons" class="flex gap-2" data-active-filter="{{ $sort ?? 'relevance' }}">
                <a href="{{ route('search.index', ['q' => $query, 'tab' => 'articles', 'sort' => 'relevance']) }}" 
                   class="filter-btn px-4 py-2 rounded-md border text-gray-700 hover:bg-gray-100"
                   data-filter="relevance">
                    Relevance
                </a>
                <a href="{{ route('search.index', ['q' => $query, 'tab' => 'articles', 'sort' => 'recent']) }}" 
                   class="filter-btn px-4 py-2 rounded-md border text-gray-700 hover:bg-gray-100"
                   data-filter="recent">
                    Recent
                </a>
                <a href="{{ route('search.index', ['q' => $query, 'tab' => 'articles', 'sort' => 'popular']) }}" 
                   class="filter-btn px-4 py-2 rounded-md border text-gray-700 hover:bg-gray-100"
                   data-filter="popular">
                    Popular
                </a>
            </div>
        </div>
    </div>
    @endif

    <!-- Tabs -->
    <div class="flex gap-4 border-b mb-6">
        <a href="{{ route('search.index', ['q' => $query, 'tab' => 'articles', 'sort' => $sort ?? 'relevance']) }}" 
           class="px-4 py-2 text-gray-700 border-b-2 {{ $tab === 'articles' ? 'border-black' : '' }}">
            Articles ({{ $counts['articles'] }})
        </a>
        <a href="{{ route('search.index', ['q' => $query, 'tab' => 'users']) }}" 
           class="px-4 py-2 text-gray-700 border-b-2 {{ $tab === 'users' ? 'border-black' : '' }}">
            Users ({{ $counts['users'] }})
        </a>
        <a href="{{ route('search.index', ['q' => $query, 'tab' => 'comments']) }}" 
           class="px-4 py-2 text-gray-700 border-b-2 {{ $tab === 'comments' ? 'border-black' : '' }}">
            Comments ({{ $counts['comments'] }})
        </a>
    </div>

    <!-- Search Results -->
    @if ($results->isEmpty())
        <div class="text-center py-12 text-gray-500">
            <p>No results found for "{{ $query }}" in {{ ucfirst($tab) }}.</p>
        </div>
    @else
        <ul class="space-y-4">
            @if($tab === 'articles')
                @foreach ($results as $article)
                    <x-news-card-compact :article="$article" :currentUser="Auth::user()" />
                @endforeach
            @elseif($tab === 'users')
                {{-- ...existing user results code... --}}
            @elseif($tab === 'comments')
                {{-- ...existing comment results code... --}}
            @endif
        </ul>

        <div class="mt-6">
            {{ $results->links() }}
        </div>
    @endif
</div>
@endsection
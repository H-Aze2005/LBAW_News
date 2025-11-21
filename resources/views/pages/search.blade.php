@extends('layouts.app')

@section('title', 'Search Results')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-2xl font-bold mb-4">Search Results</h1>
    <p class="text-gray-600 mb-6">Found results for "{{ $query }}"</p>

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
            <div class="flex gap-2">
                <button class="px-4 py-2 rounded-md bg-black text-white">Relevance</button>
                <button class="px-4 py-2 rounded-md border text-gray-700 hover:bg-gray-100">Recent</button>
                <button class="px-4 py-2 rounded-md border text-gray-700 hover:bg-gray-100">Popular</button>
            </div>
        </div>
    </div>
    @endif

    <!-- Tabs -->
    <div class="flex gap-4 border-b mb-6">
        <a href="{{ route('search.index', ['q' => $query, 'tab' => 'articles']) }}" 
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
                @foreach ($results as $user)
                    <li class="border rounded-lg p-4 hover:shadow-md transition">
                        <div class="flex items-center gap-4">
                            <img src="{{ $user->profileImage ? asset('storage/' . $user->profileImage->file_path) : asset('default-avatar.png') }}" 
                                 alt="{{ $user->name }}"
                                 class="w-16 h-16 rounded-full object-cover">
                            <div>
                                <a href="{{ route('users.show', $user->id) }}" class="text-lg font-semibold text-blue-600 hover:underline">
                                    {{ $user->name }} (@{{ $user->username }})
                                </a>
                                <p class="text-sm text-gray-600">{{ Str::limit($user->bio, 100) }}</p>
                                <p class="text-xs text-gray-500">Reputation: {{ $user->reputation }}</p>
                            </div>
                        </div>
                    </li>
                @endforeach
            @elseif($tab === 'comments')
                @foreach ($results as $comment)
                    <li class="border rounded-lg p-4 hover:shadow-md transition">
                        <p class="text-gray-700 mb-2">{{ $comment->content }}</p>
                        <p class="text-sm text-gray-500">
                            By <a href="{{ route('users.show', $comment->user->id) }}" class="text-blue-600 hover:underline">
                                {{ $comment->user->name }}
                            </a> on 
                            <a href="{{ route('articles.show', $comment->article->id) }}" class="text-blue-600 hover:underline">
                                {{ $comment->article->title }}
                            </a>
                        </p>
                    </li>
                @endforeach
            @endif
        </ul>

        <div class="mt-6">
            {{ $results->links() }}
        </div>
    @endif
</div>
@endsection
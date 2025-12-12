@extends('layouts.app')

@section('content')
<div class="home-page">
    <section class="mx-4 sm:mx-6 lg:mx-8">
        {{-- Header --}}
        <div class="flex gap-4 border-b mb-6 justify-between items-center">
            <div class="mb-6 mt-6">
                <h1 class="text-2xl font-bold">News Feed</h1>
            </div>    
            <!-- View Toggle -->
            <div class="flex gap-2 border rounded-md p-1">
                <button id="compact-view-btn" 
                        class="p-2 rounded bg-gray-200 hover:bg-gray-100"
                        title="Compact View">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
                <button id="full-view-btn" 
                        class="p-2 rounded hover:bg-gray-100"
                        title="Full View">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                    </svg>
                </button>
            </div>                    
        </div>

        {{-- Content Section --}}
        <div class="grid grid-cols-4 gap-4">
            <div class="col-span-1 pr-4 border-r border-gray-300">
            <!-- Left column (1/4 width) -->
                {{-- Tag Filter --}}
                <div class="mb-6">
                    <h3 class="font-semibold mb-3">Filter by Tag</h3>
                    <div class="flex flex-col gap-2">
                        <a href="{{ route('home', ['type' => $type ?? 'recent']) }}" 
                        class="px-4 py-2 rounded-xl text-sm font-medium {{ !request('tag') ? 'bg-black text-white' : 'bg-gray-200 text-black' }}">
                            All
                        </a>
                        @foreach($allTags ?? [] as $tag)
                            <a href="{{ route('home', ['type' => $type ?? 'recent', 'tag' => $tag]) }}" 
                            class="px-4 py-2 rounded-xl text-sm font-medium {{ request('tag') === $tag ? 'bg-black text-white' : 'bg-gray-200 text-black' }}">
                                {{ $tag }}
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>  
            <div class="col-span-3">
            <!-- Right column (3/4 width) -->
                {{-- News List --}}
                <div class="space-y-4 ">
                @forelse($filteredArticles ?? [] as $article)
                    <ul>
                        <li class="compact-view">
                            <x-news-card-compact :article="$article" :currentUser="Auth::user()" />
                        </li>
                        <li class="full-view hidden">
                            <x-news-card :article="$article" :currentUser="Auth::user()" />
                        </li>                
                    </ul>
                @empty
                    <div class="text-center py-12 text-gray-500">
                        <p>No news articles found for this tag.</p>
                    </div>
                @endforelse
                </div>           
            </div>
        </div>
    </section>
</div>
@endsection
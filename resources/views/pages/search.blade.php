@extends('layouts.app')

@section('title', 'Search Results')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-2xl font-bold mb-4">Search Results</h1>
    <p class="text-gray-600 mb-6">Found results for {{ $query }}</p>

    <div class="grid grid-cols-1 lg:grid-cols-5 gap-4">
        {{-- Filter Sidebar (Left Column - Toggleable on mobile/tablet, always visible on large screens) --}}
        @if($tab === 'articles')
            {{-- Desktop Sidebar --}}
            <aside class="hidden lg:block lg:col-span-1 sticky top-4 self-start max-h-[calc(100vh-8rem)] overflow-y-auto">
                <x-search-filters 
                    :facets="$facets" 
                    :filters="$filters" 
                    :query="$query" 
                    :tab="$tab" 
                    :sort="$sort" 
                />
            </aside>

            {{-- Mobile/Tablet Sidebar Overlay --}}
            <div id="filter-sidebar-overlay" class="lg:hidden fixed inset-0 bg-black bg-opacity-50 z-40 hidden">
                <div id="filter-sidebar-drawer" class="fixed left-0 top-0 bottom-0 w-80 bg-white shadow-lg transform -translate-x-full transition-transform duration-300 overflow-y-auto">
                    <div class="p-4 border-b flex justify-between items-center sticky top-0 bg-white z-10">
                        <h3 class="font-semibold text-lg">Filters</h3>
                        <button id="close-filter-sidebar" class="text-gray-500 hover:text-gray-700">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                    <div class="p-4">
                        <x-search-filters 
                            :facets="$facets" 
                            :filters="$filters" 
                            :query="$query" 
                            :tab="$tab" 
                            :sort="$sort" 
                        />
                    </div>
                </div>
            </div>
        @endif
        
        {{-- Main Content (Center Column - Full width on mobile, 3/5 on large screens) --}}
        <div class="col-span-1 {{ $tab === 'articles' ? 'lg:col-span-3' : 'lg:col-span-4' }}">
            {{-- Active Filters Display --}}
            @if($tab === 'articles' && array_filter($filters))
                <div class="mb-4 flex flex-wrap gap-2">
                    <span class="text-sm text-gray-600">Active filters:</span>
                    
                    {{-- Tag filters --}}
                    @if(isset($facets['tags']) && !empty($filters['tags']))
                        @foreach($filters['tags'] ?? [] as $tagId)
                            @php $tag = $facets['tags']->firstWhere('id', $tagId); @endphp
                            @if($tag)
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm bg-orange-100 text-orange-800">
                                    {{ $tag->name }}
                                    @php
                                        $newParams = request()->all();
                                        $newParams['tags'] = array_diff($filters['tags'], [$tagId]);
                                        if (empty($newParams['tags'])) unset($newParams['tags']);
                                    @endphp
                                    <a href="{{ route('search.index', $newParams) }}" 
                                       class="ml-2 hover:text-orange-900">×</a>
                                </span>
                            @endif
                        @endforeach
                    @endif

                    {{-- Author filter --}}
                    @if(!empty($filters['author']) && isset($facets['authors']))
                        @php 
                            $author = $facets['authors']->firstWhere('id', $filters['author']); 
                            $newParams = request()->all();
                            unset($newParams['author']);
                        @endphp
                        @if($author)
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm bg-blue-100 text-blue-800">
                                Author: {{ $author->name }}
                                <a href="{{ route('search.index', $newParams) }}" 
                                   class="ml-2 hover:text-blue-900">×</a>
                            </span>
                        @endif
                    @endif

                    {{-- Date range filter --}}
                    @if(!empty($filters['date_range']))
                        @php 
                            $newParams = request()->all();
                            unset($newParams['date_range']);
                        @endphp
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm bg-green-100 text-green-800">
                            Date: {{ ucfirst($filters['date_range']) }}
                            <a href="{{ route('search.index', $newParams) }}" 
                               class="ml-2 hover:text-green-900">×</a>
                        </span>
                    @endif

                    {{-- Custom date range --}}
                    @if(!empty($filters['date_from']) || !empty($filters['date_to']))
                        @php 
                            $newParams = request()->all();
                            unset($newParams['date_from'], $newParams['date_to']);
                        @endphp
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm bg-green-100 text-green-800">
                            Date: {{ $filters['date_from'] ?? '...' }} to {{ $filters['date_to'] ?? '...' }}
                            <a href="{{ route('search.index', $newParams) }}" 
                               class="ml-2 hover:text-green-900">×</a>
                        </span>
                    @endif

                    {{-- View range filter --}}
                    @if(!empty($filters['view_range']))
                        @php 
                            $newParams = request()->all();
                            unset($newParams['view_range']);
                        @endphp
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm bg-purple-100 text-purple-800">
                            Views: {{ $filters['view_range'] }}
                            <a href="{{ route('search.index', $newParams) }}" 
                               class="ml-2 hover:text-purple-900">×</a>
                        </span>
                    @endif

                    {{-- Has images filter --}}
                    @if(!empty($filters['has_images']))
                        @php 
                            $newParams = request()->all();
                            unset($newParams['has_images']);
                        @endphp
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm bg-pink-100 text-pink-800">
                            Has Images
                            <a href="{{ route('search.index', $newParams) }}" 
                               class="ml-2 hover:text-pink-900">×</a>
                        </span>
                    @endif
                </div>
            @endif

            <!-- Filters and Sorting (only for articles) -->
            @if($tab === 'articles')
            <div class="mb-6">
                {{-- Mobile/Tablet Filter Toggle Button --}}
                <div class="lg:hidden mb-4">
                    <button id="mobile-filter-toggle" 
                            class="w-full px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                        </svg>
                        Filters
                        @if(count(array_filter($filters)) > 0)
                            <span class="ml-2 px-2 py-0.5 bg-orange-500 text-white text-xs rounded-full">
                                {{ count(array_filter($filters)) }}
                            </span>
                        @endif
                    </button>
                </div>

                {{-- Mobile/Tablet Sort Dropdown --}}
                <div class="md:hidden mb-4">
                    <label for="mobile-sort" class="block text-sm font-medium text-gray-700 mb-2">Sort by:</label>
                    <select id="mobile-sort" 
                            class="w-full px-4 py-2 border rounded-md text-gray-700"
                            onchange="window.location.href = this.value">
                        @php
                            $sortParams = array_merge(request()->all(), ['sort' => 'trending']);
                            $sortParamsRecent = array_merge(request()->all(), ['sort' => 'recent']);
                            $sortParamsPopular = array_merge(request()->all(), ['sort' => 'popular']);
                        @endphp
                        <option value="{{ route('search.index', $sortParams) }}" {{ ($sort ?? 'trending') === 'trending' ? 'selected' : '' }}>Trending</option>
                        <option value="{{ route('search.index', $sortParamsRecent) }}" {{ $sort === 'recent' ? 'selected' : '' }}>Recent</option>
                        <option value="{{ route('search.index', $sortParamsPopular) }}" {{ $sort === 'popular' ? 'selected' : '' }}>Popular</option>
                    </select>
                </div>

                {{-- Desktop Sort Buttons --}}
                <div class="hidden md:flex items-center gap-4">
                    <div class="flex items-center gap-2 px-4 py-2 border rounded-md text-gray-700">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                        </svg>
                        Sort by:
                    </div>
                    <div id="filter-buttons" class="flex gap-2" data-active-filter="{{ $sort ?? 'trending' }}">
                        @php
                            $sortParams = array_merge(request()->all(), ['sort' => 'trending']);
                            $sortParamsRecent = array_merge(request()->all(), ['sort' => 'recent']);
                            $sortParamsPopular = array_merge(request()->all(), ['sort' => 'popular']);
                        @endphp
                        
                        <a href="{{ route('search.index', $sortParams) }}" 
                        class="filter-btn px-4 py-2 rounded-md border text-gray-700 hover:bg-gray-100"
                        data-filter="trending">
                            Trending
                        </a>
                        <a href="{{ route('search.index', $sortParamsRecent) }}" 
                        class="filter-btn px-4 py-2 rounded-md border text-gray-700 hover:bg-gray-100"
                        data-filter="recent">
                            Recent
                        </a>
                        <a href="{{ route('search.index', $sortParamsPopular) }}" 
                        class="filter-btn px-4 py-2 rounded-md border text-gray-700 hover:bg-gray-100"
                        data-filter="popular">
                            Popular
                        </a>
                    </div>
                </div>
            </div>
            @endif

            <!-- Tabs -->
            <div class="flex flex-col sm:flex-row gap-2 sm:gap-4 border-b mb-6 sm:justify-between sm:items-center">
                <div class="flex flex-wrap gap-2 sm:gap-4 overflow-x-auto">
                    <a href="{{ route('search.index', ['q' => $query, 'tab' => 'articles', 'sort' => $sort ?? 'trending']) }}" 
                    class="px-3 sm:px-4 py-2 text-sm sm:text-base text-gray-700 border-b-2 whitespace-nowrap {{ $tab === 'articles' ? 'border-black' : 'border-transparent' }}">
                        Articles ({{ $counts['articles'] }})
                    </a>
                    <a href="{{ route('search.index', ['q' => $query, 'tab' => 'users']) }}" 
                    class="px-3 sm:px-4 py-2 text-sm sm:text-base text-gray-700 border-b-2 whitespace-nowrap {{ $tab === 'users' ? 'border-black' : 'border-transparent' }}">
                        Users ({{ $counts['users'] }})
                    </a>
                    <a href="{{ route('search.index', ['q' => $query, 'tab' => 'comments']) }}" 
                    class="px-3 sm:px-4 py-2 text-sm sm:text-base text-gray-700 border-b-2 whitespace-nowrap {{ $tab === 'comments' ? 'border-black' : 'border-transparent' }}">
                        Comments ({{ $counts['comments'] }})
                    </a>
                </div>

                <!-- View Toggle (Hidden on mobile) -->
                <div class="hidden sm:flex gap-2 border rounded-md p-1 flex-shrink-0">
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

            <!-- Search Results -->
            @if ($results->isEmpty())
                <div class="grid place-items-center py-12">
                    <div class="text-center p-14 w-full group transition duration-500 hover:duration-200">
                        <div class="flex justify-center isolate">
                            @if($tab === 'articles')
                                <div class="size-12 bg-white grid place-items-center ring-1 ring-black/[0.08] rounded-xl relative left-2.5 top-1.5 -rotate-6 shadow-lg group-hover:-translate-x-5 group-hover:-rotate-12 group-hover:-translate-y-0.5 transition duration-500 group-hover:duration-200">
                                    <svg class="w-6 h-6" fill="none" stroke="#666666" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                    </svg>
                                </div>
                                <div class="size-12 bg-white grid place-items-center ring-1 ring-black/[0.08] rounded-xl z-10 shadow-lg group-hover:-translate-y-0.5 transition duration-500 group-hover:duration-200">
                                    <svg class="w-6 h-6" fill="none" stroke="#666666" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                    </svg>
                                </div>
                                <div class="size-12 bg-white grid place-items-center ring-1 ring-black/[0.08] rounded-xl relative right-2.5 top-1.5 rotate-6 shadow-lg group-hover:translate-x-5 group-hover:rotate-12 group-hover:-translate-y-0.5 transition duration-500 group-hover:duration-200">
                                    <svg class="w-6 h-6" fill="none" stroke="#666666" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                                    </svg>
                                </div>
                            @elseif($tab === 'users')
                                <div class="size-12 bg-white grid place-items-center ring-1 ring-black/[0.08] rounded-xl relative left-2.5 top-1.5 -rotate-6 shadow-lg group-hover:-translate-x-5 group-hover:-rotate-12 group-hover:-translate-y-0.5 transition duration-500 group-hover:duration-200">
                                    <svg class="w-6 h-6" fill="none" stroke="#666666" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                </div>
                                <div class="size-12 bg-white grid place-items-center ring-1 ring-black/[0.08] rounded-xl z-10 shadow-lg group-hover:-translate-y-0.5 transition duration-500 group-hover:duration-200">
                                    <svg class="w-6 h-6" fill="none" stroke="#666666" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                    </svg>
                                </div>
                                <div class="size-12 bg-white grid place-items-center ring-1 ring-black/[0.08] rounded-xl relative right-2.5 top-1.5 rotate-6 shadow-lg group-hover:translate-x-5 group-hover:rotate-12 group-hover:-translate-y-0.5 transition duration-500 group-hover:duration-200">
                                    <svg class="w-6 h-6" fill="none" stroke="#666666" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                    </svg>
                                </div>
                            @else
                                <div class="size-12 bg-white grid place-items-center ring-1 ring-black/[0.08] rounded-xl relative left-2.5 top-1.5 -rotate-6 shadow-lg group-hover:-translate-x-5 group-hover:-rotate-12 group-hover:-translate-y-0.5 transition duration-500 group-hover:duration-200">
                                    <svg class="w-6 h-6" fill="none" stroke="#666666" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                                    </svg>
                                </div>
                                <div class="size-12 bg-white grid place-items-center ring-1 ring-black/[0.08] rounded-xl z-10 shadow-lg group-hover:-translate-y-0.5 transition duration-500 group-hover:duration-200">
                                    <svg class="w-6 h-6" fill="none" stroke="#666666" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                    </svg>
                                </div>
                                <div class="size-12 bg-white grid place-items-center ring-1 ring-black/[0.08] rounded-xl relative right-2.5 top-1.5 rotate-6 shadow-lg group-hover:translate-x-5 group-hover:rotate-12 group-hover:-translate-y-0.5 transition duration-500 group-hover:duration-200">
                                    <svg class="w-6 h-6" fill="none" stroke="#666666" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z" />
                                    </svg>
                                </div>
                            @endif
                        </div>
                        <h2 class="text-base text-gray-900 font-medium mt-6">No {{ ucfirst($tab) }} Found</h2>
                        <p class="text-sm text-gray-600 mt-1">
                            No results found for "{{ $query }}" in {{ ucfirst($tab) }}.<br />
                            Try adjusting your search or filters.
                        </p>
                        @if($tab === 'articles' && array_filter($filters))
                            @php
                                $clearParams = ['q' => $query, 'tab' => $tab, 'sort' => $sort ?? 'trending'];
                            @endphp
                            <a href="{{ route('search.index', $clearParams) }}" 
                               class="inline-block text-gray-900 font-medium rounded-lg bg-white px-4 py-2.5 mt-4 shadow ring-1 ring-black/[0.08] hover:bg-gray-200 transition active:shadow-none">
                                Clear All Filters
                            </a>
                        @endif
                    </div>
                </div>
            @else
                <ul id="results-container" class="space-y-4 pl-4 pr-4 border-l border-r border-gray-30">
                    @if($tab === 'articles')
                        @foreach ($results as $article)
                            <li class="compact-view">
                                <x-news-card-compact :article="$article" :currentUser="Auth::user()" />
                            </li>
                            <li class="full-view hidden">
                                <x-news-card :article="$article" :currentUser="Auth::user()" />
                            </li>
                        @endforeach
                    @elseif($tab === 'users')
                        @foreach ($results as $user)
                            <li class="border rounded-lg p-4 hover:shadow-md transition">
                                <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4">
                                    <img src="{{ $user->profileImage ? asset($user->profileImage->file_path) : asset('fallback.jpg') }}"
                                        alt="{{ $user->name }}"
                                        class="w-16 h-16 rounded-full object-cover flex-shrink-0">
                                    <div class="flex-1 min-w-0">
                                        <h3 class="font-semibold text-lg truncate">{{ $user->name }}</h3>
                                        <p class="text-gray-600 truncate">&commat;{{ $user->username }}</p>
                                        @if($user->bio)
                                            <p class="text-gray-700 mt-2 line-clamp-2">{{ Str::limit($user->bio, 100) }}</p>
                                        @endif
                                    </div>
                                    <a href="{{ route('users.show', $user->id) }}" 
                                       class="w-full sm:w-auto px-4 py-2 bg-orange-500 text-white rounded-md hover:bg-orange-600 transition text-center flex-shrink-0">
                                        View Profile
                                    </a>
                                </div>
                            </li>
                        @endforeach
                    @elseif($tab === 'comments')
                        @foreach ($results as $comment)
                            <li class="border rounded-lg p-4 hover:shadow-md transition">
                                <div class="flex gap-3 sm:gap-4">
                                    <img src="{{ $comment->user->profileImage ? asset($comment->user->profileImage->file_path) : asset('fallback.jpg') }}"
                                        alt="{{ $comment->user->name }}"
                                        class="w-10 h-10 rounded-full object-cover flex-shrink-0">
                                    <div class="flex-1 min-w-0">
                                        <div class="flex flex-col sm:flex-row sm:items-center gap-1 sm:gap-2 mb-2">
                                            <span class="font-semibold truncate">{{ $comment->user->name }}</span>
                                            <span class="text-gray-500 text-sm hidden sm:inline">on</span>
                                            <a href="{{ route('articles.show', $comment->article->id) }}" 
                                               class="text-orange-500 hover:underline truncate">
                                                {{ $comment->article->title }}
                                            </a>
                                        </div>
                                        <p class="text-gray-700 break-words">{{ $comment->content }}</p>
                                        <span class="text-gray-500 text-sm mt-2 inline-block">{{ $comment->created_at->diffForHumans() }}</span>
                                    </div>
                                </div>
                            </li>
                        @endforeach
                    @endif
                </ul>

                <!-- Pagination -->
                <div class="mt-6">
                    {{ $results->links() }}
                </div>
            @endif
        </div>

        {{-- Right Column (Hidden on mobile/tablet, 1/5 on large screens) --}}
        <div class="hidden lg:block lg:col-span-1 sticky top-4 self-start max-h-[calc(100vh-8rem)] overflow-y-auto">
            {{-- Recent Articles --}}
            @auth
            @if(isset($recentArticles) && !empty($recentArticles) && count($recentArticles) > 0)
            <div class="mb-6 pb-6 border-b border-gray-200">
                <h3 class="font-semibold mb-3 text-sm text-gray-600 uppercase">Recently Viewed Articles</h3>
                <div class="flex flex-col gap-3">
                    @foreach($recentArticles as $recentArticle)
                        <a href="{{ route('articles.show', $recentArticle->id) }}" 
                           class="block p-3 rounded-lg hover:bg-gray-50 transition">
                            <h4 class="font-medium text-sm line-clamp-2 mb-1">{{ $recentArticle->title }}</h4>
                            <p class="text-xs text-gray-500">by {{ $recentArticle->author->name }}</p>
                        </a>
                    @endforeach
                </div>
            </div>
            @endif

            {{-- Recent Profiles --}}
            @if(isset($recentProfiles) && !empty($recentProfiles) && count($recentProfiles) > 0)
            <div class="mb-6">
                <h3 class="font-semibold mb-3 text-sm text-gray-600 uppercase">Recently Viewed Profiles</h3>
                <div class="flex flex-col gap-3">
                    @foreach($recentProfiles as $recentProfile)
                        <a href="{{ route('users.show', $recentProfile->id) }}" 
                           class="flex items-center gap-3 p-2 rounded-lg hover:bg-gray-50 transition">
                            <img src="{{ $recentProfile->profileImage ? asset($recentProfile->profileImage->file_path) : asset('img/default_profile.png') }}" 
                                 alt="{{ $recentProfile->name }}"
                                 class="w-10 h-10 rounded-full object-cover flex-shrink-0">
                            <div class="flex-1 min-w-0">
                                <p class="font-medium text-sm truncate">{{ $recentProfile->name }}</p>
                                <p class="text-xs text-gray-500 truncate">&#64{{ $recentProfile->username }}</p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
            @endif
            @endauth
        </div>
    </div>
</div>
@endsection
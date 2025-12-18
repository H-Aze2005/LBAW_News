@extends('layouts.app')

@section('content')
<div class="home-page">
    <section class="mx-4 sm:mx-6 lg:mx-8">
        {{-- Header --}}
        <div class="flex gap-4 border-b mb-6 justify-between items-center">
            <div class="mb-6 mt-6 flex-1 min-w-0">
                <h1 id="typing-text" class="overflow-hidden border-r-4 border-r-white pr-5 text-xl sm:text-2xl md:text-3xl lg:text-4xl xl:text-5xl font-bold min-h-[1.75rem] sm:min-h-[2rem] md:min-h-[2.5rem] lg:min-h-[3rem] xl:min-h-[3.75rem] bg-gradient-to-l from-[#FFBC0A] via-[#FCB30B] via-[#F2900E] to-[#EC7D10] bg-clip-text text-transparent whitespace-normal sm:whitespace-nowrap break-words">
                </h1>
            </div>    
            <div class="flex items-center gap-2 flex-shrink-0">
                <!-- View Toggle -->
                <div class="flex gap-1 sm:gap-2 border rounded-md p-1">
                    <button id="compact-view-btn" 
                            class="p-1.5 sm:p-2 rounded bg-gray-200 hover:bg-gray-100"
                            title="Compact View">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                    <button id="full-view-btn" 
                            class="p-1.5 sm:p-2 rounded hover:bg-gray-100"
                            title="Full View">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                        </svg>
                    </button>
                </div>
                <!-- Mobile Sidebar Toggle - Only visible on small screens -->
                <div class="md:hidden flex gap-1 sm:gap-2 border rounded-md p-1">
                    <button id="mobile-sidebar-btn" 
                            class="p-1.5 sm:p-2 rounded hover:bg-gray-100"
                            title="Open Sidebar">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                        </svg>
                    </button>                
                </div>
            </div>                    
        </div>

        {{-- Mobile Sidebar Drawer --}}
        <div id="mobile-sidebar-overlay" class="md:hidden fixed inset-0 bg-black bg-opacity-50 z-40 hidden">
            <div id="mobile-sidebar-drawer" class="fixed right-0 top-0 h-full w-80 bg-white shadow-lg transform translate-x-full transition-transform duration-300 overflow-y-auto">
                <div class="p-4">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-xl font-bold">Menu</h2>
                        <button id="close-sidebar-btn" class="p-2 rounded hover:bg-gray-100">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    @auth
                    @if(!empty($recentTags) && count($recentTags) > 0)
                    <div class="mb-6 pb-6 border-b border-gray-200">
                        <h3 class="font-semibold mb-3 text-sm text-gray-600 uppercase">Recently Viewed</h3>
                        <div class="flex flex-col gap-2">
                            @foreach($recentTags as $recentTag)
                                <a href="{{ route('home', ['type' => $type ?? 'recent', 'tag' => $recentTag->name]) }}" 
                                class="px-4 py-2 rounded-xl text-sm font-medium flex items-center justify-between {{ request('tag') === $recentTag->name ? 'bg-orange-500 text-white' : 'bg-orange-50 text-orange-700 hover:bg-orange-100' }}">
                                    <span>{{ $recentTag->name }}</span>
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </a>
                            @endforeach
                        </div>
                    </div>
                    @endif
                    @endauth

                    {{-- Tag Filter --}}
                    <div class="mb-6 pb-6 border-b border-gray-200">
                        <h3 class="font-semibold mb-3">Filter by Tag</h3>
                        <div class="flex flex-col gap-2">
                            <a href="{{ route('home', ['type' => $type ?? 'recent']) }}" 
                            class="px-4 py-2 rounded-xl text-sm font-medium {{ !request('tag') && !request('favourites') ? 'bg-black text-white' : 'bg-gray-200 text-black' }}">
                                All
                            </a>

                            @auth
                                <a href="{{ route('home', ['type' => $type ?? 'recent', 'favourites' => '1']) }}" 
                                class="px-4 py-2 rounded-xl text-sm font-medium flex items-center gap-2 {{ request('favourites') ? 'bg-black text-white' : 'bg-gray-200 text-black' }}">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5">
                                    <path fill-rule="evenodd" d="M10.868 2.884c-.321-.772-1.415-.772-1.736 0l-1.83 4.401-4.753.381c-.833.067-1.171 1.107-.536 1.651l3.62 3.102-1.106 4.637c-.194.813.691 1.456 1.405 1.02L10 15.591l4.069 2.485c.713.436 1.598-.207 1.404-1.02l-1.106-4.637 3.62-3.102c.635-.544.297-1.584-.536-1.65l-4.752-.382-1.831-4.401Z" clip-rule="evenodd" />
                                </svg>                            
                                Favourites
                                </a>
                            @endauth

                            @foreach($allTags ?? [] as $tag)
                                <a href="{{ route('home', ['type' => $type ?? 'recent', 'tag' => $tag]) }}" 
                                class="px-4 py-2 rounded-xl text-sm font-medium {{ request('tag') === $tag ? 'bg-black text-white' : 'bg-gray-200 text-black' }}">
                                    {{ $tag }}
                                </a>
                            @endforeach
                        </div>
                    </div>

                    @auth
                    @if(!empty($recentArticles) && count($recentArticles) > 0)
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

                    @if(!empty($recentProfiles) && count($recentProfiles) > 0)
                    <div class="mb-6 pb-6 border-b border-gray-200">
                        <h3 class="font-semibold mb-3 text-sm text-gray-600 uppercase">Recently Viewed Profiles</h3>
                        <div class="flex flex-col gap-3">
                            @foreach($recentProfiles as $recentProfile)
                                <a href="{{ route('users.show', $recentProfile->id) }}" 
                                   class="flex items-center gap-3 p-2 rounded-lg hover:bg-gray-50 transition">
                                    <img src="{{ $recentProfile->profileImage ? asset($recentProfile->profileImage->file_path) : asset('img/default_profile.png') }}" 
                                         alt="{{ $recentProfile->name }}"
                                         class="w-10 h-10 rounded-full object-cover">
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

                    {{-- Wordle Game --}}
                    <x-wordle />
                </div>
            </div>
        </div>

        {{-- Content Section --}}
        <div class="grid grid-cols-1 md:grid-cols-4 lg:grid-cols-5 gap-4 items-start">
            {{-- Left Sidebar - Hidden on mobile, 1/4 on medium, 1/5 on large --}}
            <div class="hidden md:block md:col-span-1 sticky top-4 self-start max-h-[calc(100vh-4rem)] overflow-y-auto">
                @auth
                @if(!empty($recentTags) && count($recentTags) > 0)
                <div class="mb-6 pb-6 border-b border-gray-200">
                    <h3 class="font-semibold mb-3 text-sm text-gray-600 uppercase">Recently Viewed</h3>
                    <div class="flex flex-col gap-2">
                        @foreach($recentTags as $recentTag)
                            <a href="{{ route('home', ['type' => $type ?? 'recent', 'tag' => $recentTag->name]) }}" 
                            class="px-4 py-2 rounded-xl text-sm font-medium flex items-center justify-between {{ request('tag') === $recentTag->name ? 'bg-orange-500 text-white' : 'bg-orange-50 text-orange-700 hover:bg-orange-100' }}">
                                <span>{{ $recentTag->name }}</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </a>
                        @endforeach
                    </div>
                </div>
                @endif
                @endauth

                {{-- Tag Filter --}}
                <div class="mb-6">
                    <h3 class="font-semibold mb-3">Filter by Tag</h3>
                    <div class="flex flex-col gap-2">
                        <a href="{{ route('home', ['type' => $type ?? 'recent']) }}" 
                        class="px-4 py-2 rounded-xl text-sm font-medium {{ !request('tag') && !request('favourites') ? 'bg-black text-white' : 'bg-gray-200 text-black' }}">
                            All
                        </a>

                        @auth
                            <a href="{{ route('home', ['type' => $type ?? 'recent', 'favourites' => '1']) }}" 
                            class="px-4 py-2 rounded-xl text-sm font-medium flex items-center gap-2 {{ request('favourites') ? 'bg-black text-white' : 'bg-gray-200 text-black' }}">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5">
                                <path fill-rule="evenodd" d="M10.868 2.884c-.321-.772-1.415-.772-1.736 0l-1.83 4.401-4.753.381c-.833.067-1.171 1.107-.536 1.651l3.62 3.102-1.106 4.637c-.194.813.691 1.456 1.405 1.02L10 15.591l4.069 2.485c.713.436 1.598-.207 1.404-1.02l-1.106-4.637 3.62-3.102c.635-.544.297-1.584-.536-1.65l-4.752-.382-1.831-4.401Z" clip-rule="evenodd" />
                            </svg>                            
                            Favourites
                            </a>
                        @endauth

                        @foreach($allTags ?? [] as $tag)
                            <a href="{{ route('home', ['type' => $type ?? 'recent', 'tag' => $tag]) }}" 
                            class="px-4 py-2 rounded-xl text-sm font-medium {{ request('tag') === $tag ? 'bg-black text-white' : 'bg-gray-200 text-black' }}">
                                {{ $tag }}
                            </a>
                        @endforeach
                    </div>
                </div>
                {{-- Wordle Game --}}
                <x-wordle />

                {{-- Recent Articles & Profiles - Only visible on medium, hidden on large --}}
                <div class="lg:hidden">
                    @auth
                    @if(!empty($recentArticles) && count($recentArticles) > 0)
                    <div class="mb-6 pb-6 border-t border-gray-200 pt-6">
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

                    @if(!empty($recentProfiles) && count($recentProfiles) > 0)
                    <div class="mb-6 border-t border-gray-200 pt-6">
                        <h3 class="font-semibold mb-3 text-sm text-gray-600 uppercase">Recently Viewed Profiles</h3>
                        <div class="flex flex-col gap-3">
                            @foreach($recentProfiles as $recentProfile)
                                <a href="{{ route('users.show', $recentProfile->id) }}" 
                                   class="flex items-center gap-3 p-2 rounded-lg hover:bg-gray-50 transition">
                                    <img src="{{ $recentProfile->profileImage ? asset($recentProfile->profileImage->file_path) : asset('img/default_profile.png') }}" 
                                         alt="{{ $recentProfile->name }}"
                                         class="w-10 h-10 rounded-full object-cover">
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
  
            {{-- Center Column - Full width on mobile, 3/4 on medium, 3/5 on large --}}
            <div class="col-span-1 md:col-span-3 border-l border-r pr-4 pl-4 border-gray-300">
                <div class="space-y-4">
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

            {{-- Right Sidebar - Hidden on mobile/medium, shown only on large screens --}}
            <div class="hidden lg:block lg:col-span-1 sticky top-4 self-start max-h-[calc(100vh-8rem)] overflow-y-auto">
                @auth
                @if(!empty($recentArticles) && count($recentArticles) > 0)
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

                @if(!empty($recentProfiles) && count($recentProfiles) > 0)
                <div class="mb-6">
                    <h3 class="font-semibold mb-3 text-sm text-gray-600 uppercase">Recently Viewed Profiles</h3>
                    <div class="flex flex-col gap-3">
                        @foreach($recentProfiles as $recentProfile)
                            <a href="{{ route('users.show', $recentProfile->id) }}" 
                               class="flex items-center gap-3 p-2 rounded-lg hover:bg-gray-50 transition">
                                <img src="{{ $recentProfile->profileImage ? asset($recentProfile->profileImage->file_path) : asset('img/default_profile.png') }}" 
                                     alt="{{ $recentProfile->name }}"
                                     class="w-10 h-10 rounded-full object-cover">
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
    </section>
</div>
@endsection
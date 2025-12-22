@extends('layouts.app')
<script src="{{ asset('js/user/follow.js') }}"></script>
@php
$drafts = $user->articles->where('status', 'draft');
$published = $user->articles->where('status', 'published');
@endphp

@section('content')
<div class="user-page">
    {{-- Banner --}}
    <section>
        <div class="w-full h-48 bg-gray-200">
            <img src="{{ $user->profileBanner ? asset($user->profileBanner->file_path) : asset('fallback.jpg') }}"
                alt="Banner Image"    
                class="w-full h-48 object-cover"
            >
        </div>

        {{-- Profile Picture - Positioned over banner --}}
        <div class="relative bottom-16 px-6 sm:px-8 lg:px-10 md:hidden">
            <img src="{{ $user->profileImage ? asset($user->profileImage->file_path) : asset('fallback.jpg') }}" 
                alt="Profile Picture"
                class="w-32 h-32 rounded-full object-cover shadow-lg border-4 border-white"
            >
        </div>

        {{-- Content Grid --}}
        <div class="relative mx-4 sm:mx-6 lg:mx-8 bottom-12 md:bottom-0 md:mt-6">
            <div class="grid grid-cols-1 md:grid-cols-4 lg:grid-cols-5 gap-6 items-start">
                {{-- Left Sidebar with User Info (Desktop) --}}
                <aside class="hidden md:block md:col-span-1 sticky top-4 self-start max-h-[calc(100vh-4rem)] space-y-6">
                    {{-- Profile Picture (Desktop) --}}
                    <div class="flex justify-center -mt-20 mb-4">
                        <img src="{{ $user->profileImage ? asset($user->profileImage->file_path) : asset('fallback.jpg') }}" 
                            alt="Profile Picture"
                            class="w-32 h-32 rounded-full object-cover shadow-lg border-4 border-white"
                        >
                    </div>
                    {{-- Scrollable content container --}}
                    <div class="overflow-y-auto max-h-[calc(100vh-12rem)] space-y-6">
                        {{-- User Info (Desktop) --}}
                        <div class="bg-white p-4 rounded-lg border space-y-3">
                            <div class="flex items-center gap-2">
                                <h1 class="text-xl font-bold text-gray-800 break-words">{{ $user->name }}</h1>
                                <div class="relative">
                                    <button class="info-toggle text-gray-500 hover:text-gray-700 transition">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                                        </svg>
                                    </button>
                                    
                                    <div class="info-popup hidden fixed bg-white border border-gray-300 rounded-lg shadow-lg p-4 w-64 z-[99999]" style="left: auto; top: auto;">
                                        <p class="mb-2"><strong>Joined:</strong> {{ $user->created_at->format('F j, Y') }}</p>
                                        <p>
                                            <strong>Location:</strong> 
                                            @if($user->location)
                                                @php
                                                    $countries = config('countries');
                                                    $flag = $countries[$user->location] ?? '';
                                                @endphp
                                                {{ $flag }} {{ $user->location }}
                                            @else
                                                Not specified
                                            @endif
                                        </p>
                                    </div>
                                </div>
                            </div>
                            
                            <p class="text-gray-500 text-sm break-words">{{"@".$user->username }}</p>

                            @if($user->bio)
                                <p class="text-gray-600 text-sm">{{ $user->bio }}</p>
                            @endif

                            {{-- Action Buttons (Desktop) --}}
                            @if ($user->status !== 'deleted')
                                @if(auth()->check() && auth()->id() !== $user->id)
                                    <div class="flex flex-col gap-2 pt-2">
                                        @if($isFollowing)
                                            <button
                                                data-user-id="{{ $user->id }}"
                                                data-following="1"
                                                class="followBtn bg-red-500 text-white px-3 py-2 rounded hover:bg-red-600 text-sm">
                                                Unfollow
                                            </button>
                                        @else
                                            <button
                                                data-user-id="{{ $user->id }}"
                                                data-following="0"
                                                class="followBtn bg-orange-500 text-white px-3 py-2 rounded hover:bg-orange-600 text-sm">
                                                Follow
                                            </button>
                                        @endif
                                        
                                        <a href="{{ route('reports.create.user', $user->id) }}"
                                            class="bg-orange-500 text-white px-3 py-2 rounded hover:bg-orange-600 text-center text-sm">
                                            Report User
                                        </a>
                                    </div>
                                @endif
                            @endif
                        
                            <div class="flex flex-col gap-2 pt-2">
                                @if(auth()->check() && auth()->id() === $user->id)
                                    <a href="{{ route('articles.create') }}"
                                        class="flex items-center justify-center gap-2 bg-orange-500 text-white px-3 py-2 rounded-md hover:bg-orange-600 transition-colors text-sm">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd" />
                                        </svg>
                                        New Article
                                    </a>
                        
                                    <a href="{{ route('users.edit', auth()->id()) }}"
                                        class="flex items-center justify-center gap-2 bg-blue-500 text-white px-3 py-2 rounded-md hover:bg-blue-600 transition-colors text-sm">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                            <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z" />
                                        </svg>
                                        Edit Profile
                                    </a>
                                    <form method="POST" action="{{ route('users.destroy', $user->id)}}" 
                                        id="deleteAccountForm">
                                        @csrf
                                        <button type="button"
                                                onclick="confirmDeleteAccount()"
                                                class="w-full flex items-center justify-center gap-2 bg-gray-500 text-white px-3 py-2 rounded-md hover:bg-gray-600 transition-colors text-sm">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                                <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd" />
                                            </svg>
                                            Delete Account
                                        </button>
                                    </form>
                                @endif   
                            </div>

                            {{-- Stats Section (Desktop) --}}
                            <div class="flex flex-col items-center gap-2 pt-3 border-t">
                                <a href="{{ route('users.following', $user->id) }}" class="flex flex-col items-center p-2 bg-orange-50 rounded-lg flex-1 w-full hover:bg-orange-100 transition">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-orange-500 mb-1" viewBox="0 0 20 20" fill="currentColor">
                                        <path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3 3 0 013.75-2.906z" />
                                    </svg>
                                    <span class="font-bold text-sm text-gray-800">{{ $user->following->count() }}</span>
                                    <span class="text-xs text-gray-500">Following</span>
                                </a>
                            
                                <a href="{{ route('users.followers', $user->id) }}" class="flex flex-col items-center p-2 bg-blue-50 rounded-lg flex-1 w-full hover:bg-blue-100 transition">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-blue-500 mb-1" viewBox="0 0 20 20" fill="currentColor">
                                        <path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z" />
                                    </svg>
                                    <span class="followersCount font-bold text-sm text-gray-800">{{ $user->followers->count() }}</span>
                                    <span class="text-xs text-gray-500">Followers</span>
                                </a>
                            
                                <div class="flex flex-col items-center p-2 bg-purple-50 rounded-lg flex-1 w-full">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-purple-500 mb-1" viewBox="0 0 20 20" fill="currentColor">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                    </svg>
                                    <span class="font-bold text-sm text-gray-800">{{ $user->reputation }}</span>
                                    <span class="text-xs text-gray-500">Reputation</span>
                                </div>
                            </div>
                        </div>

                        {{-- User Stats --}}
                        <div class="bg-white p-4 rounded-lg border">
                            <h3 class="font-semibold mb-3 text-sm text-gray-600 uppercase">Stats</h3>
                            <div class="space-y-2">
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Articles</span>
                                    <span class="font-semibold">{{ $user->articles->count() }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Published</span>
                                    <span class="font-semibold">{{ $published->count() }}</span>
                                </div>
                                @if(auth()->check() && auth()->id() === $user->id)
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Drafts</span>
                                        <span class="font-semibold">{{ $drafts->count() }}</span>
                                    </div>
                                    <div class="pt-2 border-t">
                                        <a href="{{ route('users.favorites', $user->id) }}" class="text-orange-500 hover:text-orange-600 text-sm font-medium flex items-center justify-between">
                                            <span>View Favorites</span>
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                            </svg>
                                        </a>
                                    </div>
                                @endif
                            </div>
                        </div>

                        {{-- Followed Tags --}}
                        @if($user->followedTags->isNotEmpty())
                            <div class="bg-white p-4 rounded-lg border">
                                <h3 class="font-semibold mb-3 text-sm text-gray-600 uppercase">Followed Tags</h3>
                                <div class="flex flex-col gap-2">
                                    @foreach($user->followedTags as $tag)
                                        <div class="px-3 py-1 rounded-full bg-black text-white text-sm text-center">
                                            {{ $tag->name }}
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        {{-- Wordle Game --}}
                        @auth
                            <x-wordle />
                        @endauth

                        {{-- Recent Articles --}}
                        @auth
                            @if(!empty($recentArticles))
                                <div class="bg-white p-4 rounded-lg border">
                                    <h3 class="font-semibold mb-3 text-sm text-gray-600 uppercase">Recently Viewed Articles</h3>
                                    <div class="flex flex-col gap-3">
                                        @foreach($recentArticles as $recentArticle)
                                            <a href="{{ route('articles.show', $recentArticle->id) }}" 
                                            class="block p-2 rounded-lg hover:bg-gray-50 transition">
                                                <h4 class="font-medium text-sm line-clamp-2 mb-1">{{ $recentArticle->title }}</h4>
                                                <p class="text-xs text-gray-500">by {{ $recentArticle->author->name }}</p>
                                            </a>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        @endauth

                        {{-- Recent Profiles --}}
                        @auth
                            @if(!empty($recentProfiles))
                                <div class="bg-white p-4 rounded-lg border">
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
                                                    <p class="text-xs text-gray-500 truncate">{{'@'. $recentProfile->username }}</p>
                                                </div>
                                            </a>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        @endauth                        
                    </div>

                </aside>

                {{-- Mobile User Info --}}
                <div class="md:hidden space-y-0 pt-2 mb-6">
                    <div class="flex items-center gap-2">
                        <h1 class="text-3xl font-bold text-gray-800">{{ $user->name }}</h1>
                        <div class="relative z-50">
                            <button class="info-toggle text-gray-500 hover:text-gray-700 transition">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                                </svg>
                            </button>
                            
                            <div class="info-popup hidden fixed bg-white border border-gray-300 rounded-lg shadow-lg p-4 w-64 z-[9999]" style="left: auto; top: auto;">
                                <p class="mb-2"><strong>Joined:</strong> {{ $user->created_at->format('F j, Y') }}</p>
                                <p>
                                    <strong>Location:</strong> 
                                    @if($user->location)
                                        @php
                                            $countries = config('countries');
                                            $flag = $countries[$user->location] ?? '';
                                        @endphp
                                        {{ $flag }} {{ $user->location }}
                                    @else
                                        Not specified
                                    @endif
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    <p class="text-gray-500 pb-4">{{"@".$user->username }}</p>

                    @if($user->bio)
                        <div class="pb-6">
                            <p class="text-gray-600">{{ $user->bio }}</p>
                        </div>
                    @endif

                    {{-- Action Buttons (Mobile) --}}
                    @if ($user->status !== 'deleted')
                        @if(auth()->check() && auth()->id() !== $user->id)
                            <div class="flex gap-3 mt-4">
                                @if($isFollowing)
                                    <button
                                        data-user-id="{{ $user->id }}"
                                        data-following="1"
                                        class="followBtn bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600">
                                        Unfollow
                                    </button>
                                @else
                                    <button
                                        data-user-id="{{ $user->id }}"
                                        data-following="0"
                                        class="followBtn bg-orange-500 text-white px-4 py-2 rounded hover:bg-orange-600">
                                        Follow
                                    </button>
                                @endif
                                
                                <a href="{{ route('reports.create.user', $user->id) }}"
                                    class="bg-orange-500 text-white px-4 py-2 rounded hover:bg-orange-600">
                                    Report User
                                </a>
                            </div>
                        @endif
                    @endif
                
                    <div class="flex flex-wrap gap-3 mt-4">
                        @if(auth()->check() && auth()->id() === $user->id)
                            <a href="{{ route('articles.create') }}"
                            class="flex items-center justify-center gap-2 bg-orange-500 text-white px-5 py-2 rounded-md hover:bg-orange-600 transition-colors font-medium min-w-[44px] h-[40px]">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd" />
                                </svg>
                            </a>
                
                            <a href="{{ route('users.edit', auth()->id()) }}"
                            class="flex items-center justify-center gap-2 bg-blue-500 text-white px-5 py-2 rounded-md hover:bg-blue-600 transition-colors font-medium min-w-[44px] h-[40px]">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                    <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z" />
                                </svg>
                            </a>
                        @endif

                        <form method="POST" action="{{ route('users.destroy', $user->id)}}" 
                            id="deleteAccountForm"
                            class="inline-block">
                            @csrf
                            <button type="button"
                                    onclick="confirmDeleteAccount()"
                                    class="flex items-center justify-center gap-2 bg-gray-500 text-white px-5 py-2 rounded-md hover:bg-gray-600 transition-colors font-medium min-w-[44px] h-[40px]">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd" />
                                </svg>
                            </button>
                        </form>

                    </div>

                    {{-- Stats Section (Mobile) --}}
                    <div class="flex items-center gap-6 mt-6">
                        <a href="{{ route('users.following', $user->id) }}" class="flex flex-col items-center p-3 bg-orange-50 rounded-lg min-w-[80px] hover:bg-orange-100 transition">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-orange-500 mb-1" viewBox="0 0 20 20" fill="currentColor">
                                <path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3 3 0 013.75-2.906z" />
                            </svg>
                            <span class="font-bold text-lg text-gray-800">{{ $user->following->count() }}</span>
                            <span class="text-xs text-gray-500">Following</span>
                        </a>
                    
                        <a href="{{ route('users.followers', $user->id) }}" class="flex flex-col items-center p-3 bg-blue-50 rounded-lg min-w-[80px] hover:bg-blue-100 transition">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-blue-500 mb-1" viewBox="0 0 20 20" fill="currentColor">
                                <path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z" />
                            </svg>
                            <span class="followersCount font-bold text-lg text-gray-800">{{ $user->followers->count() }}</span>
                            <span class="text-xs text-gray-500">Followers</span>
                        </a>
                    
                        <div class="flex flex-col items-center p-3 bg-purple-50 rounded-lg min-w-[80px]">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-purple-500 mb-1" viewBox="0 0 20 20" fill="currentColor">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                            </svg>
                            <span class="font-bold text-lg text-gray-800">{{ $user->reputation }}</span>
                            <span class="text-xs text-gray-500">Reputation</span>
                        </div>
                    </div>

                    @if(auth()->check() && auth()->id() === $user->id)
                        <div class="pt-6">
                            <a href="{{ route('users.favorites', $user->id) }}" 
                               class="flex items-center justify-center gap-2 bg-gradient-to-r from-orange-500 to-pink-500 text-white px-4 py-3 rounded-lg hover:from-orange-600 hover:to-pink-600 transition shadow-md">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                </svg>
                                <span class="font-semibold">View My Favorites</span>
                            </a>
                        </div>
                    @endif
                </div>

                {{-- Main Content Area --}}
                <div class="col-span-1 md:col-span-3 lg:col-span-4 md:border-l md:px-4 md:border-gray-300">
                    {{-- Published Articles --}}
                    @if($published->isNotEmpty())
                        <section class="mb-8">
                            <h2 class="text-2xl font-semibold text-gray-800 mb-4">Published Articles</h2>
                            
                            <div class="mb-4 flex flex-col sm:flex-row gap-3 items-start sm:items-center justify-between">
                                <div class="flex-1 flex gap-3 w-full sm:w-auto">
                                    <input 
                                        type="text" 
                                        id="publishedSearch"
                                        placeholder="Search published articles..." 
                                        class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:outline-none"
                                    >
                                    <select 
                                        id="publishedSort"
                                        class="px-4 py-2 pr-10 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:outline-none appearance-none bg-[url('data:image/svg+xml;charset=utf-8,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20fill%3D%22none%22%20viewBox%3D%220%200%2020%2020%22%3E%3Cpath%20stroke%3D%22%236b7280%22%20stroke-linecap%3D%22round%22%20stroke-linejoin%3D%22round%22%20stroke-width%3D%221.5%22%20d%3D%22m6%208%204%204%204-4%22%2F%3E%3C%2Fsvg%3E')] bg-[length:1.5em_1.5em] bg-[right_0.5rem_center] bg-no-repeat"
                                    >
                                        <option value="date-desc">Newest First</option>
                                        <option value="date-asc">Oldest First</option>
                                        <option value="title-asc">Title (A-Z)</option>
                                        <option value="title-desc">Title (Z-A)</option>
                                        <option value="views-desc">Most Views</option>
                                    </select>
                                </div>
                                
                                <div class="flex gap-2 border rounded-md p-1">
                                    <button id="published-compact-view-btn" 
                                            class="p-2 rounded bg-gray-200 hover:bg-gray-300"
                                            title="Compact View">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                                        </svg>
                                    </button>
                                    <button id="published-full-view-btn" 
                                            class="p-2 rounded hover:bg-gray-300"
                                            title="Full View">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                                        </svg>
                                    </button>
                                </div>
                            </div>

                            <div id="publishedArticles" class="flex flex-col gap-6">
                                @foreach($published as $article)
                                    <div class="published-article-item" 
                                        data-title="{{ strtolower($article->title) }}"
                                        data-date="{{ $article->publish_date ? $article->publish_date->timestamp : 0 }}"
                                        data-views="{{ $article->view_count }}">
                                        <div class="published-compact-view">
                                            <x-news-card-compact :article="$article"/>
                                        </div>
                                        <div class="published-full-view hidden">
                                            <x-news-card :article="$article"/>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            
                            <p id="noPublishedResults" class="hidden text-gray-500 mt-4 text-center">No articles found matching your search.</p>
                        </section>
                    @else
                        <p class="text-gray-500 mt-4">This user has not published any articles yet.</p>
                    @endif

                    {{-- Draft Articles --}}
                    @if(auth()->check() && auth()->id() === $user->id && $drafts->isNotEmpty())
                        <section class="mt-8">
                            <h2 class="text-2xl font-semibold text-gray-800 mb-4">Draft Articles</h2>
                            
                            <div class="mb-4 flex flex-col sm:flex-row gap-3">
                                <div class="flex-1">
                                    <input 
                                        type="text" 
                                        id="draftSearch"
                                        placeholder="Search drafts..." 
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:outline-none"
                                    >
                                </div>
                                <select 
                                    id="draftSort"
                                    class="px-4 py-2 pr-10 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:outline-none appearance-none bg-[url('data:image/svg+xml;charset=utf-8,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20fill%3D%22none%22%20viewBox%3D%220%200%2020%2020%22%3E%3Cpath%20stroke%3D%22%236b7280%22%20stroke-linecap%3D%22round%22%20stroke-linejoin%3D%22round%22%20stroke-width%3D%221.5%22%20d%3D%22m6%208%204%204%204-4%22%2F%3E%3C%2Fsvg%3E')] bg-[length:1.5em_1.5em] bg-[right_0.5rem_center] bg-no-repeat"
                                >
                                    <option value="date-desc">Newest First</option>
                                    <option value="date-asc">Oldest First</option>
                                    <option value="title-asc">Title (A-Z)</option>
                                    <option value="title-desc">Title (Z-A)</option>
                                </select>
                            </div>

                            <div id="draftArticles" class="flex flex-col gap-6">
                                @foreach($drafts as $article)
                                    <div class="draft-article-item gap-2"
                                         data-title="{{ strtolower($article->title) }}"
                                         data-date="{{ $article->created_at->timestamp }}">
                                        <x-draft-card :article="$article"/>
                                    </div>
                                @endforeach
                            </div>
                            
                            <p id="noDraftResults" class="hidden text-gray-500 mt-4 text-center">No drafts found matching your search.</p>
                        </section>
                    @endif
                </div>
            </div>
        </div>
    </section>
</div>
{{-- Confirmation and Toast components --}}
<x-confirm-modal />
<x-toast />
@endsection         
<script>
    document.addEventListener('DOMContentLoaded', function () {
    // Info popup toggle (works for both mobile and desktop)
    const infoToggles = document.querySelectorAll('.info-toggle');
    const infoPopups = document.querySelectorAll('.info-popup');
    
    infoToggles.forEach((toggle, index) => {
        const popup = infoPopups[index];
        if (toggle && popup) {
            toggle.addEventListener('click', function(e) {
                e.stopPropagation();
                
                // Position popup for desktop (fixed position)
                const rect = toggle.getBoundingClientRect();
                const popupWidth = 256; // w-64 = 16rem = 256px
                
                // Position below the button, slightly offset to the left
                const leftPosition = rect.left - 100; // Offset 100px to the left
                popup.style.top = `${rect.bottom + 8}px`;
                popup.style.left = `${leftPosition}px`;
                
                // Check if popup goes off-screen to the left
                if (leftPosition < 16) {
                    popup.style.left = '16px';
                }
                
                // Check if popup goes off-screen to the right
                if (leftPosition + popupWidth > window.innerWidth - 16) {
                    popup.style.left = `${window.innerWidth - popupWidth - 16}px`;
                }
                
                popup.classList.toggle('hidden');
            });
        }
    });
    
    // Close popup when clicking outside
    document.addEventListener('click', function(e) {
        infoPopups.forEach((popup, index) => {
            const toggle = infoToggles[index];
            if (!popup.contains(e.target) && e.target !== toggle) {
                popup.classList.add('hidden');
            }
        });
    });
    
    // Reposition popup on scroll and resize
    const repositionPopups = function() {
        infoPopups.forEach((popup, index) => {
            if (!popup.classList.contains('hidden')) {
                const toggle = infoToggles[index];
                const rect = toggle.getBoundingClientRect();
                const popupWidth = 256;
                
                const leftPosition = rect.left - 100;
                popup.style.top = `${rect.bottom + 8}px`;
                popup.style.left = `${leftPosition}px`;
                
                if (leftPosition < 16) {
                    popup.style.left = '16px';
                }
                
                if (leftPosition + popupWidth > window.innerWidth - 16) {
                    popup.style.left = `${window.innerWidth - popupWidth - 16}px`;
                }
            }
        });
    };

    window.addEventListener('scroll', repositionPopups);
    window.addEventListener('resize', repositionPopups);
    
    // Published Articles View Toggle
    const publishedCompactBtn = document.getElementById('published-compact-view-btn');
    const publishedFullBtn = document.getElementById('published-full-view-btn');
    const publishedCompactViews = document.querySelectorAll('.published-compact-view');
    const publishedFullViews = document.querySelectorAll('.published-full-view');

    if (publishedCompactBtn && publishedFullBtn) {
        const savedView = localStorage.getItem('userProfileArticleView') || 'compact';
        if (savedView === 'full') {
            switchPublishedToFull();
        } else {
            switchPublishedToCompact();
        }

        function switchPublishedToCompact() {
            publishedCompactViews.forEach(view => view.classList.remove('hidden'));
            publishedFullViews.forEach(view => view.classList.add('hidden'));
            publishedCompactBtn.classList.add('bg-gray-200');
            publishedFullBtn.classList.remove('bg-gray-200');
            localStorage.setItem('userProfileArticleView', 'compact');
        }

        function switchPublishedToFull() {
            publishedCompactViews.forEach(view => view.classList.add('hidden'));
            publishedFullViews.forEach(view => view.classList.remove('hidden'));
            publishedCompactBtn.classList.remove('bg-gray-200');
            publishedFullBtn.classList.add('bg-gray-200');
            localStorage.setItem('userProfileArticleView', 'full');
        }

        publishedCompactBtn.addEventListener('click', switchPublishedToCompact);
        publishedFullBtn.addEventListener('click', switchPublishedToFull);
    }
    
    // Follow/Unfollow functionality (works for both mobile and desktop)
    const buttons = document.querySelectorAll('.followBtn');
    
    buttons.forEach(button => {
        button.addEventListener('click', async function (e) {
            e.preventDefault();

            const userId = this.dataset.userId;
            let following = this.dataset.following === "1";

            const url = `/users/${userId}/follow`;

            try {
                const response = await fetch(url, {
                    method: following ? 'DELETE' : 'POST',
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    body: following ? null : JSON.stringify({ user_id: userId })
                });
            
                const data = await response.json();
            
                if (data.success) {
                    following = !following;
                    
                    // Update all follow buttons
                    buttons.forEach(btn => {
                        btn.dataset.following = following ? "1" : "0";
                        if (following) {
                            btn.textContent = "Unfollow";
                            btn.classList.remove('bg-orange-500', 'hover:bg-orange-600');
                            btn.classList.add('bg-red-500', 'hover:bg-red-600');
                        } else {
                            btn.textContent = "Follow";
                            btn.classList.remove('bg-red-500', 'hover:bg-red-600');
                            btn.classList.add('bg-orange-500', 'hover:bg-orange-600');
                        }
                    });
                
                    // Update all follower counts
                    const followersElems = document.querySelectorAll('.followersCount');
                    followersElems.forEach(elem => {
                        let currentCount = parseInt(elem.textContent);
                        elem.textContent = following ? currentCount + 1 : currentCount - 1;
                    });
                
                } else {
                    alert(data.message || 'Something went wrong!');
                }
            } catch (err) {
                console.error(err);
                alert('Something went wrong!');
            }
        });
    });

    // Article Filter Functions
    function filterAndSortArticles(searchInput, sortSelect, container, noResultsElement, itemClass) {
        const searchTerm = searchInput.value.toLowerCase();
        const sortValue = sortSelect.value;
        const items = Array.from(container.querySelectorAll(`.${itemClass}`));
        
        let visibleCount = 0;

        items.forEach(item => {
            const title = item.dataset.title;
            if (title.includes(searchTerm)) {
                item.style.display = '';
                visibleCount++;
            } else {
                item.style.display = 'none';
            }
        });

        const visibleItems = items.filter(item => item.style.display !== 'none');

        visibleItems.sort((a, b) => {
            switch(sortValue) {
                case 'date-desc':
                    return parseInt(b.dataset.date) - parseInt(a.dataset.date);
                case 'date-asc':
                    return parseInt(a.dataset.date) - parseInt(b.dataset.date);
                case 'title-asc':
                    return a.dataset.title.localeCompare(b.dataset.title);
                case 'title-desc':
                    return b.dataset.title.localeCompare(a.dataset.title);
                case 'views-desc':
                    return parseInt(b.dataset.views || 0) - parseInt(a.dataset.views || 0);
                default:
                    return 0;
            }
        });

        visibleItems.forEach(item => {
            container.appendChild(item);
        });

        if (visibleCount === 0) {
            noResultsElement.classList.remove('hidden');
        } else {
            noResultsElement.classList.add('hidden');
        }
    }

    // Published Articles Filters
    const publishedSearch = document.getElementById('publishedSearch');
    const publishedSort = document.getElementById('publishedSort');
    const publishedContainer = document.getElementById('publishedArticles');
    const noPublishedResults = document.getElementById('noPublishedResults');

    if (publishedSearch && publishedSort && publishedContainer) {
        publishedSearch.addEventListener('input', () => {
            filterAndSortArticles(publishedSearch, publishedSort, publishedContainer, noPublishedResults, 'published-article-item');
        });

        publishedSort.addEventListener('change', () => {
            filterAndSortArticles(publishedSearch, publishedSort, publishedContainer, noPublishedResults, 'published-article-item');
        });
    }

    // Draft Articles Filters
    const draftSearch = document.getElementById('draftSearch');
    const draftSort = document.getElementById('draftSort');
    const draftContainer = document.getElementById('draftArticles');
    const noDraftResults = document.getElementById('noDraftResults');

    if (draftSearch && draftSort && draftContainer) {
        draftSearch.addEventListener('input', () => {
            filterAndSortArticles(draftSearch, draftSort, draftContainer, noDraftResults, 'draft-article-item');
        });

        draftSort.addEventListener('change', () => {
            filterAndSortArticles(draftSearch, draftSort, draftContainer, noDraftResults, 'draft-article-item');
        });
    }
});

function confirmDeleteAccount() {
    const icon = '<svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>';
    
    showConfirmModal(
        'Delete Account',
        'Are you sure you want to delete your account? This action cannot be undone and all your data will be permanently removed.',
        'Delete Account',
        'bg-red-500 hover:bg-red-600',
        icon,
        () => {
            document.getElementById('deleteAccountForm').submit();
        }
    );
}
</script>
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <!-- Tailwind CSS -->
        <script src="https://cdn.tailwindcss.com"></script>

        <!-- Styles 
        <link rel="stylesheet" href="{{ asset('css/milligram.css') }}">
        <link rel="stylesheet" href="{{ asset('css/app.css') }}">
        @stack('styles') 
        -->

        <title>@yield('title', config('app.name', 'Laravel'))</title>

        <!-- Favicon -->
        <link rel="icon" type="image/png" href="{{ asset('NewsHiveLogo.png') }}">

        <!-- Scripts -->
        <script src="{{ asset('js/app.js') }}" defer></script>
        <script src="{{ asset('js/news-card.js') }}" defer></script>
        <script src="{{ asset('js/filter.js') }}" defer></script>
        <script src="{{ asset('js/search.js') }}" defer></script>
        <script src="{{ asset('js/notifications.js') }}" defer></script>
        <script src="{{ asset('js/admin.js') }}" defer></script>
        <script src="{{ asset('js/product-info.js') }}" defer></script>
        <script src="{{ asset('js/wordle.js') }}" defer></script>
        <script src="{{ asset('js/report.js') }}" defer></script>
        @stack('scripts')

        @include('auth.login')
        @include('auth.register')
        @include('auth.setup-username')
        @include('auth.forgot-password')
        @include('auth.change-password')
    </head>
    <body class="min-h-screen flex flex-col">
        <header class="bg-white border-b border-gray-200 z-40">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between h-16">
                    <!-- Logo Section -->
                    <div class="flex items-center space-x-2">
                        <a href="{{ route('home') }}" class="flex items-center space-x-2">
                            <img src="{{ asset('NewsHiveLogo.png') }}" 
                                alt="NewsHive Logo" 
                                class="h-8 w-8">
                            <span class="text-xl font-semibold text-gray-900">NewsHive</span>
                        </a>
                    </div>

                    <!-- Desktop Navigation Links -->
                    <nav class="hidden md:flex items-center justify-center flex-1 gap-8 space-x-6 xl:space-x-8">
                        <a href="{{ route('home', ['type' => 'top']) }}" 
                        class="flex items-center space-x-2 text-gray-700 hover:text-gray-900 transition-colors {{ request()->routeIs('top-news') ? 'text-gray-900 font-medium' : '' }}"
                        title="Top News">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                            </svg>
                            <span class="hidden xl:inline">Top News</span>
                        </a>

                        <a href="{{ route('home', ['type' => 'recent']) }}" 
                        class="flex items-center space-x-2 text-gray-700 hover:text-gray-900 transition-colors {{ request()->routeIs('recent') ? 'text-gray-900 font-medium' : '' }}"
                        title="Recent">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                            </svg>
                            <span class="hidden xl:inline">Recent</span>
                        </a>

                        @auth
                        <a href="{{ route('tags.propose.form') }}"
                           class="flex items-center space-x-2 text-gray-700 hover:text-gray-900 transition-colors {{ request()->routeIs('tags.propose.form') ? 'text-gray-900 font-medium' : '' }}"
                           title="Propose Topic">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M12 4v16m8-8H4"/>
                            </svg>
                        
                            <span class="hidden xl:inline">Propose Topic</span>
                        </a>
                        @endauth

                        <a href="{{ route('aboutUs') }}"
                        class="flex items-center space-x-2 text-gray-700 hover:text-gray-900 transition-colors {{ request()->routeIs('about') ? 'text-gray-900 font-medium' : '' }}"
                        title="About Us">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span class="hidden xl:inline">About Us</span>
                        </a>
                    </nav>

                    <!-- Desktop Search and Sign In Section -->
                    <div class="hidden md:flex items-center space-x-4">
                        <!-- Search Bar -->
                        <div class="relative">
                            <form action="{{ route('search.index') }}" method="GET">
                                <input type="text" 
                                    name="q"
                                    placeholder="Search news, tags, or users..." 
                                    value="{{ request('q') }}"
                                    class="w-64 lg:w-80 px-4 py-2 pl-10 pr-4 text-sm border border-gray-300 rounded-full focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent">
                                <svg class="absolute left-3 top-1/2 transform -translate-y-1/2 w-5 h-5 text-gray-400" 
                                    fill="none" 
                                    stroke="currentColor" 
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                            </form>
                        </div>

                        <!-- Sign In Button -->
                        @guest
                            <button onclick="toggleModal('loginModal')" 
                            class="px-6 py-2 bg-black text-white rounded-full hover:bg-gray-800 transition-colors font-medium whitespace-nowrap">
                                Sign In
                            </button>
                        @else
                            <div class="flex items-center space-x-3">
                                <!-- Notifications Bell -->
                                <div class="relative">
                                    <button id="notification-bell" class="relative p-2 text-gray-700 hover:text-gray-900 hover:bg-gray-100 rounded-full transition-colors focus:outline-none focus:ring-2 focus:ring-orange-500">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                                        </svg>
                                        <span id="notification-count" class="hidden absolute top-0 right-0 inline-flex items-center justify-center px-2 py-1 text-xs font-bold leading-none text-white transform translate-x-1/2 -translate-y-1/2 bg-orange-500 rounded-full min-w-[20px]"></span>
                                    </button>
                                    
                                    <!-- Notification Dropdown -->
                                    <div id="notification-dropdown" class="hidden absolute right-0 mt-2 w-96 bg-white rounded-lg shadow-xl border border-gray-200 z-50 max-h-[32rem] flex flex-col">
                                        <!-- Header -->
                                        <div class="flex items-center justify-between px-4 py-3 border-b border-gray-200 bg-white rounded-t-lg">
                                            <h3 class="text-lg font-semibold text-gray-900">Notifications</h3>
                                            <button id="mark-all-read" class="text-sm text-orange-600 hover:text-orange-800 font-medium">Mark all as read</button>
                                        </div>
                                        
                                        <!-- Notification List -->
                                        <div id="notification-list" class="overflow-y-auto flex-1">
                                            <div class="flex items-center justify-center py-8">
                                                <svg class="animate-spin h-6 w-6 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                                </svg>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- User Menu Dropdown -->
                                <div class="relative">
                                    <button id="user-menu-button" class="flex items-center space-x-2 p-2 text-gray-700 hover:text-gray-900 hover:bg-gray-100 rounded-lg transition-colors focus:outline-none focus:ring-2 focus:ring-orange-500">
                                        <span class="hidden lg:inline font-medium">{{ Auth::user()->name }}</span>
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                        </svg>
                                    </button>
                                    
                                    <!-- User Dropdown Menu -->
                                    <div id="user-menu-dropdown" class="hidden absolute right-0 mt-2 w-56 bg-white rounded-lg shadow-xl border border-gray-200 z-50 p-2">
                                        <!-- Profile Link -->
                                        <a href="{{route('users.show', Auth::user()->id)}}" class="flex items-center space-x-3 px-4 py-2 text-gray-700 hover:bg-gray-100 transition-colors">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                            </svg>
                                            <span>My Profile</span>
                                        </a>

                                        <!-- Change Password -->
                                        <button id="change-password-btn" class="flex items-center space-x-3 px-4 py-2 text-gray-700 hover:bg-gray-100 transition-colors w-full text-left">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
                                            </svg>
                                            <span>Change Password</span>
                                        </button>

                                        @if(Auth::user()->isAdmin())
                                            <div class="border-t border-gray-200 my-1"></div>
                                            <div class="px-3 py-1 text-xs font-semibold text-gray-500 uppercase tracking-wider">Admin</div>
                                            
                                            <!-- Admin Users -->
                                            <a href="{{ route('admin.users') }}" class="flex items-center space-x-3 px-4 py-2 text-gray-700 hover:bg-gray-100 transition-colors">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                                                </svg>
                                                <span>Manage Users</span>
                                            </a>
                                            
                                            <!-- Admin Reports -->
                                            <a href="{{ route('admin.reports') }}" class="flex items-center space-x-3 px-4 py-2 text-gray-700 hover:bg-gray-100 transition-colors">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                                </svg>
                                                <span>Reports</span>
                                            </a>
                                            <!-- Admin Topics -->
                                            <a href="{{ route('admin.topics') }}"
                                               class="flex items-center space-x-3 px-4 py-2 text-gray-700 hover:bg-gray-100 transition-colors">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                          d="M9 12h6m-6 4h6M7 8h10M5 20h14a2 2 0 002-2V6a2 2 0 00-2-2H9l-2 2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                                </svg>
                                                <span>Topics</span>
                                            </a>
                                        @endif

                                        <div class="border-t border-gray-200 my-1"></div>
                                        
                                        <!-- Sign Out -->
                                        <form action="{{ route('logout') }}" method="POST">
                                            @csrf
                                            <button type="submit" class="flex items-center space-x-3 px-4 py-2 text-gray-700 hover:bg-gray-100 transition-colors w-full text-left">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                                </svg>
                                                <span>Sign Out</span>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endguest
                    </div>

                    <!-- Mobile Menu Button -->
                    <button id="mobile-menu-button" class="md:hidden p-2 rounded-md text-gray-700 hover:text-gray-900 hover:bg-gray-100">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                </div>

                <!-- Mobile Menu -->
                <div id="mobile-menu" class="hidden md:hidden pb-4">
                    <!-- Mobile Search -->
                    <div class="px-2 pt-2 pb-3">
                        <form action="{{ route('home') }}" method="GET" class="relative">
                            <input type="text" 
                                name="q"
                                placeholder="Search..." 
                                class="w-full px-4 py-2 pl-10 pr-4 text-sm border border-gray-300 rounded-full focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent">
                            <svg class="absolute left-3 top-1/2 transform -translate-y-1/2 w-5 h-5 text-gray-400" 
                                fill="none" 
                                stroke="currentColor" 
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </form>
                    </div>

                    <!-- Mobile Navigation Links -->
                    <div class="px-2 pt-2 pb-3 space-y-1">
                        <a href="{{ route('home', ['type' => 'top']) }}" 
                        class="flex items-center space-x-3 px-3 py-2 rounded-md text-gray-700 hover:bg-gray-100 hover:text-gray-900 {{ request()->routeIs('top-news') ? 'bg-gray-100 text-gray-900 font-medium' : '' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                            </svg>
                            <span>Top News</span>
                        </a>

                        <a href="{{ route('home', ['type' => 'recent']) }}" 
                        class="flex items-center space-x-3 px-3 py-2 rounded-md text-gray-700 hover:bg-gray-100 hover:text-gray-900 {{ request()->routeIs('recent') ? 'bg-gray-100 text-gray-900 font-medium' : '' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                            </svg>
                            <span>Recent</span>
                        </a>

                        <a href="{{ route('aboutUs') }}" 
                        class="flex items-center space-x-3 px-3 py-2 rounded-md text-gray-700 hover:bg-gray-100 hover:text-gray-900 {{ request()->routeIs('about') ? 'bg-gray-100 text-gray-900 font-medium' : '' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span>About</span>
                        </a>
                    </div>

                    <!-- Mobile Auth Section -->
                    <div class="px-2 pt-4 pb-3 border-t border-gray-200">
                        @guest
                            <a href="#" onclick="toggleModal('loginModal')" 
                            class="block w-full px-4 py-2 text-center bg-black text-white rounded-full hover:bg-gray-800 transition-colors font-medium">
                                Sign In
                            </a>
                        @else
                            <div class="space-y-2">
                                <!-- Mobile Notifications Link -->
                                <div class="relative">
                                    <button id="notification-bell-mobile" class="flex items-center justify-between w-full px-3 py-2 rounded-md text-gray-700 hover:bg-gray-100 hover:text-gray-900">
                                        <div class="flex items-center space-x-3">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                                            </svg>
                                            <span>Notifications</span>
                                        </div>
                                        <span id="notification-count-mobile" class="hidden inline-flex items-center justify-center px-2 py-1 text-xs font-bold leading-none text-white bg-orange-500 rounded-full min-w-[20px]"></span>
                                    </button>
                                    
                                    <!-- Mobile Notification Dropdown -->
                                    <div id="notification-dropdown-mobile" class="hidden mt-2 bg-white rounded-lg shadow-lg border border-gray-200 max-h-96 flex flex-col mx-2">
                                        <!-- Header -->
                                        <div class="flex items-center justify-between px-4 py-3 border-b border-gray-200 bg-white rounded-t-lg">
                                            <h3 class="text-base font-semibold text-gray-900">Notifications</h3>
                                            <button id="mark-all-read-mobile" class="text-sm text-orange-600 hover:text-orange-800 font-medium">Mark all read</button>
                                        </div>
                                        
                                        <!-- Notification List -->
                                        <div id="notification-list-mobile" class="overflow-y-auto flex-1">
                                            <div class="flex items-center justify-center py-8">
                                                <svg class="animate-spin h-6 w-6 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                                </svg>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Mobile User Menu -->
                                <div class="border-t border-gray-200 mt-2 pt-2">
                                    <div class="px-3 py-2 text-sm font-semibold text-gray-500 uppercase tracking-wider">Account</div>
                                    
                                    <!-- Profile Link -->
                                    <a href="{{route('users.show', Auth::user()->id)}}" class="flex items-center space-x-3 px-3 py-2 rounded-md text-gray-700 hover:bg-gray-100 hover:text-gray-900">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                        </svg>
                                        <span>{{ Auth::user()->name }}</span>
                                    </a>

                                    @if(Auth::user()->isAdmin())
                                        <div class="px-3 py-2 mt-2 text-sm font-semibold text-gray-500 uppercase tracking-wider">Admin</div>
                                        
                                        <!-- Admin Users -->
                                        <a href="{{ route('admin.users') }}" class="flex items-center space-x-3 px-3 py-2 rounded-md text-gray-700 hover:bg-gray-100 hover:text-gray-900">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                                            </svg>
                                            <span>Manage Users</span>
                                        </a>
                                        
                                        <!-- Admin Reports -->
                                        <a href="{{ route('admin.reports') }}" class="flex items-center space-x-3 px-3 py-2 rounded-md text-gray-700 hover:bg-gray-100 hover:text-gray-900">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                            </svg>
                                            <span>Reports</span>
                                        </a>
                                    @endif
                                    
                                    <!-- Sign Out -->
                                    <form action="{{ route('logout') }}" method="POST" class="mt-2">
                                        @csrf
                                        <button type="submit" class="flex items-center space-x-3 px-3 py-2 rounded-md text-gray-700 hover:bg-gray-100 hover:text-gray-900 w-full text-left">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                            </svg>
                                            <span>Sign Out</span>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endguest
                    </div>
                </div>
            </div>
        </header>

        <main class="flex-grow overflow-x-hidden max-w-full">
            <section id="content" class="max-w-full">
                @yield('content')
            </section>
        </main>

        <footer>
            <div class="bg-gray-900 text-gray-300 mt-12 z-40">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center md:text-left">
                        <!-- About Section -->
                        <div>
                            <h3 class="text-white font-semibold mb-3">NewsHive</h3>
                            <p class="text-sm">Your source for the latest news and stories from around the world.</p>
                            <p class="text-sm mt-2">Trust us with your news.</p>
                        </div>

                        <div>
                            <img src="{{ asset('NewsHiveLogo.png') }}" 
                                alt="NewsHive Logo" 
                                class="h-24 w-24 mx-auto">
                        </div>

                        <!-- Quick Links -->
                        <div>
                            <h3 class="text-white font-semibold mb-3">Quick Links</h3>
                            <ul class="space-y-2 text-sm">
                                <li><a href="{{ route('main.features') }}" class="button">Main Features</a></li>
                                <li><a href="{{ route('aboutUs') }}" class="hover:text-white transition-colors">About</a></li>
                                <li><a href="{{ route('contacts') }}" class="hover:text-white transition-colors">Contact</a></li>
                            </ul>
                        </div>
                    </div>

                    <div class="border-t border-gray-800 mt-8 pt-6 text-center text-sm">
                        <p>&copy; {{ date('Y') }} NewsHive. All rights reserved.</p>
                    </div>
                </div>
            </div>
        </footer>
    </body>
</html>
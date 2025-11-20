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

        <!-- Scripts -->
        <script src="{{ asset('js/app.js') }}" defer></script>
        @stack('scripts')
    </head>
    <body>
        <main>
            <header class="bg-white border-b border-gray-200">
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
                            <a href="{{ route('home') }}" 
                            class="flex items-center space-x-2 text-gray-700 hover:text-gray-900 transition-colors {{ request()->routeIs('top-news') ? 'text-gray-900 font-medium' : '' }}"
                            title="Top News">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                                </svg>
                                <span class="hidden xl:inline">Top News</span>
                            </a>

                            <a href="{{ route('home') }}" 
                            class="flex items-center space-x-2 text-gray-700 hover:text-gray-900 transition-colors {{ request()->routeIs('recent') ? 'text-gray-900 font-medium' : '' }}"
                            title="Recent">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                                </svg>
                                <span class="hidden xl:inline">Recent</span>
                            </a>

                            <a href="{{ route('home') }}" 
                            class="flex items-center space-x-2 text-gray-700 hover:text-gray-900 transition-colors {{ request()->routeIs('about') ? 'text-gray-900 font-medium' : '' }}"
                            title="About">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <span class="hidden xl:inline">About</span>
                            </a>
                        </nav>

                        <!-- Desktop Search and Sign In Section -->
                        <div class="hidden md:flex items-center space-x-4">
                            <!-- Search Bar -->
                            <div class="relative">
                                <form action="{{ route('home') }}" method="GET">
                                    <input type="text" 
                                        name="q"
                                        placeholder="Search news, tags, or users..." 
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
                                <a href="{{ route('login') }}" 
                                class="px-6 py-2 bg-black text-white rounded-full hover:bg-gray-800 transition-colors font-medium whitespace-nowrap">
                                    Sign In
                                </a>
                            @else
                                <div class="flex items-center space-x-3">
                                    <span class="text-gray-700 hidden lg:inline">{{ Auth::user()->name }}</span>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" 
                                                class="px-6 py-2 bg-black text-white rounded-full hover:bg-gray-800 transition-colors font-medium whitespace-nowrap">
                                            Sign Out
                                        </button>
                                    </form>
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
                            <a href="{{ route('home') }}" 
                            class="flex items-center space-x-3 px-3 py-2 rounded-md text-gray-700 hover:bg-gray-100 hover:text-gray-900 {{ request()->routeIs('top-news') ? 'bg-gray-100 text-gray-900 font-medium' : '' }}">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                                </svg>
                                <span>Top News</span>
                            </a>

                            <a href="{{ route('home') }}" 
                            class="flex items-center space-x-3 px-3 py-2 rounded-md text-gray-700 hover:bg-gray-100 hover:text-gray-900 {{ request()->routeIs('recent') ? 'bg-gray-100 text-gray-900 font-medium' : '' }}">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                                </svg>
                                <span>Recent</span>
                            </a>

                            <a href="{{ route('home') }}" 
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
                                <a href="{{ route('login') }}" 
                                class="block w-full px-4 py-2 text-center bg-black text-white rounded-full hover:bg-gray-800 transition-colors font-medium">
                                    Sign In
                                </a>
                            @else
                                <div class="space-y-2">
                                    <div class="px-3 py-2 text-gray-700 font-medium">
                                        {{ Auth::user()->name }}
                                    </div>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" 
                                                class="block w-full px-4 py-2 text-center bg-black text-white rounded-full hover:bg-gray-800 transition-colors font-medium">
                                            Sign Out
                                        </button>
                                    </form>
                                </div>
                            @endguest
                        </div>
                    </div>
                </div>
            </header>

            <section id="content">
                @yield('content')
            </section>

            <footer>
                <div class="bg-gray-900 text-gray-300 mt-12">
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center md:text-left">
                            <!-- About Section -->
                            <div>
                                <h3 class="text-white font-semibold mb-3">NewsHive</h3>
                                <p class="text-sm">Your source for the latest news and stories from around the world.</p>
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
                                    <li><a href="{{ route('home') }}" class="hover:text-white transition-colors">Main Features</a></li>
                                    <li><a href="{{ route('home') }}" class="hover:text-white transition-colors">About</a></li>
                                    <li><a href="{{ route('home') }}" class="hover:text-white transition-colors">Contact</a></li>
                                </ul>
                            </div>
                        </div>

                        <div class="border-t border-gray-800 mt-8 pt-6 text-center text-sm">
                            <p>&copy; {{ date('Y') }} NewsHive. All rights reserved.</p>
                        </div>
                    </div>
                </div>
            </footer>
        </main>
    </body>
</html>
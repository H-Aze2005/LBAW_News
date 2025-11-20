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

                        <!-- Navigation Links -->
                        <nav class="flex items-center space-x-8">
                            <a href="{{ route('home') }}" 
                            class="flex items-center space-x-2 text-gray-700 hover:text-gray-900 transition-colors {{ request()->routeIs('top-news') ? 'text-gray-900 font-medium' : '' }}">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                                </svg>
                                <span>Top News</span>
                            </a>

                            <a href="{{ route('home') }}" 
                            class="flex items-center space-x-2 text-gray-700 hover:text-gray-900 transition-colors {{ request()->routeIs('recent') ? 'text-gray-900 font-medium' : '' }}">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                                </svg>
                                <span>Recent</span>
                            </a>

                            <a href="{{ route('home') }}" 
                            class="flex items-center space-x-2 text-gray-700 hover:text-gray-900 transition-colors {{ request()->routeIs('about') ? 'text-gray-900 font-medium' : '' }}">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <span>About</span>
                            </a>
                        </nav>

                        <!-- Search and Sign In Section -->
                        <div class="flex items-center space-x-4">
                            <!-- Search Bar -->
                            <div class="relative">
                                <form action="{{ route('home') }}" method="GET">
                                    <input type="text" 
                                        name="q"
                                        placeholder="Search news, tags, or users..." 
                                        class="w-80 px-4 py-2 pl-10 pr-4 text-sm border border-gray-300 rounded-full focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent">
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
                                class="px-6 py-2 bg-black text-white rounded-full hover:bg-gray-800 transition-colors font-medium">
                                    Sign In
                                </a>
                            @else
                                <div class="flex items-center space-x-3">
                                    <span class="text-gray-700">{{ Auth::user()->name }}</span>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" 
                                                class="px-6 py-2 bg-black text-white rounded-full hover:bg-gray-800 transition-colors font-medium">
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
        </main>
    </body>
</html>
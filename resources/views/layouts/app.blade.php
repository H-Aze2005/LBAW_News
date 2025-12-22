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
        <script src="{{ asset('js/article.js') }}" defer></script>
        <script src="{{ asset('js/topicProposal.js') }}" defer></script>
        <script src="{{ asset('js/favourites.js') }}" defer></script>
        @stack('scripts')

    </head>
    <body class="min-h-screen flex flex-col">
        @include('auth.login')
        @include('auth.register')
        @include('auth.setup-username')
        @include('auth.forgot-password')
        @include('auth.change-password')
        <x-navbar />

        <main class="flex-grow overflow-x-hidden max-w-full">
            <div id="content" class="max-w-full">
                @yield('content')
            </div>
        </main>

        <x-footer />
    </body>
</html>
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>403 - Unauthorized Access | NewsHive</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen flex items-center justify-center bg-gray-50 relative overflow-hidden">
    <!-- Decorative Element (Background) -->
    <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
        <svg class="w-96 h-96 text-orange-50" fill="currentColor" viewBox="0 0 24 24">
            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/>
        </svg>
    </div>

    <div class="text-center px-4 relative z-10">
        <!-- 404 Text -->
        <h1 class="text-9xl font-bold text-gray-900 mb-4">403</h1>
        
        <!-- Message -->
        <h2 class="text-3xl font-semibold text-gray-800 mb-4">Unauthorized Access</h2>
        <p class="text-gray-600 text-lg mb-8 max-w-md mx-auto">
            Sorry, the page you dont have the permission to access the page you were looking for.
        </p>

        <!-- Action Buttons -->
        <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
            <a href="{{ route('home') }}" 
               class="px-8 py-3 bg-orange-500 text-white rounded-full font-semibold hover:bg-orange-600 transition-colors shadow-md">
                Go to Homepage
            </a>
            <button onclick="window.history.back()" 
                    class="px-8 py-3 bg-gray-200 text-gray-800 rounded-full font-semibold hover:bg-gray-300 transition-colors">
                Go Back
            </button>
        </div>
    </div>
</body>
</html>
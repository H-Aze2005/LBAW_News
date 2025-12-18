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
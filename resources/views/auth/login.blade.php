<div id="loginModal" class="modal fixed inset-0 z-50 hidden bg-black bg-opacity-50 flex items-center justify-center">
    <div class="w-full max-w-md bg-white dark:bg-gray-800 rounded-lg shadow-md p-8 relative">
        <button class="absolute top-4 right-4 text-gray-500 hover:text-gray-700 dark:hover:text-gray-300" onclick="toggleModal('loginModal')">
            &times;
        </button>
        <h2 class="text-2xl font-bold text-gray-900 dark:text-gray-100 text-center mb-6">Login to Your Account</h2>
        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf

            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300">E-mail</label>
                <input
                    id="email"
                    name="email"
                    type="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    inputmode="email"
                    autocomplete="email"
                    class="mt-1 block w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:ring-orange-500 focus:border-orange-500 dark:bg-gray-700 dark:text-gray-300"
                >
                @error('email')
                    <span class="text-sm text-red-500">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Password</label>
                <input
                    id="password"
                    name="password"
                    type="password"
                    required
                    autocomplete="current-password"
                    class="mt-1 block w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:ring-orange-500 focus:border-orange-500 dark:bg-gray-700 dark:text-gray-300"
                >
                @error('password')
                    <span class="text-sm text-red-500">{{ $message }}</span>
                @enderror
            </div>

            <div class="flex items-center justify-between">
                <label for="remember" class="flex items-center text-sm text-gray-700 dark:text-gray-300 cursor-pointer">
                    <input type="checkbox" id="remember" name="remember" value="1" @checked(old('remember')) class="rounded border-gray-300 dark:border-gray-700 text-orange-500 focus:ring-orange-500">
                    <span class="ml-2">Remember me</span>
                </label>
                <a href="#" class="text-sm text-orange-500 hover:underline">Forgot password?</a>
            </div>

            <button type="submit" class="w-full py-2 px-4 bg-black text-white font-medium rounded-md hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-orange-500">
                Login
            </button>

            <div class="text-center">
                <button onclick="toggleModal('registerModal')" class="text-sm text-orange-500 hover:underline" onclick="toggleModal('registerModal'); toggleModal('loginModal')">
                    Don't have an account? Register
                </button>
            </div>

            @if (session('status'))
                <p class="text-sm text-green-500 mt-2 text-center">{{ session('status') }}</p>
            @endif
        </form>
    </div>
</div>
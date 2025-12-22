<div id="loginModal" class="modal fixed inset-0 z-50 hidden bg-black bg-opacity-50 flex items-center justify-center">
    <div class="w-full max-w-md bg-white rounded-lg shadow-md p-8 relative">
        <button class="absolute top-4 right-4 text-gray-500 hover:text-gray-700" onclick="toggleModal('loginModal')">
            &times;
        </button>
        <h2 class="text-2xl font-bold text-gray-900 text-center mb-6">Login to Your Account</h2>
        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            <input type="hidden" name="_token" value="{{ csrf_token() }}">

            <div>
                <label for="email" class="block text-sm font-medium text-gray-700">E-mail</label>
                <input
                    id="email"
                    name="email"
                    type="email"
                    value="{{ old('email') }}"
                    required
                    inputmode="email"
                    autocomplete="email"
                    class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-orange-500 focus:border-orange-500 bg-white text-gray-900"
                >
                @error('email')
                    <span class="text-sm text-red-500">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                <div class="relative">
                    <input
                        id="password"
                        name="password"
                        type="password"
                        required
                        autocomplete="current-password"
                        class="mt-1 block w-full px-4 py-2 pr-10 border border-gray-300 rounded-md shadow-sm focus:ring-orange-500 focus:border-orange-500 bg-white text-gray-900"
                    >
                    <button type="button" onclick="togglePasswordVisibility('password')" class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-500 hover:text-gray-700 mt-0.5">
                        <svg id="password_eye_open" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                        <svg id="password_eye_closed" class="w-5 h-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                        </svg>
                    </button>
                </div>
                @error('password')
                    <span class="text-sm text-red-500">{{ $message }}</span>
                @enderror
            </div>

            <div class="flex items-center justify-between">
                <label for="remember" class="flex items-center text-sm text-gray-700 cursor-pointer">
                    <input type="checkbox" id="remember" name="remember" value="1" @checked(old('remember')) class="rounded border-gray-300 text-orange-500 focus:ring-orange-500">
                    <span class="ml-2">Remember me</span>
                </label>
                <a href="#" onclick="toggleModal('forgotPasswordModal');" class="text-sm text-orange-500 hover:underline">Forgot password?</a>
            </div>

            <button type="submit" class="w-full py-2 px-4 bg-black text-white font-medium rounded-md hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-orange-500">
                Login
            </button>

            <div class="relative flex items-center justify-center my-4">
                <div class="border-t border-gray-300 w-full"></div>
                <span class="px-3 text-sm text-gray-500 bg-white">OR</span>
                <div class="border-t border-gray-300 w-full"></div>
            </div>

            <a href="{{ route('google-auth') }}" class="w-full flex items-center justify-center gap-3 py-2 px-4 bg-white text-gray-700 font-medium rounded-md border border-gray-300 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-orange-500 transition-colors">
                <svg class="w-5 h-5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
                    <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                    <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/>
                    <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
                </svg>
                Continue with Google
            </a>

            <div class="text-center">
                <button onclick="toggleModal('registerModal')" class="text-sm text-orange-500 hover:underline">
                    Don't have an account? Register
                </button>
            </div>

            @if (session('status'))
                <p class="text-sm text-green-500 mt-2 text-center">{{ session('status') }}</p>
            @endif
        </form>
    </div>
</div>
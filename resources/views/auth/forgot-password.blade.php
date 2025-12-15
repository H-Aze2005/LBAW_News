<div id="forgotPasswordModal" class="modal fixed inset-0 z-50 hidden bg-black bg-opacity-50 flex items-center justify-center">
    <div class="w-full max-w-md bg-white dark:bg-gray-800 rounded-lg shadow-md p-8 relative">
        <button class="absolute top-4 right-4 text-gray-500 hover:text-gray-700 dark:hover:text-gray-300" onclick="toggleModal('forgotPasswordModal')">
            &times;
        </button>
        <h2 class="text-2xl font-bold text-gray-900 dark:text-gray-100 text-center mb-6">Forgot Password</h2>
        <p class="text-sm text-gray-600 dark:text-gray-400 text-center mb-6">
            Enter your email address and we'll send you a temporary password.
        </p>
        
        <form method="POST" action="{{ route('password.reset') }}" class="space-y-4">
            @csrf

            <div>
                <label for="forgot-email" class="block text-sm font-medium text-gray-700 dark:text-gray-300">E-mail</label>
                <input
                    id="forgot-email"
                    name="email"
                    type="email"
                    required
                    autofocus
                    inputmode="email"
                    autocomplete="email"
                    class="mt-1 block w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:ring-orange-500 focus:border-orange-500 dark:bg-gray-700 dark:text-gray-300"
                    placeholder="your-email@example.com"
                >
                @error('email')
                    <span class="text-sm text-red-500">{{ $message }}</span>
                @enderror
            </div>

            <button type="submit" class="w-full py-2 px-4 bg-orange-500 text-white font-medium rounded-md hover:bg-orange-600 focus:outline-none focus:ring-2 focus:ring-orange-500">
                Send Reset Password
            </button>

            <div class="text-center">
                <button type="button" onclick="toggleModal('forgotPasswordModal'); toggleModal('loginModal');" class="text-sm text-orange-500 hover:underline">
                    Back to Login
                </button>
            </div>
        </form>
    </div>
</div>

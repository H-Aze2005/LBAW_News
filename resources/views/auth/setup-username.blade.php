<!-- Username Setup Modal - shown when OAuth user logs in for the first time -->
@php
    $needsUsername = auth()->check() && empty(auth()->user()->username);
    $showModal = session('showUsernameModal') || $errors->has('username') || $needsUsername;
@endphp
<div id="usernameSetupModal" class="modal fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50" style="display: {{ $showModal ? 'flex' : 'none' }};">
    <div class="w-full max-w-md bg-white dark:bg-gray-800 rounded-lg shadow-md p-8 relative">
        <h2 class="text-2xl font-bold text-gray-900 dark:text-gray-100 text-center mb-4">Complete Your Profile</h2>
        <p class="text-sm text-gray-600 dark:text-gray-400 text-center mb-6">
            Welcome! Please choose a username to complete your account setup.
        </p>
        
        <form method="POST" action="{{ route('setup-username') }}" class="space-y-4">
            @csrf

            <div>
                <label for="username" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Username</label>
                <input
                    id="username"
                    type="text"
                    name="username"
                    value="{{ old('username') }}"
                    required
                    autofocus
                    autocomplete="username"
                    pattern="[a-zA-Z0-9_]+"
                    title="Username can only contain letters, numbers, and underscores"
                    class="mt-1 block w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:ring-orange-500 focus:border-orange-500 dark:bg-gray-700 dark:text-gray-300"
                    placeholder="Choose a unique username"
                >
                <span id="usernameAvailability" class="text-sm mt-1 block"></span>
                @error('username')
                    <span class="text-sm text-red-500">{{ $message }}</span>
                @enderror
            </div>

            <button type="submit" class="w-full py-2 px-4 bg-black text-white font-medium rounded-md hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-orange-500">
                Continue
            </button>
        </form>
    </div>
</div>

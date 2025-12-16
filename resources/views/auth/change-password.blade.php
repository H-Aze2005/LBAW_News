<div id="changePasswordModal" class="modal fixed inset-0 z-50 hidden bg-black bg-opacity-50 flex items-center justify-center">
    <div class="w-full max-w-md bg-white dark:bg-gray-800 rounded-lg shadow-md p-8 relative">
        <button class="absolute top-4 right-4 text-gray-500 hover:text-gray-700 dark:hover:text-gray-300" onclick="toggleModal('changePasswordModal')">
            &times;
        </button>
        <h2 class="text-2xl font-bold text-gray-900 dark:text-gray-100 text-center mb-6">Change Password</h2>
        
        <form id="change-password-form" class="space-y-4">
            @csrf
            <div id="password-message" class="hidden p-3 rounded text-sm"></div>
            
            <div>
                <label for="current_password" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Current Password</label>
                <input
                    id="current_password"
                    type="password"
                    name="current_password"
                    required
                    class="mt-1 block w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:ring-orange-500 focus:border-orange-500 dark:bg-gray-700 dark:text-gray-300"
                >
                <span id="current-password-error" class="text-sm text-red-500 hidden"></span>
            </div>
            
            <div>
                <label for="new_password" class="block text-sm font-medium text-gray-700 dark:text-gray-300">New Password</label>
                <input
                    id="new_password"
                    type="password"
                    name="new_password"
                    required
                    class="mt-1 block w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:ring-orange-500 focus:border-orange-500 dark:bg-gray-700 dark:text-gray-300"
                >
                <span id="new-password-error" class="text-sm text-red-500 hidden"></span>
            </div>
            
            <div>
                <label for="new_password_confirmation" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Confirm New Password</label>
                <input
                    id="new_password_confirmation"
                    type="password"
                    name="new_password_confirmation"
                    required
                    class="mt-1 block w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:ring-orange-500 focus:border-orange-500 dark:bg-gray-700 dark:text-gray-300"
                >
                <span id="confirm-password-error" class="text-sm text-red-500 hidden"></span>
            </div>
            
            <div class="flex gap-3 pt-2">
                <button
                    type="button"
                    onclick="toggleModal('changePasswordModal')"
                    class="flex-1 px-4 py-2 bg-gray-200 dark:bg-gray-700 text-gray-800 dark:text-gray-300 rounded-md hover:bg-gray-300 dark:hover:bg-gray-600 transition"
                >
                    Cancel
                </button>
                <button
                    type="submit"
                    class="flex-1 px-4 py-2 bg-orange-500 text-white rounded-md hover:bg-orange-600 transition"
                >
                    Change Password
                </button>
            </div>
        </form>
    </div>
</div>

/**
 * Admin Dashboard JavaScript
 */

/**
 * Initialize search and filter functionality
 */
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchUsers');
    const statusFilter = document.getElementById('filterStatus');
    const tableBody = document.querySelector('tbody');
    const pagination = document.querySelector('.px-6.py-4.border-t');

    let searchTimeout;

    // Ajax search
    function performSearch() {
        const searchValue = searchInput?.value || '';
        const statusValue = statusFilter?.value || '';

        const data = {};
        if (searchValue) data.search = searchValue;
        if (statusValue) data.status = statusValue;

        // Build URL with query params
        const params = new URLSearchParams(data);
        const url = `/admin/users?${params.toString()}`;

        // Show loading indicator with spinner
        if (tableBody) {
            tableBody.style.opacity = '0.5';
            tableBody.style.pointerEvents = 'none';
            tableBody.style.position = 'relative';
            
            const spinner = document.createElement('div');
            spinner.id = 'loadingSpinner';
            spinner.className = 'absolute inset-0 flex items-center justify-center bg-white bg-opacity-75';
            spinner.innerHTML = '<div class="animate-spin rounded-full h-12 w-12 border-b-2 border-orange-600"></div>';
            tableBody.parentElement.style.position = 'relative';
            tableBody.parentElement.appendChild(spinner);
        }

        // Use GET request with custom headers for AJAX
        fetch(url, {
            method: 'GET',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
        .then(response => {
            if (!response.ok) throw new Error('Request failed');
            return response.json();
        })
        .then(updateTable)
        .catch(error => {
            console.error('Search error:', error);
            showToast('Search failed. Please try again.', 'error');
        })
        .finally(() => {
            // Remove loading indicator and spinner
            if (tableBody) {
                tableBody.style.opacity = '1';
                tableBody.style.pointerEvents = 'auto';
                
                const spinner = document.getElementById('loadingSpinner');
                if (spinner) {
                    spinner.remove();
                }
            }
        });
    }

    /**
     * Update table with server-rendered HTML (more efficient than building in JS)
     */
    function updateTable(data) {
        if (!tableBody || !data.html) return;
        
        // Simply replace innerHTML with server-rendered component HTML
        tableBody.innerHTML = data.html;

        // Update pagination if present
        if (pagination && data.pagination) {
            pagination.innerHTML = data.pagination;
        }
    }

    // Debounced search (300ms - only search after user stops typing)
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(performSearch, 300);
        });
    }

    // Immediate status filter
    if (statusFilter) {
        statusFilter.addEventListener('change', performSearch);
    }
});

/**
 * Block a user
 */
function blockUser(userId) {
    const icon = '<svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"></path></svg>';
    
    showConfirmModal(
        'Block User',
        'Are you sure you want to block this user? They will no longer be able to access their account.',
        'Block User',
        'bg-red-600 hover:bg-red-700',
        icon,
        () => {
            sendAjaxRequest(
                'POST',
                `/admin/users/${userId}/block`,
                null,
                (data) => {
                    if (data.success) {
                        showToast('User blocked successfully', 'success');
                        setTimeout(() => location.reload(), 1000);
                    } else {
                        showToast(data.error || 'Failed to block user', 'error');
                    }
                }
            );
        }
    );
}
/**
 * 
 * Soft-delete a user 
 */

function deleteUser(userId) {
    const icon = '<svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>';
    
    showConfirmModal(
        'Delete User',
        'Are you sure you want to delete this user?',
        'Delete User',
        'bg-red-600 hover:bg-red-700',
        icon,
        () => {
            sendAjaxRequest(
                'PUT',
                `/admin/users/${userId}/delete`,
                null,
                (data) => {
                    if (data.success) {
                        showToast('User deleted successfully', 'success');
                        setTimeout(() => location.reload(), 1000);
                    } else {
                        showToast(data.error || 'Failed to delete user', 'error');
                    }
                }
            );
        }
    );
}



/**
 * Unblock a user
 */
function unblockUser(userId) {
    const icon = '<svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>';
    
    showConfirmModal(
        'Unblock User',
        'Are you sure you want to unblock this user? They will regain access to their account.',
        'Unblock User',
        'bg-green-600 hover:bg-green-700',
        icon,
        () => {
            sendAjaxRequest(
                'POST',
                `/admin/users/${userId}/unblock`,
                null,
                (data) => {
                    if (data.success) {
                        showToast('User unblocked successfully', 'success');
                        setTimeout(() => location.reload(), 1000);
                    } else {
                        showToast(data.error || 'Failed to unblock user', 'error');
                    }
                }
            );
        }
    );
}

/**
 * Promote a user to admin
 */
function promoteToAdmin(userId) {
    const icon = '<svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path></svg>';
    
    showConfirmModal(
        'Promote to Admin',
        'Are you sure you want to promote this user to admin? They will gain full administrative privileges.',
        'Promote User',
        'bg-orange-500 hover:bg-orange-600',
        icon,
        () => {
            sendAjaxRequest(
                'POST',
                `/admin/users/${userId}/promote-admin`,
                null,
                (data) => {
                    if (data.success) {
                        showToast('User promoted to admin successfully', 'success');
                        setTimeout(() => location.reload(), 1000);
                    } else {
                        showToast(data.error || 'Failed to promote user', 'error');
                    }
                }
            );
        }
    );
}



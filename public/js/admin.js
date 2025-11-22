/**
 * Admin Dashboard JavaScript
 */

/**
 * Block a user
 */
function blockUser(userId) {
    if (!confirm('Are you sure you want to block this user?')) return;

    fetch(`/admin/users/${userId}/block`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert(data.error || 'Failed to block user');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred');
    });
}

/**
 * Unblock a user
 */
function unblockUser(userId) {
    if (!confirm('Are you sure you want to unblock this user?')) return;

    fetch(`/admin/users/${userId}/unblock`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert(data.error || 'Failed to unblock user');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred');
    });
}

/**
 * Promote a user to admin
 */
function promoteToAdmin(userId) {
    if (!confirm('Are you sure you want to promote this user to admin?')) return;

    fetch(`/admin/users/${userId}/promote-admin`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert(data.error || 'Failed to promote user');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred');
    });
}

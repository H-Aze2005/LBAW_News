// Notification dropdown functionality
document.addEventListener('DOMContentLoaded', function() {
    const notificationBell = document.getElementById('notification-bell');
    const notificationDropdown = document.getElementById('notification-dropdown');
    const notificationCount = document.getElementById('notification-count');
    const notificationList = document.getElementById('notification-list');
    const markAllReadBtn = document.getElementById('mark-all-read');

    // Mobile elements
    const notificationBellMobile = document.getElementById('notification-bell-mobile');
    const notificationDropdownMobile = document.getElementById('notification-dropdown-mobile');
    const notificationCountMobile = document.getElementById('notification-count-mobile');
    const notificationListMobile = document.getElementById('notification-list-mobile');
    const markAllReadBtnMobile = document.getElementById('mark-all-read-mobile');

    if (!notificationBell && !notificationBellMobile) return;

    // Toggle desktop dropdown
    if (notificationBell) {
        notificationBell.addEventListener('click', function(e) {
            e.stopPropagation();
            notificationDropdown.classList.toggle('hidden');
            
            if (!notificationDropdown.classList.contains('hidden')) {
                loadNotifications('desktop');
            }
        });
    }

    // Toggle mobile dropdown
    if (notificationBellMobile) {
        notificationBellMobile.addEventListener('click', function(e) {
            e.stopPropagation();
            notificationDropdownMobile.classList.toggle('hidden');
            
            if (!notificationDropdownMobile.classList.contains('hidden')) {
                loadNotifications('mobile');
            }
        });
    }

    // Close dropdown when clicking outside
    document.addEventListener('click', function(e) {
        if (notificationDropdown && !notificationDropdown.contains(e.target) && !notificationBell.contains(e.target)) {
            notificationDropdown.classList.add('hidden');
        }
        if (notificationDropdownMobile && !notificationDropdownMobile.contains(e.target) && !notificationBellMobile.contains(e.target)) {
            notificationDropdownMobile.classList.add('hidden');
        }
    });

    // Mark all as read - Desktop
    if (markAllReadBtn) {
        markAllReadBtn.addEventListener('click', function(e) {
            e.preventDefault();
            markAllAsRead();
        });
    }

    // Mark all as read - Mobile
    if (markAllReadBtnMobile) {
        markAllReadBtnMobile.addEventListener('click', function(e) {
            e.preventDefault();
            markAllAsRead();
        });
    }

    // Load notifications
    function loadNotifications(view = 'desktop') {
        const targetList = view === 'mobile' ? notificationListMobile : notificationList;
        
        fetch('/notifications/data', {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            updateNotificationCount(data.unread_count);
            displayNotifications(data.notifications, view);
        })
        .catch(error => {
            console.error('Error loading notifications:', error);
            if (targetList) {
                targetList.innerHTML = '<div class="px-4 py-3 text-sm text-gray-500">Error loading notifications</div>';
            }
        });
    }

    // Display notifications
    function displayNotifications(notifications, view = 'desktop') {
        const targetList = view === 'mobile' ? notificationListMobile : notificationList;
        
        if (!targetList) return;
        
        if (notifications.length === 0) {
            targetList.innerHTML = '<div class="px-4 py-8 text-center text-sm text-gray-500">No notifications</div>';
            return;
        }

        targetList.innerHTML = notifications.map(notification => {
            const isRead = notification.is_read;
            const bgClass = isRead ? 'bg-white' : 'bg-orange-50';
            const date = new Date(notification.created_at);
            const timeAgo = getTimeAgo(date);
            
            return `
                <div class="notification-item ${bgClass} border-b border-gray-100 hover:bg-gray-50 transition-colors cursor-pointer ${isRead ? 'read' : 'unread'}" 
                     data-id="${notification.id}"
                     data-read="${isRead}">
                    <div class="px-4 py-3">
                        <div class="flex items-start justify-between">
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center space-x-2 mb-1">
                                    ${!isRead ? '<span class="w-2 h-2 bg-orange-500 rounded-full flex-shrink-0"></span>' : ''}
                                    <p class="text-sm font-semibold text-gray-900 truncate">${escapeHtml(notification.title)}</p>
                                </div>
                                <p class="text-sm text-gray-600 mb-1">${escapeHtml(notification.message)}</p>
                                <p class="text-xs text-gray-500">${timeAgo}</p>
                            </div>
                        </div>
                    </div>
                </div>
            `;
        }).join('');

        // Add click handlers to mark as read
        document.querySelectorAll('.notification-item').forEach(item => {
            item.addEventListener('click', function() {
                const notificationId = this.dataset.id;
                const isRead = this.dataset.read === 'true';
                
                if (!isRead) {
                    markAsRead(notificationId);
                }
            });
        });
    }

    // Mark notification as read
    function markAsRead(notificationId) {
        fetch(`/notifications/${notificationId}/read`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                loadNotifications(); // Reload to update UI
            }
        })
        .catch(error => console.error('Error marking notification as read:', error));
    }

    // Mark all as read
    function markAllAsRead() {
        fetch('/notifications/read-all', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                loadNotifications(); // Reload to update UI
            }
        })
        .catch(error => console.error('Error marking all as read:', error));
    }

    // Update notification count
    function updateNotificationCount(count) {
        // Desktop count
        if (notificationCount) {
            if (count > 0) {
                notificationCount.textContent = count > 99 ? '99+' : count;
                notificationCount.classList.remove('hidden');
            } else {
                notificationCount.classList.add('hidden');
            }
        }
        
        // Mobile count
        if (notificationCountMobile) {
            if (count > 0) {
                notificationCountMobile.textContent = count > 99 ? '99+' : count;
                notificationCountMobile.classList.remove('hidden');
            } else {
                notificationCountMobile.classList.add('hidden');
            }
        }
    }

    // Escape HTML to prevent XSS
    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    // Get relative time
    function getTimeAgo(date) {
        const seconds = Math.floor((new Date() - date) / 1000);
        
        let interval = Math.floor(seconds / 31536000);
        if (interval >= 1) return interval + ' year' + (interval > 1 ? 's' : '') + ' ago';
        
        interval = Math.floor(seconds / 2592000);
        if (interval >= 1) return interval + ' month' + (interval > 1 ? 's' : '') + ' ago';
        
        interval = Math.floor(seconds / 86400);
        if (interval >= 1) return interval + ' day' + (interval > 1 ? 's' : '') + ' ago';
        
        interval = Math.floor(seconds / 3600);
        if (interval >= 1) return interval + ' hour' + (interval > 1 ? 's' : '') + ' ago';
        
        interval = Math.floor(seconds / 60);
        if (interval >= 1) return interval + ' minute' + (interval > 1 ? 's' : '') + ' ago';
        
        return 'Just now';
    }

    // Initial load of notification count
    if (notificationBell) {
        loadNotifications('desktop');
    } else if (notificationBellMobile) {
        loadNotifications('mobile');
    }

    // Periodically check for new notifications (every 30 seconds)
    setInterval(function() {
        const desktopHidden = !notificationDropdown || notificationDropdown.classList.contains('hidden');
        const mobileHidden = !notificationDropdownMobile || notificationDropdownMobile.classList.contains('hidden');
        
        if (desktopHidden && mobileHidden) {
            fetch('/notifications/data', {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                updateNotificationCount(data.unread_count);
            })
            .catch(error => console.error('Error checking notifications:', error));
        }
    }, 30000);
});

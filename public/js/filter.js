/**
 * Apply active styling to the selected filter button
 * @param {string} activeFilter - The filter to activate ('relevance', 'recent', or 'popular')
 */
function setActiveFilter(activeFilter) {
    // Get all filter buttons
    const filterButtons = document.querySelectorAll('.filter-btn');
    
    // Define the classes for inactive and active states
    const inactiveClasses = ['border', 'text-gray-700', 'hover:bg-gray-100'];
    const activeClasses = ['bg-black', 'text-white'];
    
    filterButtons.forEach(button => {
        const filterType = button.getAttribute('data-filter');
        
        if (filterType === activeFilter) {
            // Remove inactive classes and add active classes
            button.classList.remove(...inactiveClasses);
            button.classList.add(...activeClasses);
        } else {
            // Remove active classes and add inactive classes
            button.classList.remove(...activeClasses);
            button.classList.add(...inactiveClasses);
        }
    });
    
}

// Initialize filter on page load
document.addEventListener('DOMContentLoaded', function() {
    const filterContainer = document.getElementById('filter-buttons');
    
    if (filterContainer) {
        const activeFilter = filterContainer.getAttribute('data-active-filter');
        setActiveFilter(activeFilter);
    }
});

// Make the function available globally
window.setActiveFilter = setActiveFilter;

// View toggle with localStorage persistence
document.addEventListener('DOMContentLoaded', function() {
    const compactBtn = document.getElementById('compact-view-btn');
    const fullBtn = document.getElementById('full-view-btn');
    const compactViews = document.querySelectorAll('.compact-view');
    const fullViews = document.querySelectorAll('.full-view');

    // Check if buttons exist (only on pages that have them)
    if (!compactBtn || !fullBtn) return;

    function switchToCompact() {
        compactViews.forEach(view => view.classList.remove('hidden'));
        fullViews.forEach(view => view.classList.add('hidden'));
        compactBtn.classList.add('bg-gray-200');
        fullBtn.classList.remove('bg-gray-200');
        // Save preference
        localStorage.setItem('articleView', 'compact');
    }

    function switchToFull() {
        compactViews.forEach(view => view.classList.add('hidden'));
        fullViews.forEach(view => view.classList.remove('hidden'));
        compactBtn.classList.remove('bg-gray-200');
        fullBtn.classList.add('bg-gray-200');
        // Save preference
        localStorage.setItem('articleView', 'full');
    }

    // Restore saved view preference on page load
    const savedView = localStorage.getItem('articleView') || 'compact';
    if (savedView === 'full') {
        switchToFull();
    } else {
        switchToCompact();
    }

    compactBtn.addEventListener('click', switchToCompact);
    fullBtn.addEventListener('click', switchToFull);
});

// Mobile filter modal
document.addEventListener('DOMContentLoaded', function() {
    const filterToggle = document.getElementById('mobile-filter-toggle');
    const filterModal = document.getElementById('filter-modal');
    const closeFilter = document.getElementById('close-filter-modal');

    if (filterToggle && filterModal) {
        filterToggle.addEventListener('click', () => {
            filterModal.classList.remove('hidden');
        });

        closeFilter.addEventListener('click', () => {
            filterModal.classList.add('hidden');
        });

        // Close on backdrop click
        filterModal.addEventListener('click', (e) => {
            if (e.target === filterModal) {
                filterModal.classList.add('hidden');
            }
        });
    }
});
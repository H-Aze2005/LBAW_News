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
        console.log(activeFilter);
    }
});

// Make the function available globally
window.setActiveFilter = setActiveFilter;
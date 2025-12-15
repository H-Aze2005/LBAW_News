/**
 * AJAX Search functionality for NewsHive
 */

let searchTimeout = null;
const SEARCH_DELAY = 300; // milliseconds

/**
 * Initialize search functionality
 */
function initializeSearch() {
    const searchInputs = document.querySelectorAll('input[name="q"]');
    
    searchInputs.forEach(input => {
        // Add input event listener for live search
        input.addEventListener('input', function(e) {
            clearTimeout(searchTimeout);
            const query = e.target.value.trim();
            
            if (query.length >= 2) {
                searchTimeout = setTimeout(() => {
                    performSearch(query);
                }, SEARCH_DELAY);
            } else if (query.length === 0) {
                hideSearchResults();
            }
        });
        
        // Handle form submission
        input.closest('form').addEventListener('submit', function(e) {
            e.preventDefault();
            const query = input.value.trim();
            if (query.length >= 2) {
                window.location.href = `/search?q=${encodeURIComponent(query)}&tab=articles`;
            }
        });
    });
}

/**
 * Perform AJAX search request
 */
async function performSearch(query) {
    try {
        const response = await fetch(`/api/search?q=${encodeURIComponent(query)}`, {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        });

        if (!response.ok) {
            throw new Error('Search request failed');
        }

        const data = await response.json();
        displaySearchResults(data, query);
    } catch (error) {
        console.error('Search error:', error);
    }
}

/**
 * Display search results in a dropdown
 */
function displaySearchResults(data, query) {
    const searchInput = document.querySelector('input[name="q"]');
    const existingDropdown = document.getElementById('search-results-dropdown');
    
    // Remove existing dropdown
    if (existingDropdown) {
        existingDropdown.remove();
    }

    // Create dropdown
    const dropdown = document.createElement('div');
    dropdown.id = 'search-results-dropdown';
    dropdown.className = 'absolute top-full left-0 right-0 mt-2 bg-white border border-gray-300 rounded-lg shadow-lg max-h-96 overflow-y-auto z-50';

    let html = '';

    // Articles section
    if (data.articles && data.articles.length > 0) {
        html += '<div class="p-3 border-b border-gray-200"><h3 class="text-sm font-semibold text-gray-700">Articles</h3></div>';
        data.articles.slice(0, 5).forEach(article => {
            html += `
                <a href="/articles/${article.id}" class="block px-4 py-3 hover:bg-gray-50 transition">
                    <h4 class="font-medium text-gray-900">${highlightQuery(article.title, query)}</h4>
                    <p class="text-sm text-gray-600 mt-1">${highlightQuery(truncate(article.summary, 100), query)}</p>
                </a>
            `;
        });
    }

    // Users section
    if (data.users && data.users.length > 0) {
        html += '<div class="p-3 border-b border-gray-200 mt-2"><h3 class="text-sm font-semibold text-gray-700">Users</h3></div>';
        data.users.slice(0, 3).forEach(user => {
            html += `
                <a href="/users/${user.id}" class="block px-4 py-3 hover:bg-gray-50 transition">
                    <div class="flex items-center gap-3">
                        <img src="${user.profile_image || '/img/default_profile.png'}" 
                             alt="${user.name}" 
                             class="w-8 h-8 rounded-full object-cover">
                        <div>
                            <h4 class="font-medium text-gray-900">${highlightQuery(user.name, query)}</h4>
                            <p class="text-sm text-gray-600">@${user.username}</p>
                        </div>
                    </div>
                </a>
            `;
        });
    }

    // "View all results" link
    if (html) {
        html += `
            <a href="/search?q=${encodeURIComponent(query)}&tab=articles" 
               class="block px-4 py-3 text-center text-blue-600 hover:bg-gray-50 font-medium border-t">
                View all results for "${query}"
            </a>
        `;
    } else {
        html = '<div class="px-4 py-6 text-center text-gray-500">No results found</div>';
    }

    dropdown.innerHTML = html;
    
    // Position dropdown relative to search input
    const searchContainer = searchInput.closest('.relative');
    if (searchContainer) {
        searchContainer.appendChild(dropdown);
    }

    // Close dropdown when clicking outside
    setTimeout(() => {
        document.addEventListener('click', closeSearchDropdown);
    }, 100);
}

/**
 * Hide search results dropdown
 */
function hideSearchResults() {
    const dropdown = document.getElementById('search-results-dropdown');
    if (dropdown) {
        dropdown.remove();
    }
}

/**
 * Close dropdown when clicking outside
 */
function closeSearchDropdown(e) {
    const dropdown = document.getElementById('search-results-dropdown');
    const searchInput = document.querySelector('input[name="q"]');
    
    if (dropdown && !dropdown.contains(e.target) && e.target !== searchInput) {
        hideSearchResults();
        document.removeEventListener('click', closeSearchDropdown);
    }
}

/**
 * Highlight search query in text
 */
function highlightQuery(text, query) {
    if (!text || !query) return text || '';
    const regex = new RegExp(`(${escapeRegex(query)})`, 'gi');
    return text.replace(regex, '<mark class="bg-yellow-200">$1</mark>');
}

/**
 * Escape special regex characters
 */
function escapeRegex(string) {
    return string.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
}

/**
 * Truncate text to specified length
 */
function truncate(text, length) {
    if (!text) return '';
    return text.length > length ? text.substring(0, length) + '...' : text;
}

// Initialize when DOM is ready
document.addEventListener('DOMContentLoaded', initializeSearch);

// Filter sidebar toggle for mobile/tablet
document.addEventListener('DOMContentLoaded', function() {
    const filterToggle = document.getElementById('mobile-filter-toggle');
    const filterOverlay = document.getElementById('filter-sidebar-overlay');
    const filterDrawer = document.getElementById('filter-sidebar-drawer');
    const closeFilter = document.getElementById('close-filter-sidebar');

    if (filterToggle && filterOverlay && filterDrawer) {
        function openFilterSidebar() {
            filterOverlay.classList.remove('hidden');
            setTimeout(() => {
                filterDrawer.classList.remove('-translate-x-full');
            }, 10);
        }

        function closeFilterSidebar() {
            filterDrawer.classList.add('-translate-x-full');
            setTimeout(() => {
                filterOverlay.classList.add('hidden');
            }, 300);
        }

        filterToggle.addEventListener('click', openFilterSidebar);
        closeFilter.addEventListener('click', closeFilterSidebar);

        // Close on backdrop click
        filterOverlay.addEventListener('click', (e) => {
            if (e.target === filterOverlay) {
                closeFilterSidebar();
            }
        });
    }
});
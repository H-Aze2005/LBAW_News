document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchReports');
    const statusFilter = document.getElementById('filterStatusReports');
    const tableBody = document.querySelector('tbody');
    const pagination = document.querySelector('.px-6.py-4.border-t');

    let searchTimeout;

    // Perform AJAX search/filter
    function performSearch() {
        const searchValue = searchInput?.value || '';
        const statusValue = statusFilter?.value || '';

        const data = {};
        if (searchValue) data.search = searchValue;
        if (statusValue) data.status = statusValue;

        const params = new URLSearchParams(data);
        const url = `/admin/reports?${params.toString()}`;

        // Show loading indicator
        if (tableBody) {
            tableBody.style.opacity = '0.5';
            tableBody.style.pointerEvents = 'none';
            
            const spinner = document.createElement('div');
            spinner.id = 'loadingSpinner';
            spinner.className = 'absolute inset-0 flex items-center justify-center bg-white bg-opacity-75';
            spinner.innerHTML = '<div class="animate-spin rounded-full h-12 w-12 border-b-2 border-orange-600"></div>';
            
            tableBody.parentElement.style.position = 'relative';
            tableBody.parentElement.appendChild(spinner);
        }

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
            alert('Search failed. Please try again.'); // Simple fallback toast
        })
        .finally(() => {
            // Remove loading indicator
            if (tableBody) {
                tableBody.style.opacity = '1';
                tableBody.style.pointerEvents = 'auto';
                const spinner = document.getElementById('loadingSpinner');
                if (spinner) spinner.remove();
            }
        });
    }

    // Update table with server-rendered HTML
    function updateTable(data) {
        if (!tableBody || !data.html) return;

        tableBody.innerHTML = data.html;

        if (pagination && data.pagination) {
            pagination.innerHTML = data.pagination;
        }
    }

    // Debounce search input (300ms)
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(performSearch, 300);
        });
    }

    // Immediate filter for status select
    if (statusFilter) {
        statusFilter.addEventListener('change', performSearch);
    }
});
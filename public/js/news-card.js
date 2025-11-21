// Function to open the share modal
function openShareModal(articleId) {
    const modal = document.getElementById(`share-modal-${articleId}`);
    if (modal) {
        modal.classList.remove('hidden');
    }
}

// Function to close the share modal
function closeShareModal(articleId) {
    const modal = document.getElementById(`share-modal-${articleId}`);
    if (modal) {
        modal.classList.add('hidden');
    }
}

function copyToClipboard(link) {
    navigator.clipboard.writeText(link).then(() => {
    }).catch(err => {
        console.error('Failed to copy link: ', err);
    });
}

async function toggleFavorite(articleId) {
    const button = document.querySelector(`button[onclick="toggleFavorite(${articleId})"]`);
    const isFavorited = button.classList.contains('text-orange-600');
    const url = `/articles/${articleId}/favorite`;

    try {
        if (isFavorited) {
            await sendAjaxRequest('DELETE', url, null);
            button.classList.remove('text-orange-600');
            button.classList.add('text-gray-500');
        } else {
            await sendAjaxRequest('POST', url, null);
            button.classList.remove('text-gray-500');
            button.classList.add('text-orange-600');
        }
    } catch (error) {
        console.error('Failed to toggle favorite:', error);
    }
}

document.addEventListener('DOMContentLoaded', () => {
    // Attach event listeners to all share buttons
    document.querySelectorAll('.share-button').forEach(button => {
        const articleId = button.getAttribute('data-article-id');
        button.addEventListener('click', () => openShareModal(articleId));
    });

    // Attach event listeners to all close buttons in modals
    document.querySelectorAll('[id^="share-modal-"]').forEach(modal => {
        const articleId = modal.id.split('-').pop();
        modal.querySelector('button').addEventListener('click', () => closeShareModal(articleId));
    });
});

// Attach functions to the global window object
window.openShareModal = openShareModal;
window.closeShareModal = closeShareModal;
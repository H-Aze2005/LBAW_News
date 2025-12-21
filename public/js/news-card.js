// Function to open the share modal
function openShareModal(viewType, articleId) {
    const modal = document.getElementById(`share-modal-${viewType}-${articleId}`);
    if (modal) {
        modal.classList.remove('hidden');
    }
}

// Function to close the share modal
function closeShareModal(viewType, articleId) {
    const modal = document.getElementById(`share-modal-${viewType}-${articleId}`);
    if (modal) {
        modal.classList.add('hidden');
    }
}

function copyToClipboard(link) {
    // Get the article ID and view type from the button that triggered this
    const activeModal = document.querySelector('[id^="share-modal-"]:not(.hidden)');
    let articleId, viewType;
    
    if (activeModal) {
        const modalId = activeModal.id;
        const parts = modalId.split('-');
        viewType = parts[2]; // 'full' or 'compact'
        articleId = parts[3]; // article ID
    }
    
    navigator.clipboard.writeText(link).then(() => {
        // Close the share modal if we found one
        if (articleId && viewType) {
            closeShareModal(viewType, articleId);
        }
        
        // Create and show a temporary "Copied!" message in the center with orange color
        const message = document.createElement('div');
        message.textContent = 'Link copied!';
        message.className = 'fixed top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 text-orange-500 text-2xl font-semibold z-50';
        document.body.appendChild(message);
        
        // Remove the message after 2 seconds
        setTimeout(() => {
            message.remove();
        }, 2000);
    }).catch(err => {
        console.error('Failed to copy link: ', err);
    });
}

async function toggleFavorite(articleId) {
    // Find ALL favorite buttons for this article (in case there are multiple cards)
    const buttons = document.querySelectorAll(`button[onclick="toggleFavorite(${articleId})"]`);
    
    if (buttons.length === 0) return;
    
    // Use the first button to check current state
    const firstButton = buttons[0];
    const isFavorited = firstButton.classList.contains('text-orange-600');
    
    // Use the correct routes based on current state
    const url = isFavorited 
        ? `/articles/${articleId}/reactions/unfavorite`
        : `/articles/${articleId}/reactions/favorite`;

    try {
        const response = await fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            }
        });

        const data = await response.json();

        if (data.success) {
            // Update ALL favorite buttons for this article
            buttons.forEach(button => {
                if (isFavorited) {
                    // Unfavorite - remove orange, add gray
                    button.classList.remove('text-orange-600');
                    button.classList.add('text-gray-500');
                    // Update SVG fill to outline only
                    const svg = button.querySelector('svg');
                    if (svg) svg.setAttribute('fill', 'none');
                } else {
                    // Favorite - remove gray, add orange
                    button.classList.remove('text-gray-500');
                    button.classList.add('text-orange-600');
                    // Update SVG fill to solid
                    const svg = button.querySelector('svg');
                    if (svg) svg.setAttribute('fill', 'currentColor');
                }
            });
        } else {
            console.error('Failed to toggle favorite:', data.message || 'Unknown error');
            alert('Failed to update favorite status. Please try again.');
        }
    } catch (error) {
        console.error('Failed to toggle favorite:', error);
        alert('Network error. Please check your connection and try again.');
    }
}

/**
 * Handle article reactions (upvote/downvote) without page reload
 */
async function handleArticleReaction(event, articleId, type) {
    event.preventDefault();
    
    const button = event.currentTarget;
    if (button.disabled) return;

    try {
        const response = await fetch(`/articles/${articleId}/reactions`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            },
            body: JSON.stringify({ type: type })
        });

        const data = await response.json();

        if (data.success) {
            // Update score display - find all score elements for this article
            const scoreElements = document.querySelectorAll(`#article-score-${articleId}`);
            
            scoreElements.forEach(scoreElement => {
                if (scoreElement && data.score !== undefined) {
                    const score = data.score;
                    
                    // Check if this is a compact card (no "Score:" prefix) or full card
                    const isCompact = !scoreElement.textContent.includes('Score:');
                    scoreElement.textContent = isCompact ? score : `Score: ${score}`;
                    
                    // Update color based on score
                    scoreElement.className = score > 0 
                        ? 'text-orange-600 font-medium' 
                        : score < 0 
                            ? 'text-blue-600 font-medium' 
                            : 'text-gray-600 font-medium';
                }
            });

            // Update button states - find all buttons for this article
            const upvoteBtns = document.querySelectorAll(`button[onclick*="handleArticleReaction"][onclick*="${articleId}"][onclick*="upvote"]`);
            const downvoteBtns = document.querySelectorAll(`button[onclick*="handleArticleReaction"][onclick*="${articleId}"][onclick*="downvote"]`);

            if (type === 'upvote') {
                upvoteBtns.forEach(btn => {
                    btn.classList.toggle('text-green-600');
                    btn.classList.toggle('text-gray-500');
                });
                downvoteBtns.forEach(btn => {
                    btn.classList.remove('text-red-600');
                    btn.classList.add('text-gray-500');
                });
            } else if (type === 'downvote') {
                downvoteBtns.forEach(btn => {
                    btn.classList.toggle('text-red-600');
                    btn.classList.toggle('text-gray-500');
                });
                upvoteBtns.forEach(btn => {
                    btn.classList.remove('text-green-600');
                    btn.classList.add('text-gray-500');
                });
            }
        }
    } catch (error) {
        console.error('Error handling reaction:', error);
    }
}

document.addEventListener('DOMContentLoaded', () => {
    // Attach event listeners to all share buttons
    document.querySelectorAll('.share-button').forEach(button => {
        const articleId = button.getAttribute('data-article-id');
        const viewType = button.getAttribute('data-view-type');
        button.addEventListener('click', () => openShareModal(viewType, articleId));
    });
});

// Attach functions to the global window object
window.openShareModal = openShareModal;
window.closeShareModal = closeShareModal;
window.handleArticleReaction = handleArticleReaction;
window.toggleFavorite = toggleFavorite;
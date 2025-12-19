/**
 * Attach all event listeners to existing DOM elements.
 * Called once when the page loads.
 */
function addEventListeners() {
  // When an item checkbox is toggled, send an update request
  document.querySelectorAll('article.card li.item input[type=checkbox]')
    .forEach(cb => cb.addEventListener('change', sendItemUpdateRequest));

  // When an item form is submitted, create a new item
  document.querySelectorAll('article.card form.new_item')
    .forEach(form => form.addEventListener('submit', sendCreateItemRequest));

  // When an item delete link is clicked, delete the item
  document.querySelectorAll('article.card li a.delete')
    .forEach(link => link.addEventListener('click', sendDeleteItemRequest));

  // When a card delete link is clicked, delete the card
  document.querySelectorAll('article.card header a.delete')
    .forEach(link => link.addEventListener('click', sendDeleteCardRequest));

  // Attach event listener for creating new cards (if the form exists)
  const cardCreator = document.querySelector('article.card form.new_card');
  if (cardCreator) {
    cardCreator.addEventListener('submit', sendCreateCardRequest);
  }
}
  
/**
 * Encode a data object into URL-encoded form data.
 * Example: {a: 1, b: 2} → "a=1&b=2"
 */
function encodeForAjax(data) {
  return data ? new URLSearchParams(data).toString() : null;
}
  
/**
 * Send an AJAX request using the Fetch API.
 * Handles CSRF tokens and common headers.
 */
async function sendAjaxRequest(method, url, data, handler) {
  try {
    const response = await fetch(url, {
      method,
      headers: {
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
        'Content-Type': 'application/x-www-form-urlencoded',
      },
      body: data ? encodeForAjax(data) : null,
    });

    if (!response.ok) {
      // If the server returns an error, refresh the page as fallback
      window.location = '/';
      return;
    }

    // Parse JSON response and pass it to the handler
    const json = await response.json();
    handler(json);
  } catch (err) {
    console.error('Request failed:', err);
    window.location = '/';
  }
}
  
/**
 * Update the 'done' status of an item when its checkbox is toggled.
 */
function sendItemUpdateRequest() {
  const item = this.closest('li.item');
  const id = item.dataset.id;
  const checked = this.checked;

  sendAjaxRequest('PATCH', `/api/items/${id}`, { done: checked }, itemUpdatedHandler);
}
  

/**
 * Delete an item when the delete link is clicked.
 */
function sendDeleteItemRequest(event) {
  event.preventDefault();
  const id = this.closest('li.item').dataset.id;
  sendAjaxRequest('DELETE', `/api/items/${id}`, null, itemDeletedHandler);
}
  
/**
 * Create a new item inside a card when the form is submitted.
 */
function sendCreateItemRequest(event) {
  event.preventDefault();
  const cardId = this.closest('article').dataset.id;
  const description = this.querySelector('input[name=description]').value.trim();

  if (description) {
    sendAjaxRequest('POST', `/api/cards/${cardId}/items`, { description }, itemAddedHandler);
  }
}
  
/**
 * Delete a card when the delete link in its header is clicked.
 */
function sendDeleteCardRequest(event) {
  event.preventDefault();
  const id = this.closest('article').dataset.id;
  sendAjaxRequest('DELETE', `/api/cards/${id}`, null, cardDeletedHandler);
}
  
/**
 * Create a new card when the new card form is submitted.
 */
function sendCreateCardRequest(event) {
  event.preventDefault();
  const name = this.querySelector('input[name=name]').value.trim();

  if (name) {
    sendAjaxRequest('POST', '/api/cards', { name }, cardAddedHandler);
  }
}
  
/**
 * Handler: update checkbox state after server confirms change.
 */
function itemUpdatedHandler(item) {
  const checkbox = document.querySelector(`li.item[data-id="${item.id}"] input[type=checkbox]`);
  if (checkbox) checkbox.checked = item.done === "true";
}
  
/**
 * Handler: add a new item to the DOM after server creates it.
 */
function itemAddedHandler(item) {
  const newItem = createItem(item);
  const card = document.querySelector(`article.card[data-id="${item.card_id}"]`);
  const form = card.querySelector('form.new_item');

  // Insert the new item before the form
  form.previousElementSibling.append(newItem);

  // Reset the input field
  form.querySelector('[type=text]').value = "";
}
  
/**
 * Handler: remove the deleted item from the DOM.
 */
function itemDeletedHandler(item) {
  document.querySelector(`li.item[data-id="${item.id}"]`)?.remove();
}
  
/**
 * Handler: remove the deleted card from the DOM.
 */
function cardDeletedHandler(card) {
  document.querySelector(`article.card[data-id="${card.id}"]`)?.remove();
}
  
/**
 * Handler: add a new card to the DOM after server creates it.
 */
function cardAddedHandler(card) {
  const newCard = createCard(card);

  // Reset the "new card" form
  const form = document.querySelector('article.card form.new_card');
  form.querySelector('[type=text]').value = "";

  // Insert new card before the "new card" placeholder
  const placeholder = form.parentElement;
  placeholder.parentElement.insertBefore(newCard, placeholder);

  // Focus on adding an item inside the new card
  newCard.querySelector('[type=text]').focus();
}
  
/**
 * Create a new <article> element representing a card.
 * Includes its header, item list, and "add item" form.
 */
function createCard(card) {
  const article = document.createElement('article');
  article.className = 'card';
  article.dataset.id = card.id;
  article.innerHTML = `
    <header>
      <h2><a href="cards/${card.id}">${card.name}</a></h2>
      <a href="#" class="delete">&#10761;</a>
    </header>
    <ul></ul>
    <form class="new_item">
      <input name="description" type="text">
    </form>
  `;

  // Attach event listeners to its internal form and delete link
  article.querySelector('form.new_item')
    .addEventListener('submit', sendCreateItemRequest);

  article.querySelector('header a.delete')
    .addEventListener('click', sendDeleteCardRequest);

  return article;
}
  
/**
 * Create a new <li> element representing an item inside a card.
 */
function createItem(item) {
  const li = document.createElement('li');
  li.className = 'item';
  li.dataset.id = item.id;
  li.innerHTML = `
    <label>
      <input type="checkbox" ${item.done ? 'checked' : ''}>
      <span>${item.description}</span>
      <a href="#" class="delete">&#10761;</a>
    </label>
  `;

  // Attach event listeners to the checkbox and delete link
  li.querySelector('input').addEventListener('change', sendItemUpdateRequest);
  li.querySelector('a.delete').addEventListener('click', sendDeleteItemRequest);

  return li;
}

/**
 * Normalize checkboxes to their default state after page load
 * (fixes back/forward navigation restoring wrong state).
 */
function normalizeCheckboxesToServer() {
  document.querySelectorAll('li.item input[type=checkbox]')
    .forEach(cb => cb.checked = cb.defaultChecked);
}

// Run setup when DOM is ready
document.addEventListener('DOMContentLoaded', () => {
  normalizeCheckboxesToServer();
  addEventListeners();
});

// Also re-run normalization when restoring from bfcache (back/forward navigation)
window.addEventListener('pageshow', normalizeCheckboxesToServer);
  

// Mobile menu toggle
document.getElementById('mobile-menu-button').addEventListener('click', function() {
    const menu = document.getElementById('mobile-menu');
    menu.classList.toggle('hidden');
});

// User menu dropdown toggle (Desktop)
const userMenuButton = document.getElementById('user-menu-button');
const userMenuDropdown = document.getElementById('user-menu-dropdown');

if (userMenuButton && userMenuDropdown) {
    userMenuButton.addEventListener('click', function(e) {
        e.stopPropagation();
        userMenuDropdown.classList.toggle('hidden');
    });

    // Close user menu when clicking outside
    document.addEventListener('click', function(e) {
        if (!userMenuDropdown.contains(e.target) && !userMenuButton.contains(e.target)) {
            userMenuDropdown.classList.add('hidden');
        }
    });
}

/**
 * Show custom confirmation modal
 */
function showConfirmModal(title, message, confirmText, confirmClass, icon, onConfirm) {
  const modal = document.getElementById('confirmModal');
  const modalTitle = document.getElementById('confirmModalTitle');
  const modalMessage = document.getElementById('confirmModalMessage');
  const modalIcon = document.getElementById('confirmModalIcon');
  const modalConfirm = document.getElementById('confirmModalConfirm');
  const modalCancel = document.getElementById('confirmModalCancel');

  modalTitle.textContent = title;
  modalMessage.textContent = message;
  modalConfirm.textContent = confirmText;
  modalConfirm.className = `px-4 py-2 text-sm font-medium text-white rounded-lg transition-colors ${confirmClass}`;
  
  // Set icon
  modalIcon.innerHTML = icon;
  modalIcon.className = `flex-shrink-0 w-12 h-12 rounded-full flex items-center justify-center ${
    confirmClass.includes('red') ? 'bg-red-100' : 
    confirmClass.includes('orange') ? 'bg-orange-100' :
    confirmClass.includes('blue') ? 'bg-blue-100' : 'bg-green-100'
  }`;

  modal.classList.remove('hidden');

  const handleConfirm = () => {
    modal.classList.add('hidden');
    onConfirm();
    cleanup();
  };

  const handleCancel = () => {
    modal.classList.add('hidden');
    cleanup();
  };

  const cleanup = () => {
    modalConfirm.removeEventListener('click', handleConfirm);
    modalCancel.removeEventListener('click', handleCancel);
  };

  modalConfirm.addEventListener('click', handleConfirm);
  modalCancel.addEventListener('click', handleCancel);
}

/**
 * Show toast notification
 */
function showToast(message, type = 'success') {
  const toastId = 'toast';
  const toast = document.getElementById(toastId);
  const toastMessage = document.getElementById(`${toastId}Message`);
  const toastIcon = document.getElementById(`${toastId}Icon`);

  toastMessage.textContent = message;
  
  const icons = {
    success: '<svg class="w-6 h-6 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>',
    error: '<svg class="w-6 h-6 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>'
  };

  toastIcon.innerHTML = icons[type] || icons.success;
  toast.classList.remove('hidden');
  setTimeout(() => {
    toast.classList.add('hidden');
  }, 3000);
}

function toggleModal(modalId) {
    // Get the modal to toggle
    const modal = document.getElementById(modalId);

    // If the modal is already visible, hide it
    if (modal && !modal.classList.contains('hidden')) {
        modal.classList.add('hidden');
        return;
    }

    // Otherwise, hide all modals first
    document.querySelectorAll('.modal').forEach(modal => {
        modal.classList.add('hidden');
    });

    // Then show the requested modal
    if (modal) {
        modal.classList.remove('hidden');
    }
}

document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('article-form');
    const statusSelect = document.getElementById('status');
    const contentTextarea = document.getElementById('content');
    const loadingPopup = document.getElementById('loading-popup');

    if (!form || !loadingPopup) return;

    // Get original values from data attributes
    const originalStatus = form.dataset.originalStatus;
    const requiresTrust = form.dataset.requiresTrust === '1';
    let originalContent = '';
    
    try {
        originalContent = form.dataset.originalContent ? atob(form.dataset.originalContent) : '';
    } catch (e) {
        console.error('Error decoding original content:', e);
    }

    form.addEventListener('submit', function() {
        // Only check if article requires trust score and is being published
        if (!requiresTrust || !statusSelect || statusSelect.value !== 'published') {
            return;
        }

        let shouldShowPopup = false;

        // Show popup when publishing for the first time
        if (!originalStatus || originalStatus !== 'published') {
            shouldShowPopup = true;
        }
        // Show popup if content changed significantly on already published article
        else if (contentTextarea && originalContent) {
            const currentContent = contentTextarea.value || '';
            const oldLength = originalContent.length;
            const newLength = currentContent.length;
            
            if (oldLength > 0) {
                const lengthDiff = Math.abs(oldLength - newLength) / oldLength;
                shouldShowPopup = lengthDiff > 0.05; // More than 5% change
            }
        }

        if (shouldShowPopup) {
            loadingPopup.classList.remove('hidden');
        }
    });
});

// Mobile sidebar toggle
const mobileSidebarBtn = document.getElementById('mobile-sidebar-btn');
const mobileSidebarOverlay = document.getElementById('mobile-sidebar-overlay');
const mobileSidebarDrawer = document.getElementById('mobile-sidebar-drawer');
const closeSidebarBtn = document.getElementById('close-sidebar-btn');

function openSidebar() {
    mobileSidebarOverlay.classList.remove('hidden');
    setTimeout(() => {
        mobileSidebarDrawer.classList.remove('translate-x-full');
    }, 10);
}

function closeSidebar() {
    mobileSidebarDrawer.classList.add('translate-x-full');
    setTimeout(() => {
        mobileSidebarOverlay.classList.add('hidden');
    }, 300);
}

mobileSidebarBtn?.addEventListener('click', openSidebar);
closeSidebarBtn?.addEventListener('click', closeSidebar);
mobileSidebarOverlay?.addEventListener('click', (e) => {
    if (e.target === mobileSidebarOverlay) {
        closeSidebar();
    }
});


// On username creation prevent closing the modal by clicking outside or pressing ESC
document.getElementById('usernameSetupModal')?.addEventListener('click', function(e) {
    if (e.target === this) {
        e.stopPropagation();
    }
});

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape' && document.getElementById('usernameSetupModal')?.style.display !== 'none') {
        e.preventDefault();
    }
});


/**
 * Check field availability (username or email)
 * @param {string} inputId - ID of the input field
 * @param {string} feedbackId - ID of the feedback span
 * @param {string} submitButtonSelector - CSS selector for submit button
 * @param {string} apiEndpoint - API endpoint to check availability
 * @param {string} fieldName - Name of the field (username or email)
 * @param {RegExp} pattern - Validation pattern
 * @param {string} patternError - Error message for pattern mismatch
 * @param {number} minLength - Minimum length required
 */
function setupFieldAvailabilityCheck(inputId, feedbackId, submitButtonSelector, apiEndpoint, fieldName, pattern, patternError, minLength = 3) {
    const input = document.getElementById(inputId);
    const feedbackSpan = document.getElementById(feedbackId);
    const submitButton = document.querySelector(submitButtonSelector);
    let checkTimeout;

    if (!input || !feedbackSpan || !submitButton) return;

    input.addEventListener('input', function() {
        const value = this.value.trim();
        
        clearTimeout(checkTimeout);
        
        if (value.length < minLength) {
            feedbackSpan.textContent = '';
            submitButton.disabled = false;
            return;
        }

        if (!pattern.test(value)) {
            feedbackSpan.textContent = patternError;
            feedbackSpan.className = 'text-sm mt-1 block text-red-500';
            submitButton.disabled = true;
            return;
        }
        
        feedbackSpan.textContent = 'Checking...';
        feedbackSpan.className = 'text-sm mt-1 block text-gray-500';
        submitButton.disabled = true;
        
        checkTimeout = setTimeout(() => {
            fetch(`${apiEndpoint}?${fieldName}=${encodeURIComponent(value)}`)
                .then(response => response.json())
                .then(data => {
                    if (data.available) {
                        feedbackSpan.textContent = `✓ ${fieldName.charAt(0).toUpperCase() + fieldName.slice(1)} available`;
                        feedbackSpan.className = 'text-sm mt-1 block text-green-500';
                        submitButton.disabled = false;
                    } else {
                        feedbackSpan.textContent = `✗ ${fieldName.charAt(0).toUpperCase() + fieldName.slice(1)} already taken`;
                        feedbackSpan.className = 'text-sm mt-1 block text-red-500';
                        submitButton.disabled = true;
                    }
                })
                .catch(error => {
                    feedbackSpan.textContent = 'Error checking availability';
                    feedbackSpan.className = 'text-sm mt-1 block text-red-500';
                    submitButton.disabled = true;
                });
        }, 500);
    });
}

// Setup username check for setup modal
setupFieldAvailabilityCheck(
    'username',
    'usernameAvailability',
    '#usernameSetupModal button[type="submit"]',
    '/api/check-username',
    'username',
    /^[a-zA-Z0-9_]+$/,
    'Only letters, numbers, and underscores allowed'
);

// Setup username check for register modal
setupFieldAvailabilityCheck(
    'register-username',
    'registerUsernameAvailability',
    '#registerModal button[type="submit"]',
    '/api/check-username',
    'username',
    /^[a-zA-Z0-9_]+$/,
    'Only letters, numbers, and underscores allowed'
);

// Setup email check for register modal
setupFieldAvailabilityCheck(
    'register-email',
    'registerEmailAvailability',
    '#registerModal button[type="submit"]',
    '/api/check-email',
    'email',
    /^[^\s@]+@[^\s@]+\.[^\s@]+$/,
    'Invalid email format',
    5
);

// Setup email check for register modal
setupFieldAvailabilityCheck(
    'register-email',
    'registerEmailAvailability',
    '#registerModal button[type="submit"]',
    '/api/check-email',
    'email',
    /^[^\s@]+@[^\s@]+\.[^\s@]+$/,
    'Invalid email format',
    5
);

// Change Password Modal Logic
document.addEventListener('DOMContentLoaded', function() {
    const changePasswordBtn = document.getElementById('change-password-btn');
    const changePasswordModal = document.getElementById('changePasswordModal');
    const changePasswordForm = document.getElementById('change-password-form');
    const passwordMessage = document.getElementById('password-message');

    if (changePasswordBtn) {
        changePasswordBtn.addEventListener('click', function() {
            toggleModal('changePasswordModal');
            // Hide user dropdown menu
            const userMenuDropdown = document.getElementById('user-menu-dropdown');
            if (userMenuDropdown) {
                userMenuDropdown.classList.add('hidden');
            }
        });
    }

    if (changePasswordForm) {
        changePasswordForm.addEventListener('submit', function(e) {
            e.preventDefault();
            clearErrors();

            // Client-side validation
            const newPassword = document.getElementById('new_password').value;
            const confirmPassword = document.getElementById('new_password_confirmation').value;

            let hasError = false;

            // Check if passwords match
            if (newPassword !== confirmPassword) {
                document.getElementById('confirm-password-error').textContent = 'Passwords do not match';
                document.getElementById('confirm-password-error').classList.remove('hidden');
                hasError = true;
            }

            if (hasError) {
                return;
            }

            const formData = new FormData(this);

            fetch('/password/change', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showMessage(data.message, 'success');
                    setTimeout(() => {
                        toggleModal('changePasswordModal');
                        changePasswordForm.reset();
                        clearErrors();
                    }, 2000);
                } else {
                    // Show specific error message
                    if (data.message && data.message.includes('Current password')) {
                        document.getElementById('current-password-error').textContent = 'Current password is incorrect';
                        document.getElementById('current-password-error').classList.remove('hidden');
                    } else {
                        showMessage(data.message || 'An error occurred', 'error');
                    }
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showMessage('An error occurred. Please try again.', 'error');
            });
        });
    }

    function showMessage(message, type) {
        passwordMessage.textContent = message;
        passwordMessage.classList.remove('hidden', 'bg-green-100', 'text-green-700', 'bg-red-100', 'text-red-700');
        
        if (type === 'success') {
            passwordMessage.classList.add('bg-green-100', 'text-green-700');
        } else {
            passwordMessage.classList.add('bg-red-100', 'text-red-700');
        }
    }

    function clearErrors() {
        document.getElementById('current-password-error').classList.add('hidden');
        document.getElementById('new-password-error').classList.add('hidden');
        document.getElementById('confirm-password-error').classList.add('hidden');
        passwordMessage.classList.add('hidden');
    }
});

function togglePasswordVisibility(fieldId) {
    const field = document.getElementById(fieldId);
    const eyeOpen = document.getElementById(fieldId + '_eye_open');
    const eyeClosed = document.getElementById(fieldId + '_eye_closed');
    
    if (field.type === 'password') {
        field.type = 'text';
        eyeOpen.classList.add('hidden');
        eyeClosed.classList.remove('hidden');
    } else {
        field.type = 'password';
        eyeOpen.classList.remove('hidden');
        eyeClosed.classList.add('hidden');
    }
}

// Follow/Unfollow functionality on user profile pages

// Typewriter animation for homepage
const texts = ['Welcome to News Hive', 'Trust us with your news'];
let textIndex = 0;
let charIndex = 0;
let isDeleting = false;
const typingElement = document.getElementById('typing-text');
const typingSpeed = 100;
const deletingSpeed = 50;
const pauseTime = 2000;

function typeWriter() {
  const currentText = texts[textIndex];
  
  if (!isDeleting && charIndex < currentText.length) {
    typingElement.textContent += currentText.charAt(charIndex);
    charIndex++;
    setTimeout(typeWriter, typingSpeed);
  } else if (isDeleting && charIndex > 0) {
    typingElement.textContent = currentText.substring(0, charIndex - 1);
    charIndex--;
    setTimeout(typeWriter, deletingSpeed);
  } else if (!isDeleting && charIndex === currentText.length) {
    isDeleting = true;
    setTimeout(typeWriter, pauseTime);
  } else if (isDeleting && charIndex === 0) {
    isDeleting = false;
    textIndex = (textIndex + 1) % texts.length;
    setTimeout(typeWriter, 500);
  }
}

document.addEventListener('DOMContentLoaded', typeWriter);

tailwind.config = {
  theme: {
    extend: {
      keyframes: {
        typing: {
          "0%": {
            width: "0%",
            visibility: "hidden"
          },
          "100%": {
            width: "100%"
          }
        },
        blink: {
          "50%": {
            borderColor: "transparent"
          },
          "100%": {
            borderColor: "white"
          }
        }
      },
      animation: {
        typing: "typing 2s steps(20) infinite alternate, blink .7s infinite"
      }
    },
  },
  plugins: [],
}


// Contact Us form
document.addEventListener('DOMContentLoaded', function() {
    const nameInput = document.getElementById('name');
    const emailInput = document.getElementById('email');
    const nameError = document.getElementById('name-error');
    const emailError = document.getElementById('email-error');
    const form = nameInput.closest('form');

    // Name validation
    function validateName() {
        const name = nameInput.value.trim();
        const namePattern = /^[A-Za-zÀ-ÿ\s'-]{2,255}$/;
        
        if (name.length < 2) {
            nameError.textContent = 'Name must be at least 2 characters long';
            nameError.classList.remove('hidden');
            nameInput.classList.add('border-red-500');
            nameInput.classList.remove('border-gray-300');
            return false;
        } else if (!namePattern.test(name)) {
            nameError.textContent = 'Name can only contain letters, spaces, hyphens, and apostrophes';
            nameError.classList.remove('hidden');
            nameInput.classList.add('border-red-500');
            nameInput.classList.remove('border-gray-300');
            return false;
        } else {
            nameError.classList.add('hidden');
            nameInput.classList.remove('border-red-500');
            nameInput.classList.add('border-gray-300');
            return true;
        }
    }

    // Email validation
    function validateEmail() {
        const email = emailInput.value.trim();
        const emailPattern = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
        
        if (!emailPattern.test(email)) {
            emailError.textContent = 'Please enter a valid email address (e.g., name@example.com)';
            emailError.classList.remove('hidden');
            emailInput.classList.add('border-red-500');
            emailInput.classList.remove('border-gray-300');
            return false;
        } else {
            emailError.classList.add('hidden');
            emailInput.classList.remove('border-red-500');
            emailInput.classList.add('border-gray-300');
            return true;
        }
    }

    // Form submission validation
    form.addEventListener('submit', function(e) {
        const isNameValid = validateName();
        const isEmailValid = validateEmail();
        
        if (!isNameValid || !isEmailValid) {
            e.preventDefault();
            
            // Scroll to first error
            if (!isNameValid) {
                nameInput.focus();
                nameInput.scrollIntoView({ behavior: 'smooth', block: 'center' });
            } else if (!isEmailValid) {
                emailInput.focus();
                emailInput.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        }
    });
});
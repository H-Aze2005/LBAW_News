document.addEventListener('DOMContentLoaded', function () {
    const score       = document.getElementById('article-score');
    const submitBtn   = document.getElementById('submit-comment');
    const contentInput = document.getElementById('comment-content');
    const parentInput  = document.getElementById('parent-comment-id');
    const csrfToken    = document.querySelector('meta[name="csrf-token"]')?.content;
    const articleId = document.querySelector('[data-article-id]')?.dataset.articleId;    
    if (score) {
        const value = parseInt(score.innerText, 10);
        updateScoreColor(score, value);
    }

    function updateScoreColor(scoreEl, value) {
        scoreEl.classList.remove('text-orange-600', 'text-blue-600', 'text-gray-600');
        if (value > 0) scoreEl.classList.add('text-orange-600');
        else if (value < 0) scoreEl.classList.add('text-blue-600');
        else scoreEl.classList.add('text-gray-600');
    }

    function commentUpdateUrl(id) { return `/comments/${id}`; }
    function commentDeleteUrl(id) { return `/comments/${id}`; }
    function articleReactionsUrl() { return `/articles/${articleId}/reactions`; }
    function articleFavoriteUrl(fav) {
        return fav
            ? `/articles/${articleId}/reactions/unfavorite`
            : `/articles/${articleId}/reactions/favorite`;
    }
    function commentsStoreUrl() { return `/articles/${articleId}/comments`; }

    // TAG FOLLOW/UNFOLLOW
    document.querySelectorAll('.tag-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            const tagId = this.dataset.tagId;
            const isFollowed = this.dataset.followed === '1';

            const url    = `/tags/${tagId}/follow`;
            const method = isFollowed ? 'DELETE' : 'POST';

            fetch(url, {
                method,
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Content-Type': 'application/json',
                },
            })
                .then(res => res.json())
                .then(data => {
                    if (!data.success) return;

                    this.dataset.followed = isFollowed ? '0' : '1';

                    if (isFollowed) {
                        this.classList.remove('bg-orange-100', 'text-orange-700', 'border', 'border-orange-300');
                        this.classList.add('bg-gray-200', 'text-gray-700', 'hover:bg-gray-300');
                    } else {
                        this.classList.remove('bg-gray-200', 'text-gray-700', 'hover:bg-gray-300');
                        this.classList.add('bg-orange-100', 'text-orange-700', 'border', 'border-orange-300');
                    }
                })
                .catch(console.error);
        });
    });

    // ARTICLE REACTIONS
    document.querySelectorAll('.article-react').forEach(btn => {
        btn.addEventListener('click', () => {
            const type        = btn.dataset.type;
            const isFavorited = btn.classList.contains('text-orange-600');

            let url;
            if (type === 'favorite') {
                url = articleFavoriteUrl(isFavorited);
            } else {
                url = articleReactionsUrl();
            }

            fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: type === 'favorite' ? null : JSON.stringify({ type }),
            })
                .then(res => res.json())
                .then(data => {
                    const upBtn   = document.querySelector('.article-react[data-type="upvote"]');
                    const downBtn = document.querySelector('.article-react[data-type="downvote"]');
                
                    const upActive   = upBtn.classList.contains('text-green-600');
                    const downActive = downBtn.classList.contains('text-red-500');
                
                    if (data.score !== undefined && score) {
                        score.innerText = data.score;
                        updateScoreColor(score, data.score);
                    }
                
                    // User clicked the same active vote → clear both (untick)
                    if ((type === 'upvote' && upActive) || (type === 'downvote' && downActive)) {
                        upBtn.classList.remove('text-green-600');
                        upBtn.classList.add('text-gray-400');
                
                        downBtn.classList.remove('text-red-500');
                        downBtn.classList.add('text-gray-400');
                        return;
                    }
                
                    // Otherwise, set the chosen one and clear the other
                    if (type === 'upvote') {
                        upBtn.classList.add('text-green-600');
                        upBtn.classList.remove('text-gray-400');
                
                        downBtn.classList.remove('text-red-500');
                        downBtn.classList.add('text-gray-400');
                    }
                
                    if (type === 'downvote') {
                        downBtn.classList.add('text-red-500');
                        downBtn.classList.remove('text-gray-400');
                
                        upBtn.classList.remove('text-green-600');
                        upBtn.classList.add('text-gray-400');
                    }
                })                
                
                .catch(console.error);
        });
    });

    document.querySelectorAll('.comment-score').forEach(scoreEl => {
        const value = parseInt(scoreEl.innerText, 10);
        updateScoreColor(scoreEl, value);
    });

    // COMMENT REACTIONS
    document.querySelectorAll('.comment-react').forEach(btn => {
        btn.addEventListener('click', () => {
            const container = btn.closest('.comment-container');
            if (container.dataset.commentStatus === 'deleted') {
                alert('This comment is deleted and cannot be reacted to.');
                return;
            }

            const id   = btn.dataset.id;
            const type = btn.dataset.type;
            const isFavorited = btn.classList.contains('text-orange-600');

            const url =
                type === 'favorite'
                    ? isFavorited
                        ? `/comments/${id}/reactions/unfavorite`
                        : `/comments/${id}/reactions/favorite`
                    : `/comments/${id}/reactions`;

            fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: type === 'favorite' ? null : JSON.stringify({ type }),
            })
                .then(res => res.json())
                .then(data => {
                    if (type === 'favorite') {
                        const svg = btn.querySelector('svg');

                        btn.classList.toggle('text-orange-600');
                        btn.classList.toggle('text-gray-400');
                        
                        svg.setAttribute(
                            'fill',
                            btn.classList.contains('text-orange-600') ? 'currentColor' : 'none',
                        );
                        return;
                    }

                    if (data.score !== undefined) {
                        const scoreEl = container.querySelector('.comment-score');
                        if (scoreEl) {
                            scoreEl.innerText = data.score;
                            updateScoreColor(scoreEl, data.score);
                        }
                    }

                    const upvoteBtn   = container.querySelector('.comment-react[data-type="upvote"]');
                    const downvoteBtn = container.querySelector('.comment-react[data-type="downvote"]');

                    const upActive   = upvoteBtn.classList.contains('text-green-600');
                    const downActive = downvoteBtn.classList.contains('text-red-500');

                    if ((type === 'upvote' && upActive) || (type === 'downvote' && downActive)) {
                        upvoteBtn.classList.remove('text-green-600');
                        upvoteBtn.classList.add('text-gray-400');

                        downvoteBtn.classList.remove('text-red-500');
                        downvoteBtn.classList.add('text-gray-400');
                        updateDeleteButtonVisibility(container, id, data.canDelete);
                        return;
                    }

                    if (type === 'upvote') {
                        upvoteBtn.classList.add('text-green-600');
                        upvoteBtn.classList.remove('text-gray-400');

                        downvoteBtn.classList.remove('text-red-500');
                        downvoteBtn.classList.add('text-gray-400');
                    }

                    if (type === 'downvote') {
                        downvoteBtn.classList.add('text-red-500');
                        downvoteBtn.classList.remove('text-gray-400');

                        upvoteBtn.classList.remove('text-green-600');
                        upvoteBtn.classList.add('text-gray-400');
                    }

                    updateDeleteButtonVisibility(container, id, data.canDelete);
                })
                .catch(err => console.error(err));
        });
    });

    function updateDeleteButtonVisibility(container, commentId, canDelete) {
        const deleteBtn = container.querySelector(`.delete-button[data-id="${commentId}"]`);
        if (deleteBtn && canDelete !== undefined) {
            if (canDelete) deleteBtn.classList.remove('hidden');
            else deleteBtn.classList.add('hidden');
        }
    }

    document.addEventListener('click', function (e) {
        const target = e.target;

        const toggle = target.closest('.comment-actions-toggle');
        document.querySelectorAll('.comment-actions-menu').forEach(menu => {
            menu.classList.add('hidden');
        });

        if (toggle) {
            e.stopPropagation();
            const menu = toggle.nextElementSibling;
            if (menu) menu.classList.toggle('hidden');
            return;
        }

        if (target.classList.contains('reply-button')) {
            const id = target.dataset.id;
            parentInput.value = id;
            contentInput.focus();
            return;
        }

        if (target.classList.contains('edit-button')) {
            const id       = target.dataset.id;
            const textP    = document.querySelector(`p.comment-text[data-id="${id}"]`);
            const textarea = document.querySelector(`textarea.edit-box[data-id="${id}"]`);
            const saveBtn  = document.querySelector(`button.save-edit[data-id="${id}"]`);
            const cancelBtn = document.querySelector(`button.cancel-edit[data-id="${id}"]`);

            if (textP && textarea && saveBtn && cancelBtn) {
                textP.classList.add('hidden');
                textarea.classList.remove('hidden');
                saveBtn.classList.remove('hidden');
                cancelBtn.classList.remove('hidden');
            }
            return;
        }

        if (target.classList.contains('cancel-edit')) {
            const id       = target.dataset.id;
            const textP    = document.querySelector(`p.comment-text[data-id="${id}"]`);
            const textarea = document.querySelector(`textarea.edit-box[data-id="${id}"]`);
            const saveBtn  = document.querySelector(`button.save-edit[data-id="${id}"]`);
            const cancelBtn = document.querySelector(`button.cancel-edit[data-id="${id}"]`);

            if (textP && textarea && saveBtn && cancelBtn) {
                textP.classList.remove('hidden');
                textarea.classList.add('hidden');
                saveBtn.classList.add('hidden');
                cancelBtn.classList.add('hidden');
                textarea.value = textP.textContent.trim();
            }
            return;
        }

        if (target.classList.contains('save-edit')) {
            const id       = target.dataset.id;
            const textarea = document.querySelector(`textarea.edit-box[data-id="${id}"]`);
            if (!textarea) return;

            const newText = textarea.value.trim();
            if (!newText) {
                alert('Comment cannot be empty');
                return;
            }

            fetch(commentUpdateUrl(id), {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({ content: newText }),
            })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        const textP = document.querySelector(`p.comment-text[data-id="${id}"]`);
                            if (textP) textP.textContent = data.comment.content;

                        textarea.classList.add('hidden');
                        target.classList.add('hidden');

                        const cancelBtn = document.querySelector(`button.cancel-edit[data-id="${id}"]`);
                        if (cancelBtn) cancelBtn.classList.add('hidden');

                        textP.classList.remove('hidden');
                    } else {
                        alert('Could not update comment');
                    }
                })
                .catch(err => console.error(err));
            return;
        }

        if (target.classList.contains('delete-button')) {
            const id = target.dataset.id;
            if (!confirm('Delete this comment?')) return;

            fetch(commentDeleteUrl(id), {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
            })
                .then(res => res.json())
                .then(data => {
                    if (data.success) location.reload();
                    else alert('Could not delete comment');
                })
                .catch(err => console.error(err));
        }
    });

    if (submitBtn) {
        submitBtn.addEventListener('click', () => {
            const payload = {
                content: contentInput.value.trim(),
                parent_comment_id: parentInput.value || null,
            };
            if (!payload.content) {
                alert('Comment cannot be empty');
                return;
            }

            fetch(commentsStoreUrl(), {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify(payload),
            })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        contentInput.value = '';
                        parentInput.value = '';
                        location.reload();
                    } else {
                        alert('Could not post comment');
                    }
                })
                .catch(err => console.error(err));
        });
    }
});

document.addEventListener('DOMContentLoaded', () => {
    const root = document.getElementById('editArticle-form');
    if (!root) return;

    const allTags        = JSON.parse(root.dataset.allTags || '[]');
    const selectedTagIds = JSON.parse(root.dataset.selectedTagIds || '[]');
    const originalStatus = root.dataset.originalStatus;
    const requiresTrust  = root.dataset.requiresTrust === '1';
    let originalContent  = '';

    const tagSearchInput   = document.getElementById('tag-search-input');
    const tagSearchResults = document.getElementById('tag-search-results');
    const selectedTagsCont = document.getElementById('selected-tags');
    const tagHiddenInputs  = document.getElementById('tag-hidden-inputs');
    const selectedTags     = new Set(selectedTagIds || []);

    const coverImageInput  = document.getElementById('cover_image');
    const fileNameDisplay  = document.getElementById('file-name');

    const form             = document.getElementById('article-form');
    const loadingPopup     = document.getElementById('loading-popup');
    const statusSelect     = document.getElementById('status');
    const contentTextarea  = document.getElementById('content');

    // Pre‑populate selected tags
    selectedTagIds.forEach(id => {
        const tag = allTags.find(t => t.id === id);
        if (tag) addTagVisual(tag);
    });

    // File input
    if (coverImageInput && fileNameDisplay) {
        coverImageInput.addEventListener('change', e => {
            const fileName = e.target.files[0]?.name || 'No file chosen';
            fileNameDisplay.textContent = fileName;
        });
    }

    // Tag search
    if (tagSearchInput && tagSearchResults) {
        tagSearchInput.addEventListener('input', e => {
            const term = e.target.value.toLowerCase().trim();
            if (!term) {
                tagSearchResults.classList.add('hidden');
                return;
            }

            const filtered = allTags.filter(
                tag =>
                    tag.name.toLowerCase().includes(term) &&
                    !selectedTags.has(tag.id),
            );

            if (!filtered.length) {
                tagSearchResults.innerHTML =
                    '<div class="p-3 text-sm text-gray-500">No tags found</div>';
                tagSearchResults.classList.remove('hidden');
                return;
            }

            tagSearchResults.innerHTML = filtered
                .map(
                    tag => `
                <div class="p-3 hover:bg-gray-50 cursor-pointer border-b last:border-b-0 transition" data-tag-id="${tag.id}">
                    <div class="flex items-center justify-between">
                        <div>
                            <div class="font-medium text-gray-900">${tag.name}</div>
                            ${
                                tag.description
                                    ? `<div class="text-sm text-gray-500">${tag.description}</div>`
                                    : ''
                            }
                        </div>
                        ${
                            tag.requires_trust_score
                                ? '<span class="text-xs px-2 py-1 bg-blue-100 text-blue-800 rounded">Trust Score Required</span>'
                                : ''
                        }
                    </div>
                </div>`,
                )
                .join('');

            tagSearchResults.classList.remove('hidden');
        });

        tagSearchResults.addEventListener('click', e => {
            const el = e.target.closest('[data-tag-id]');
            if (!el) return;

            const tagId = Number(el.dataset.tagId);
            const tag = allTags.find(t => t.id === tagId);
            if (tag && !selectedTags.has(tagId)) {
                addTag(tag);
                tagSearchInput.value = '';
                tagSearchResults.classList.add('hidden');
            }
        });

        document.addEventListener('click', e => {
            if (
                !tagSearchInput.contains(e.target) &&
                !tagSearchResults.contains(e.target)
            ) {
                tagSearchResults.classList.add('hidden');
            }
        });
    }

    function addTag(tag) {
        selectedTags.add(tag.id);
        addTagVisual(tag);
    }

    function addTagVisual(tag) {
        const badge = document.createElement('span');
        badge.className =
            'inline-flex items-center gap-2 px-3 py-1.5 bg-orange-100 text-orange-700 rounded-full text-sm font-medium';
        badge.dataset.tagId = tag.id;
        badge.innerHTML = `
            ${tag.name}
            <button type="button" class="hover:text-orange-900 transition" data-remove-tag="${tag.id}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        `;
        selectedTagsCont.appendChild(badge);

        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'tags[]';
        input.value = tag.id;
        input.dataset.tagId = tag.id;
        tagHiddenInputs.appendChild(input);
    }
    selectedTagsCont.addEventListener('click', e => {
        const remove = e.target.closest('[data-remove-tag]');
        if (!remove) return;

        const tagId = Number(remove.dataset.removeTag);
        selectedTags.delete(tagId);

        const badge = selectedTagsCont.querySelector(
            `[data-tag-id="${tagId}"]`,
        );
        if (badge) badge.remove();

        const hidden = tagHiddenInputs.querySelector(
            `[data-tag-id="${tagId}"]`,
        );
        if (hidden) hidden.remove();
    });

    // Loading popup on submit
    if (form && loadingPopup && statusSelect && contentTextarea) {
        form.addEventListener('submit', () => {
            const currentStatus = statusSelect.value;
            const currentContent = contentTextarea.value;

            const shouldShowLoading =
                (currentStatus === 'published' &&
                    originalStatus !== 'published') ||
                (currentStatus === 'published' &&
                    requiresTrust &&
                    currentContent !== originalContent);

            if (shouldShowLoading) {
                loadingPopup.classList.remove('hidden');
            }
        });
    }
});


document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('createArticle-form');
    if (!form) return;

    const allTags = JSON.parse(form.dataset.allTags || '[]');

    const tagSearchInput     = document.getElementById('tag-search-input');
    const tagSearchResults   = document.getElementById('tag-search-results');
    const selectedTagsCont   = document.getElementById('selected-tags');
    const tagHiddenInputs    = document.getElementById('tag-hidden-inputs');
    const selectedTags       = new Set();

    const coverImageInput    = document.getElementById('cover_image');
    const fileNameDisplay    = document.getElementById('file-name');
    const loadingPopup       = document.getElementById('loading-popup');
    const statusSelect       = document.getElementById('status');

    // File input display
    if (coverImageInput && fileNameDisplay) {
        coverImageInput.addEventListener('change', function (e) {
            const fileName = e.target.files[0]?.name || 'No file chosen';
            fileNameDisplay.textContent = fileName;
        });
    }

    // Tag search
    if (tagSearchInput && tagSearchResults) {
        tagSearchInput.addEventListener('input', function (e) {
            const searchTerm = e.target.value.toLowerCase().trim();

            if (!searchTerm) {
                tagSearchResults.classList.add('hidden');
                return;
            }

            const filteredTags = allTags.filter(
                tag =>
                    tag.name.toLowerCase().includes(searchTerm) &&
                    !selectedTags.has(tag.id),
            );

            if (!filteredTags.length) {
                tagSearchResults.innerHTML =
                    '<div class="p-3 text-sm text-gray-500">No tags found</div>';
                tagSearchResults.classList.remove('hidden');
                return;
            }

            tagSearchResults.innerHTML = filteredTags
                .map(
                    tag => `
                <div class="p-3 hover:bg-orange-50 cursor-pointer border-b last:border-b-0 transition" data-tag-id="${tag.id}">
                    <div class="flex items-center justify-between">
                        <div>
                            <div class="font-medium text-gray-900">${tag.name}</div>
                            ${
                                tag.description
                                    ? `<div class="text-sm text-gray-500">${tag.description}</div>`
                                    : ''
                            }
                        </div>
                        ${
                            tag.requires_trust_score
                                ? '<span class="text-xs px-2 py-1 bg-orange-100 text-orange-800 rounded">Trust Score Required</span>'
                                : ''
                        }
                    </div>
                </div>`,
                )
                .join('');

            tagSearchResults.classList.remove('hidden');
        });

        // Tag selection

        tagSearchResults.addEventListener('click', function (e) {
            const tagElement = e.target.closest('[data-tag-id]');
            if (!tagElement) return;


            const tagId = Number(tagElement.dataset.tagId);
            const tag = allTags.find(t => Number(t.id) === tagId);

            if (tag && !selectedTags.has(tagId)) {
                addTag(tag);
                tagSearchInput.value = '';
                tagSearchResults.classList.add('hidden');
            }
        });

        // Close dropdown on outside click
        document.addEventListener('click', function (e) {
            if (
                !tagSearchInput.contains(e.target) &&
                !tagSearchResults.contains(e.target)
            ) {
                tagSearchResults.classList.add('hidden');
            }
        });
    }

    function addTag(tag) {
        selectedTags.add(tag.id);

        // Visual badge
        const badge = document.createElement('span');
        badge.className =
            'inline-flex items-center gap-2 px-3 py-1.5 bg-orange-100 text-orange-700 rounded-full text-sm font-medium';
        badge.innerHTML = `
            ${tag.name}
            <button type="button" class="hover:text-orange-900 transition" data-remove-tag="${tag.id}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        `;
        selectedTagsCont.appendChild(badge);

        // Hidden input
        const hiddenInput = document.createElement('input');
        hiddenInput.type = 'hidden';
        hiddenInput.name = 'tags[]';
        hiddenInput.value = tag.id;
        hiddenInput.dataset.tagId = tag.id;
        tagHiddenInputs.appendChild(hiddenInput);
    }

    // Remove tag
    selectedTagsCont.addEventListener('click', function (e) {
        const removeButton = e.target.closest('[data-remove-tag]');
        if (!removeButton) return;

        const tagId = Number(removeButton.dataset.removeTag);
        selectedTags.delete(tagId);

        const badge = removeButton.closest('span');
        if (badge) badge.remove();

        const hiddenInput = tagHiddenInputs.querySelector(
            `[data-tag-id="${tagId}"]`,
        );
        if (hiddenInput) hiddenInput.remove();
    });

    if (form && loadingPopup && statusSelect) {
        form.addEventListener('submit', function () {
            if (statusSelect.value === 'published') {
                loadingPopup.classList.remove('hidden');
            }
        });
    }
});

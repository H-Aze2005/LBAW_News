@extends('layouts.app')

@php
    $currentUser = Auth::user();

    $isFavorited = $currentUser
        ? $article->reactions
            ->where('user_id', $currentUser->id)
            ->where('type', 'favorite')
            ->isNotEmpty()
        : false;

    $netVotes =
        $article->reactions->where('type', 'upvote')->count()
        - $article->reactions->where('type', 'downvote')->count();

    $followedTagIds = auth()->check()
        ? auth()->user()->followedTags->pluck('id')->toArray()
        : [];
@endphp


@section('content')
<div class="max-w-4xl mx-auto py-8 px-4">
    <article class="bg-white shadow-md rounded-xl overflow-hidden">
        {{-- Header --}}
        <header class="p-6 border-b border-gray-200">
            <div class="flex items-center justify-between mb-2">
                <h1 class="text-3xl font-bold text-gray-800">
                    {{ $article->title }}
                </h1>
                {{-- Report SVG --}}
                <a href="{{ route('reports.create.article', $article->id) }}" class="text-orange-500 hover:text-red-600" title="Report article">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                      </svg>
                </a>
            </div>
            {{-- Subtitle --}}
            @if($article->subtitle)
            <h2 class="text-xl text-gray-600 mb-3">
                {{ $article->subtitle }}
            </h2>
            @endif
            
            <div class="flex flex-wrap items-center text-gray-500 text-sm gap-4">
                <span>
                    By <a href="{{ route('users.show', $article->author->id) }}" class="text-black font-medium hover:text-orange-600 transition">
                        {{ $article->author->name }}
                    </a>
                </span>

                @if ($article->publish_date)
                    <span>{{ $article->publish_date->format('F j, Y') }}</span>
                @else
                    <span class="text-gray-400">Draft</span>
                @endif
            </div>

            
            @if($article->coverImage)
                <div class="mt-4">
                    <img src="{{ $article->coverImage ? asset($article->coverImage->file_path) : asset('fallback.jpg') }}"  
                        alt="{{ $article->coverImage->alt_text }}" 
                        class="w-full max-h-96 object-cover rounded-lg shadow-sm"
                    >
                </div>
            @endif
        </header>
            {{-- TL;DR Summary --}}
            @if($article->summary)
            <div class="bg-orange-50 border-l-4 border-orange-100 p-4 mb-4 rounded">
                <p class="font-semibold text-grey-800">Summary</p>
                <p class="text-gray-700">{{ $article->summary }}</p>
            </div>
            @endif

        {{-- Tags --}}
        <div class="flex flex-wrap gap-2 pl-3">
            @foreach($article->tags as $tag)
                @php
                    $isFollowed = in_array($tag->id, $followedTagIds);
                @endphp

                <button
                    type="button"
                    class="tag-btn px-3 py-1 rounded-full transition
                        {{ $isFollowed
                            ? 'bg-orange-100 text-orange-700 border border-orange-300'
                            : 'bg-gray-200 text-gray-700 hover:bg-gray-300'
                        }}"
                    data-tag-id="{{ $tag->id }}"
                    data-followed="{{ $isFollowed ? '1' : '0' }}"
                >
                    {{ $tag->name }}
                </button>
            @endforeach
        </div>

        {{-- Content --}}
        <section class="p-6 prose prose-lg text-gray-700">
            {!! nl2br(e($article->content)) !!}
        </section>

        {{-- Trust Score Analysis --}}
        @if($article->trustAnalysis)
        @php
            $score = $article->trustAnalysis->score;
            if($score >= 85) {
                $borderColor = 'border-green-600';
                $bgColor = 'bg-green-50';
                $badgeColor = 'bg-green-600';
                $textColor = 'text-green-800';
                $trustLevel = 'Excellent Trust';
            } elseif($score >= 70) {
                $borderColor = 'border-green-400';
                $bgColor = 'bg-green-50';
                $badgeColor = 'bg-green-400';
                $textColor = 'text-green-700';
                $trustLevel = 'High Trust';
            } elseif($score >= 50) {
                $borderColor = 'border-yellow-500';
                $bgColor = 'bg-yellow-50';
                $badgeColor = 'bg-yellow-500';
                $textColor = 'text-yellow-700';
                $trustLevel = 'Moderate Trust';
            } elseif($score >= 30) {
                $borderColor = 'border-orange-500';
                $bgColor = 'bg-orange-50';
                $badgeColor = 'bg-orange-500';
                $textColor = 'text-orange-700';
                $trustLevel = 'Low Trust';
            } else {
                $borderColor = 'border-red-500';
                $bgColor = 'bg-red-50';
                $badgeColor = 'bg-red-500';
                $textColor = 'text-red-700';
                $trustLevel = 'Very Low Trust';
            }
        @endphp
        <div class="mx-6 mb-6 p-4 {{ $bgColor }} border-l-4 {{ $borderColor }} rounded-lg">
            <div class="flex items-center justify-between mb-3">
                <h3 class="text-lg font-bold {{ $textColor }}">Trust Score Analysis</h3>
                <div class="flex items-center gap-2">
                    <span class="text-2xl font-bold {{ $textColor }}">{{ $score }}/100</span>
                    <span class="px-3 py-1 {{ $badgeColor }} text-white text-sm font-semibold rounded-full">
                        {{ $trustLevel }}
                    </span>
                </div>
            </div>
            <p class="text-gray-700 leading-relaxed">
                {{ $article->trustAnalysis->description }}
            </p>
            <p class="text-xs text-gray-500 mt-3">
                AI-analyzed on {{ $article->trustAnalysis->created_at->format('F j, Y \a\t g:i A') }}
            </p>
        </div>
        @endif
        
        {{-- Reactions --}}
        <div class="p-6 border-t border-gray-200 flex items-center gap-3 article-reactions">                
            {{-- Upvote --}}
            <button
                class="article-react p-0 bg-transparent border-0
                    {{ $article->reactions->where('type','upvote')->where('user_id', auth()->id())->count()
                        ? 'text-green-600'
                        : 'text-gray-400 hover:text-green-500'
                    }}"
                data-type="upvote"
            >
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M5 15l7-7 7 7" />
                </svg>
            </button>
        
            {{-- Score --}}
            <span id="article-score" class="font-medium text-sm">
                {{ $netVotes }}
            </span>
        
            {{-- Downvote --}}
            <button
                class="article-react p-0 bg-transparent border-0
                    {{ $article->reactions->where('type','downvote')->where('user_id', auth()->id())->count()
                        ? 'text-red-500'
                        : 'text-gray-400 hover:text-red-400'
                    }}"
                data-type="downvote"
            >
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M19 9l-7 7-7-7" />
                </svg>
            </button>
        
            {{-- Favorite --}}
            <button
                class="article-react p-0 bg-transparent border-0
                    {{ $isFavorited
                        ? 'text-orange-600'
                        : 'text-gray-400 hover:text-orange-500'
                    }}"
                data-type="favorite"
            >
                <svg
                    class="w-5 h-5"
                    fill="{{ $isFavorited ? 'currentColor' : 'none' }}"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                >
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z" />
                </svg>
            </button>
        
        </div>

        {{-- comments --}}
        <div class="p-4">
            <h2 class="text-2xl font-bold mb-4">Comments</h2>
        
            <div id="comments-list">
                @foreach($article->comments->whereNull('parent_comment_id') as $comment)
                    @include('components.comment-compact', [
                        'comment' => $comment,
                        'currentUser' => $currentUser,
                        'storeRoute' => route('comments.store', $article->id)
                    ])
                @endforeach
            </div>
        
            @if($currentUser)
            <div class="mt-6">
                <textarea id="comment-content" class="w-full p-3 border rounded mb-2" placeholder="Write your comment..."></textarea>
                <input type="hidden" id="parent-comment-id" value="">
                <button id="submit-comment" class="bg-blue-600 text-white px-4 py-2 rounded">Post Comment</button>
            </div>
            @endif
        </div>
    </article>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // --- ELEMENTS
    const upvoteBtn = document.getElementById('upvote-button');
    const downvoteBtn = document.getElementById('downvote-button');
    const favoriteBtn = document.getElementById('favorite-button');
    const score = document.getElementById('article-score');
    if (score) {
        const value = parseInt(score.innerText, 10);
        updateScoreColor(score, value);
    }


    const submitBtn = document.getElementById('submit-comment');
    const contentInput = document.getElementById('comment-content');
    const parentInput = document.getElementById('parent-comment-id');

    const storeRouteTemplate = "{{ route('comments.store', $article->id) }}";
    const updateRouteTemplate = "{{ route('comments.update', ['comment' => 'COMMENT_ID']) }}";
    const deleteRouteTemplate = "{{ route('comments.destroy', ['comment' => 'COMMENT_ID']) }}";

    const submitTagBtn = document.getElementById('submit-tag');
    const newTagInput = document.getElementById('new-tag-name');
    // TAG ADDITION
    if(submitTagBtn){
        submitTagBtn.addEventListener('click', () => {
            const name = newTagInput.value.trim();
            if(!name) return alert('Tag name cannot be empty');

            fetch("{{ route('articles.addTag', $article->id) }}", {
                method: 'POST',
                headers: { 
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ name })
            })
            .then(res => res.json())
            .then(data => {
                if(data.success){
                    const tagContainer = document.querySelector('.article-tags');
                    const span = document.createElement('a');
                    span.href = "/tags/" + data.tag.id;
                    span.classList.add('px-3','py-1','rounded-full','bg-gray-200','text-gray-700','hover:bg-gray-300','transition');
                    span.textContent = data.tag.name;
                    tagContainer.appendChild(span);

                    newTagInput.value = '';
                }
            })
            .catch(err => console.error(err));
        });
    }
    // --- TAG FOLLOW/UNFOLLOW
    document.querySelectorAll('.tag-btn').forEach(btn => {
        btn.addEventListener('click', function () {

            const tagId = this.dataset.tagId;
            const isFollowed = this.dataset.followed === '1';

            const url = `/tags/${tagId}/follow`;
            const method = isFollowed ? 'DELETE' : 'POST';

            fetch(url, {
                method: method,
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json'
                }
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

    function updateScoreColor(scoreEl, value) {
        scoreEl.classList.remove(
            'text-orange-600',
            'text-blue-600',
            'text-gray-600'
        );

        if (value > 0) {
            scoreEl.classList.add('text-orange-600');
        } else if (value < 0) {
            scoreEl.classList.add('text-blue-600');
        } else {
            scoreEl.classList.add('text-gray-600');
        }
    }


    function routeWithId(template, id) {
        return template.replace('COMMENT_ID', id);
    }

    // --- ARTICLE REACTIONS
    document.querySelectorAll('.article-react').forEach(btn => {
        btn.addEventListener('click', () => {
            const type = btn.dataset.type;

            const isFavorited = btn.classList.contains('text-orange-600');

            let url;
            if (type === 'favorite') {
                url = isFavorited
                    ? "{{ route('article-reactions.unfavorite', $article->id) }}"
                    : "{{ route('article-reactions.favorite', $article->id) }}";
            } else {
                url = "{{ route('article-reactions.store', $article->id) }}";
            }

            fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': "{{ csrf_token() }}"
                },
                body: type === 'favorite' ? null : JSON.stringify({ type })
            })
            .then(res => res.json())
            .then(data => {

                if (type === 'favorite') {
                    const svg = btn.querySelector('svg');
                
                    btn.classList.toggle('text-orange-600');
                    btn.classList.toggle('text-gray-400');
                
                    svg.setAttribute(
                        'fill',
                        btn.classList.contains('text-orange-600')
                            ? 'currentColor'
                            : 'none'
                    );
                    return;
                }

                const upBtn = document.querySelector('.article-react[data-type="upvote"]');
                const downBtn = document.querySelector('.article-react[data-type="downvote"]');

                upBtn.classList.remove('text-green-600');
                downBtn.classList.remove('text-red-500');
            
                upBtn.classList.add('text-gray-400');
                downBtn.classList.add('text-gray-400');
            
                if (data.score !== undefined && score) {
                    score.innerText = data.score;
                    updateScoreColor(score, data.score);
                }

                if (type === 'upvote') {
                    upBtn.classList.toggle('text-green-600');
                    upBtn.classList.toggle('text-gray-400');
                }
            
                if (type === 'downvote') {
                    downBtn.classList.toggle('text-red-500');
                    downBtn.classList.toggle('text-gray-400');
                }

            })
            .catch(console.error);
        });
    });

    function resetVoteStyles(btn) {
        btn.classList.remove(
            'bg-green-200', 'border-green-300', 'text-green-700',
            'bg-red-200', 'border-red-300', 'text-red-700'
        );
        btn.classList.add('bg-gray-100', 'border-gray-200', 'text-gray-500');
    }

    document.querySelectorAll('.comment-score').forEach(scoreEl => {
        const value = parseInt(scoreEl.innerText, 10);
        updateScoreColor(scoreEl, value);
    });

    // --- COMMENT REACTIONS
    document.querySelectorAll(".comment-react").forEach(btn => {
        btn.addEventListener("click", () => {
            const container = btn.closest('.comment-container');
            if (container.dataset.commentStatus === 'deleted') {
                alert('This comment is deleted and cannot be reacted to.');
                return;
            }

            const id = btn.dataset.id;
            const type = btn.dataset.type;

            const isFavorited = btn.classList.contains('text-orange-600');

            const url = type === 'favorite'
                ? isFavorited
                    ? `/comments/${id}/reactions/unfavorite`
                    : `/comments/${id}/reactions/favorite`
                : `/comments/${id}/reactions`;

            fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: type === 'favorite' ? null : JSON.stringify({ type })
            })
            .then(res => res.json())
            .then(data => {
                if (type === 'favorite') {
                    const svg = btn.querySelector('svg');

                    btn.classList.toggle('text-orange-600');
                    btn.classList.toggle('text-gray-400');

                    svg.setAttribute(
                        'fill',
                        btn.classList.contains('text-orange-600')
                            ? 'currentColor'
                            : 'none'
                    );
                    return;
                }

                // --- UPDATE SCORE
                if (data.score !== undefined) {
                    const scoreEl = container.querySelector('.comment-score');
                    if (scoreEl) {
                        scoreEl.innerText = data.score;
                        updateScoreColor(scoreEl, data.score);
                    }
                }
                // --- UP / DOWN ICON STATE
                const upvoteBtn = container.querySelector('.comment-react[data-type="upvote"]');
                const downvoteBtn = container.querySelector('.comment-react[data-type="downvote"]');

                const upActive = upvoteBtn.classList.contains('text-green-600');
                const downActive = downvoteBtn.classList.contains('text-red-500');

                // toggle off
                if (
                    (type === 'upvote' && upActive) ||
                    (type === 'downvote' && downActive)
                ) {
                    upvoteBtn.classList.remove('text-green-600');
                    upvoteBtn.classList.add('text-gray-400');

                    downvoteBtn.classList.remove('text-red-500');
                    downvoteBtn.classList.add('text-gray-400');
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
            })
            .catch(err => console.error(err));
        });
    });

    // --- COMMENTS EVENTS
    document.addEventListener('click', function(e) {
        const target = e.target;

        // REPLY
        if(target.classList.contains('reply-button')) {
            const id = target.dataset.id;
            parentInput.value = id;
            contentInput.focus();
            submitBtn.dataset.storeRoute = target.dataset.storeRoute || storeRouteTemplate;
            return;
        }

        // OPEN EDIT
        if(target.classList.contains('edit-button')) {
            const id = target.dataset.id;
            const textP = document.querySelector(`p.comment-text[data-id="${id}"]`);
            const textarea = document.querySelector(`textarea.edit-box[data-id="${id}"]`);
            const saveBtn = document.querySelector(`button.save-edit[data-id="${id}"]`);
            const cancelBtn = document.querySelector(`button.cancel-edit[data-id="${id}"]`);
            if(textP && textarea && saveBtn && cancelBtn){
                textP.classList.add('hidden');
                textarea.classList.remove('hidden');
                saveBtn.classList.remove('hidden');
                cancelBtn.classList.remove('hidden');
            }
            return;
        }

        // CANCEL EDIT
        if(target.classList.contains('cancel-edit')) {
            const id = target.dataset.id;
            const textP = document.querySelector(`p.comment-text[data-id="${id}"]`);
            const textarea = document.querySelector(`textarea.edit-box[data-id="${id}"]`);
            const saveBtn = document.querySelector(`button.save-edit[data-id="${id}"]`);
            const cancelBtn = document.querySelector(`button.cancel-edit[data-id="${id}"]`);
            if(textP && textarea && saveBtn && cancelBtn){
                textP.classList.remove('hidden');
                textarea.classList.add('hidden');
                saveBtn.classList.add('hidden');
                cancelBtn.classList.add('hidden');
                textarea.value = textP.textContent.trim();
            }
            return;
        }

        // SAVE EDIT
        if(target.classList.contains('save-edit')) {
            const id = target.dataset.id;
            const textarea = document.querySelector(`textarea.edit-box[data-id="${id}"]`);
            if(!textarea) return;
            const newText = textarea.value.trim();
            if(newText.length === 0) {
                alert('Comment cannot be empty');
                return;
            }

            const url = routeWithId(updateRouteTemplate, id);
            fetch(url, {
                method: "PUT",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                body: JSON.stringify({ content: newText })
            })
            .then(res => res.json())
            .then(data => {
                if(data.success) {
                    const textP = document.querySelector(`p.comment-text[data-id="${id}"]`);
                    if(textP) textP.textContent = data.comment.content;
                    textarea.classList.add('hidden');
                    target.classList.add('hidden');
                    const cancelBtn = document.querySelector(`button.cancel-edit[data-id="${id}"]`);
                    if(cancelBtn) cancelBtn.classList.add('hidden');
                    textP.classList.remove('hidden');
                } else {
                    alert('Could not update comment');
                }
            })
            .catch(err => console.error(err));
            return;
        }
        // DELETE ---
        if(target.classList.contains('delete-button')) {
            const id = target.dataset.id;
            if(!confirm('Delete this comment?')) return;
        
            const container = document.querySelector(`.comment-container[data-comment-id="${id}"]`);
            if(!container) return;
        
            fetch(routeWithId(deleteRouteTemplate, id), {
                method: "DELETE",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                }
            })
            .then(res => res.json())
            .then(data => {
                if(data.success){
                    container.dataset.commentStatus = 'deleted'; 
                
                    container.querySelectorAll(
                        '.comment-react, .edit-box, .save-edit, .cancel-edit, .reply-button, .edit-button, .delete-button, .comment-score'
                    ).forEach(el => el.remove());
                
                    const textEl = container.querySelector('.comment-text');
                    if(textEl){
                        textEl.textContent = 'Comment deleted';
                        textEl.classList.add('text-gray-400', 'italic');
                    } else {
                        const p = document.createElement('p');
                        p.textContent = 'Comment deleted';
                        p.classList.add('text-gray-400', 'italic');
                        container.prepend(p);
                    }
                    location.reload();
                } else {
                    alert('Could not delete comment');
                }
            })
            .catch(err => console.error(err));
        }

    });

    // --- SUBMIT NEW COMMENT
    if(submitBtn){
        submitBtn.addEventListener('click', () => {
            const storeRoute = submitBtn.dataset.storeRoute || storeRouteTemplate;
            const payload = {
                content: contentInput.value.trim(),
                parent_comment_id: parentInput.value || null
            };
            if(!payload.content) {
                alert('Comment cannot be empty');
                return;
            }

            fetch(storeRoute, {
                method: 'POST',
                headers: { 
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify(payload)
            })
            .then(res => res.json())
            .then(data => {
                if(data.success){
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
</script>


@endpush

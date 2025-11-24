@extends('layouts.app')

@php
    $currentUser = Auth::user();
    $isFavorited = $currentUser
        ? $article->reactions->where('user_id', $currentUser->id)
                             ->where('type', 'favorite')
                             ->isNotEmpty()
        : false;
    $netVotes = $article->reactions->where('type', 'upvote')->count()
               - $article->reactions->where('type', 'downvote')->count();
@endphp


@section('content')
<div class="max-w-4xl mx-auto py-8 px-4">
    <article class="bg-white shadow-md rounded-xl overflow-hidden">
        {{-- Header --}}
        <header class="p-6 border-b border-gray-200">
            <h1 class="text-3xl font-bold text-gray-800 mb-2">{{ $article->title }}</h1>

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

            @if($article->cover_img_id)
                <div class="mt-4">
                    <img 
                        src="{{ $article->coverImage->file_path }}" 
                        alt="{{ $article->coverImage->alt_text }}" 
                        class="w-full max-h-96 object-cover rounded-lg shadow-sm"
                    >
                </div>
            @endif
        </header>

        {{-- Content --}}
        <section class="p-6 prose prose-lg text-gray-700">
            {!! nl2br(e($article->content)) !!}
        </section>

        {{-- Reactions --}}
        <div class="p-6 border-t border-gray-200 flex items-center gap-4">
            {{-- Upvote --}}
            <button id="upvote-button" class="px-4 py-2 rounded-lg transition
                @if($article->reactions->where('type','upvote')->where('user_id', auth()->id())->count())
                    bg-green-200
                @else
                    bg-gray-100 hover:bg-green-100
                @endif"
                data-url="{{ route('reactions.store', $article->id) }}"
                data-type="upvote"
                {{ $currentUser ? '' : 'disabled' }}
            >▲</button>

            <span id="score" class="font-medium">{{ $netVotes }}</span>

            {{-- Downvote --}}
            <button id="downvote-button" class="px-4 py-2 rounded-lg transition
                @if($article->reactions->where('type','downvote')->where('user_id', auth()->id())->count())
                    bg-red-200
                @else
                    bg-gray-100 hover:bg-red-100
                @endif"
                data-url="{{ route('reactions.store', $article->id) }}"
                data-type="downvote"
                {{ $currentUser ? '' : 'disabled' }}
            >▼</button>

            {{-- Favorite --}}
            <button id="favorite-button" class="px-4 py-2 rounded-lg transition
                @if($isFavorited)
                    bg-yellow-300
                @else
                    bg-gray-100 hover:bg-yellow-100
                @endif"
                data-url="{{ route('reactions.store', $article->id) }}"
                data-type="favorite"
                {{ $currentUser ? '' : 'disabled' }}
            >★</button>
        </div>
        
        {{-- comments --}}
        <div class="mt-10">
            <h2 class="text-2xl font-bold mb-4">Comments</h2>
        
            <div id="comments-list">
                @foreach($article->Comments->whereNull('parent_comment_id') as $comment)
                    @if($comment->isVisible())
                        @include('components.comment-compact', [
                            'comment' => $comment,
                            'currentUser' => $currentUser,
                            'storeRoute' => route('comments.store', $article->id)
                        ])
                    @endif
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
    // --- Reactions ---
    const upvoteBtn = document.getElementById('upvote-button');
    const downvoteBtn = document.getElementById('downvote-button');
    const favoriteBtn = document.getElementById('favorite-button');
    const score = document.getElementById('score');

    function sendReaction(btn) {
        const url = btn.dataset.url;
        const type = btn.dataset.type;

        fetch(url, {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": "{{ csrf_token() }}"
            },
            body: JSON.stringify({ type })
        })
        .then(res => res.json())
        .then(data => {
            if(data.score !== undefined) score.innerText = data.score;
            location.reload();
        })
        .catch(err => console.error(err));
    }

    [upvoteBtn, downvoteBtn, favoriteBtn].forEach(btn => {
        if(btn) btn.addEventListener("click", () => sendReaction(btn));
    });

    // --- Comments ---
    const submitBtn = document.getElementById('submit-comment');
    const contentInput = document.getElementById('comment-content');
    const parentInput = document.getElementById('parent-comment-id');

    document.addEventListener('click', function(e) {
        const container = e.target.closest('.comment-container');
        
        // --- Reply ---
        if(e.target.classList.contains('reply-button') && container){
            parentInput.value = container.dataset.commentId;
            contentInput.focus();
            submitBtn.dataset.storeRoute = e.target.dataset.storeRoute;
        }

        if(!container) return;

        // --- Edit ---
        if(e.target.classList.contains('edit-button')){
            container.querySelector('p.comment-text').classList.add('hidden');
            container.querySelector('textarea.edit-box').classList.remove('hidden');
            container.querySelector('button.save-edit').classList.remove('hidden');
            container.querySelector('button.cancel-edit').classList.remove('hidden');
        }

        // --- Cancel Edit ---
        if(e.target.classList.contains('cancel-edit')){
            container.querySelector('p.comment-text').classList.remove('hidden');
            container.querySelector('textarea.edit-box').classList.add('hidden');
            container.querySelector('button.save-edit').classList.add('hidden');
            container.querySelector('button.cancel-edit').classList.add('hidden');
        }

        // --- Save Edit ---
        if(e.target.classList.contains('save-edit')){
            console.log("Save button clicked");
            const textarea = container.querySelector('textarea.edit-box');
            if(!textarea) return;
            const id = textarea.dataset.id;
            const newText = textarea.value;
            console.log("Textarea value:", newText);
        
            fetch(`/comments/${id}`, {
                method: "PUT",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                body: JSON.stringify({ content: newText })
            })
            .then(res => {
                console.log("Response status:", res.status);
                return res.json();
            })
            .then(data => {
                console.log("Data returned:", data);
                if(data.success) {
                    const parentInput = document.getElementById('parent-comment-id');
                    const contentInput = document.getElementById('comment-content');
                    if(parentInput) parentInput.value = '';
                    if(contentInput) contentInput.value = '';

                    const editBoxes = document.querySelectorAll('textarea.edit-box');
                    editBoxes.forEach(tb => tb.classList.add('hidden'));
                    const saveBtns = document.querySelectorAll('button.save-edit');
                    saveBtns.forEach(btn => btn.classList.add('hidden'));
                    const cancelBtns = document.querySelectorAll('button.cancel-edit');
                    cancelBtns.forEach(btn => btn.classList.add('hidden'));
                    location.reload();
                }

            })
            .catch(err => console.error(err));
        }


        // --- Delete ---
        if(e.target.classList.contains('delete-button')){
            const id = container.dataset.commentId;
            if(!confirm("Delete this comment?")) return;

            fetch(`/comments/${id}`, {
                method: "DELETE",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                }
            })
            .then(res => res.json())
            .then(data => { 
                if(data.success) {
                    const parentInput = document.getElementById('parent-comment-id');
                    const contentInput = document.getElementById('comment-content');
                    if(parentInput) parentInput.value = '';
                    if(contentInput) contentInput.value = '';
                
                    const editBoxes = document.querySelectorAll('textarea.edit-box');
                    editBoxes.forEach(tb => tb.classList.add('hidden'));
                    const saveBtns = document.querySelectorAll('button.save-edit');
                    saveBtns.forEach(btn => btn.classList.add('hidden'));
                    const cancelBtns = document.querySelectorAll('button.cancel-edit');
                    cancelBtns.forEach(btn => btn.classList.add('hidden'));
                
                    location.reload();
                }
            })
            .catch(err => console.error(err));
        }
    });

    // --- Submit New Comment ---
    if(submitBtn){
        submitBtn.addEventListener('click', () => {
            const storeRoute = submitBtn.dataset.storeRoute || "{{ route('comments.store', $article->id) }}";
        
            fetch(storeRoute, {
                method: 'POST',
                headers: { 
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    content: contentInput.value,
                    parent_comment_id: parentInput.value || null
                })
            })
            .then(res => res.json())
            .then(data => {
                if(data.success){
                    contentInput.value = '';
                    parentInput.value = ''; 
                    location.reload();
                }
            })
            .catch(err => console.error(err));
        });
    }
});
</script>
@endpush

@extends('layouts.app')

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
                @endif
            ">
                ▲
            </button>
        
            <span id="score" class="font-medium">
                {{ $article->reactions->where('type', 'upvote')->count()
                - $article->reactions->where('type', 'downvote')->count() }}
            </span>
        
            {{-- Downvote --}}
            <button id="downvote-button" class="px-4 py-2 rounded-lg transition
                @if($article->reactions->where('type','downvote')->where('user_id', auth()->id())->count())
                    bg-red-200
                @else
                    bg-gray-100 hover:bg-red-100
                @endif
            ">
                ▼
            </button>
        
            {{-- Favorite --}}
            <button id="favorite-button" class="px-4 py-2 rounded-lg transition
                @if($article->reactions->where('type','favorite')->where('user_id', auth()->id())->count())
                    bg-yellow-300
                @else
                    bg-gray-100 hover:bg-yellow-100
                @endif
            ">
                ★
            </button>
        </div>
        <section class="p-6 prose prose-lg text-gray-700">
            {!! nl2br(e($article->content)) !!}
        </section>
        
        {{-- comments --}}
        <div class="mt-10">
            <h2 class="text-2xl font-bold mb-4">Comments</h2>
        
            <div id="comments-list">
                @foreach($article->comments->whereNull('parent_comment_id')->where(fn($c)=> $c->isVisible()) as $comment)
                    @include('components.comment-compact', ['comment' => $comment])
                @endforeach
            </div>
        
            {{-- Form for comments --}}
            <div class="mt-6">
                <textarea id="comment-content" class="w-full p-3 border rounded mb-2" placeholder="Write your comment..."></textarea>
                <input type="hidden" id="parent-comment-id" value="">
                <button id="submit-comment" class="bg-blue-600 text-white px-4 py-2 rounded">Post Comment</button>
            </div>
        </div>
    </article>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const articleId = "{{ $article->id }}";

    // --- Reactions ---
    const upvoteBtn = document.getElementById('upvote-button');
    const downvoteBtn = document.getElementById('downvote-button');
    const favoriteBtn = document.getElementById('favorite-button');
    const score = document.getElementById('score');

    function sendReaction(type) {
        fetch(`/articles/${articleId}/reactions`, {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": "{{ csrf_token() }}"
            },
            body: JSON.stringify({ type })
        })
        .then(res => res.json())
        .then(data => {
            score.innerText = data.score;

            if (type === "upvote") {
                if (data.action === "removed") {
                    upvoteBtn.classList.remove("bg-green-200");
                    upvoteBtn.classList.add("bg-gray-100");
                } else {
                    upvoteBtn.classList.add("bg-green-200");
                    upvoteBtn.classList.remove("bg-gray-100");
                    downvoteBtn.classList.remove("bg-red-200"); 
                }
            }

            if (type === "downvote") {
                if (data.action === "removed") {
                    downvoteBtn.classList.remove("bg-red-200");
                    downvoteBtn.classList.add("bg-gray-100");
                } else {
                    downvoteBtn.classList.add("bg-red-200");
                    downvoteBtn.classList.remove("bg-gray-100");
                    upvoteBtn.classList.remove("bg-green-200"); 
                }
            }

            if (type === "favorite") {
                if (data.action === "removed") {
                    favoriteBtn.classList.remove("bg-yellow-300");
                    favoriteBtn.classList.add("bg-gray-100");
                } else {
                    favoriteBtn.classList.add("bg-yellow-300");
                    favoriteBtn.classList.remove("bg-gray-100");
                }
            }
        })
        .catch(err => console.error(err));
    }

    if(upvoteBtn) upvoteBtn.addEventListener("click", () => sendReaction("upvote"));
    if(downvoteBtn) downvoteBtn.addEventListener("click", () => sendReaction("downvote"));
    if(favoriteBtn) favoriteBtn.addEventListener("click", () => sendReaction("favorite"));

    // --- Comments ---
    const submitBtn = document.getElementById('submit-comment');
    const contentInput = document.getElementById('comment-content');
    const parentInput = document.getElementById('parent-comment-id');

    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('reply-button')) {
            parentInput.value = e.target.dataset.id;
            contentInput.focus();
        }
    });

    if(submitBtn) {
        submitBtn.addEventListener('click', () => {
            fetch(`/articles/${articleId}/comments`, {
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
                    location.reload(); 
                }
            });
        });
    }
});
</script>
@endpush
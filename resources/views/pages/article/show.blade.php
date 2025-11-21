@extends('layouts.app')



@section('content')
<article class="article-page">
    <header class="article-header">
        <h1>{{ $article->title }}</h1>

        <div class="article-meta">
            <span class="author">
                By <a href="{{ route('users.show', $article->author->id) }}">
                    {{ $article->author->name }}
                </a>
            </span>

            <span class="date">
                {{ $article->publish_date->format('F j, Y') }}
            </span>
        </div>

        @if($article->cover_img_id)
            <img src="{{ $article->coverImage->file_path }}" 
                 alt="{{ $article->coverImage->alt_text }}" 
                 class="cover-image">
        @endif
    </header>

    <section class="article-content">
        {!! nl2br(e($article->content)) !!}
    </section>

    <div id="reactions" data-article="{{ $article->id }}" style="margin-top: 20px;">

        <button class="button" id="upvote-button">▲</button>

        <button class="button" id="downvote-button">▼</button>
        <span id="score" style="margin-left: 15px; font-weight:bold;">
            Score: 
            {{ $article->reactions->where('type', 'upvote')->count()
            - $article->reactions->where('type', 'downvote')->count() }}
        </span>
    </div>
</article>

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const reactions = document.getElementById('reactions');
        const articleId = reactions.dataset.article;

        const upvoteBtn = document.getElementById('upvote-button');
        const downvoteBtn = document.getElementById('downvote-button');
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
                score.innerText = "Score: " + data.score;
            })
            .catch(err => console.error(err));
        }

        upvoteBtn.addEventListener("click", () => sendReaction("upvote"));
        downvoteBtn.addEventListener("click", () => sendReaction("downvote"));
    });


</script>
@endpush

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
            <button id="upvote-button" class="px-4 py-2 bg-gray-100 rounded-lg hover:bg-green-100 transition">▲</button>
            <span id="score" class="font-medium">
                {{ $article->reactions->where('type', 'upvote')->count()
                - $article->reactions->where('type', 'downvote')->count() }}
            </span>
            <button id="downvote-button" class="px-4 py-2 bg-gray-100 rounded-lg hover:bg-red-100 transition">▼</button>
        </div>
    </article>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const reactions = document.getElementById('reactions');
    const articleId = "{{ $article->id }}";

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
            score.innerText =data.score;
        })
        .catch(err => console.error(err));
    }

    upvoteBtn.addEventListener("click", () => sendReaction("upvote"));
    downvoteBtn.addEventListener("click", () => sendReaction("downvote"));
});
</script>
@endpush
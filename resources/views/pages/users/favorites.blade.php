@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-6">
        <a href="{{ route('users.show', $user->id) }}" class="text-orange-500 hover:text-orange-600 flex items-center gap-2 mb-4">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
            Back to Profile
        </a>
        <h1 class="text-3xl font-bold text-gray-800">Your Favorites</h1>
    </div>

    {{-- Tabs --}}
    <div class="flex gap-4 border-b mb-6">
        <button id="articles-tab" class="px-4 py-2 border-b-2 border-orange-500 font-semibold text-orange-500">
            Articles ({{ $favoritedArticles->total() }})
        </button>
        <button id="comments-tab" class="px-4 py-2 border-b-2 border-transparent font-semibold text-gray-600 hover:text-gray-800">
            Comments ({{ $favoritedComments->total() }})
        </button>
    </div>

    {{-- Articles Section --}}
    <div id="articles-section">
        @if($favoritedArticles->isEmpty())
            <div class="bg-white rounded-lg shadow p-8 text-center">
                <svg class="w-16 h-16 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/>
                </svg>
                <h3 class="text-xl font-semibold text-gray-700 mb-2">No Favorite Articles</h3>
                <p class="text-gray-500">You haven't favorited any articles yet.</p>
            </div>
        @else
            <div class="space-y-6">
                @foreach($favoritedArticles as $article)
                    <x-news-card :article="$article"/>
                @endforeach
            </div>
            
            <div class="mt-8">
                {{ $favoritedArticles->links() }}
            </div>
        @endif
    </div>

    {{-- Comments Section --}}
    <div id="comments-section" class="hidden">
        @if($favoritedComments->isEmpty())
            <div class="bg-white rounded-lg shadow p-8 text-center">
                <svg class="w-16 h-16 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                </svg>
                <h3 class="text-xl font-semibold text-gray-700 mb-2">No Favorite Comments</h3>
                <p class="text-gray-500">You haven't favorited any comments yet.</p>
            </div>
        @else
            <div class="space-y-4">
                @foreach($favoritedComments as $comment)
                    <div class="bg-white rounded-lg shadow p-6">
                        <div class="flex items-start justify-between mb-3">
                            <div class="flex items-center gap-3">
                                <img src="{{ $comment->user->profileImage ? asset($comment->user->profileImage->file_path) : asset('img/default_profile.png') }}" 
                                     alt="{{ $comment->user->name }}"
                                     class="w-10 h-10 rounded-full object-cover">
                                <div>
                                    <p class="font-semibold">{{ $comment->user->name }}</p>
                                    <p class="text-sm text-gray-500">{{ $comment->created_at->diffForHumans() }}</p>
                                </div>
                            </div>
                        </div>
                        
                        <p class="text-gray-700 mb-3">{{ $comment->displayContent() }}</p>
                        
                        <a href="{{ route('articles.show', $comment->article_id) }}" 
                           class="text-orange-500 hover:text-orange-600 text-sm font-medium">
                            View in article: {{ $comment->article->title }}
                        </a>
                    </div>
                @endforeach
            </div>
            
            <div class="mt-8">
                {{ $favoritedComments->links() }}
            </div>
        @endif
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const articlesTab = document.getElementById('articles-tab');
    const commentsTab = document.getElementById('comments-tab');
    const articlesSection = document.getElementById('articles-section');
    const commentsSection = document.getElementById('comments-section');

    articlesTab.addEventListener('click', function() {
        articlesTab.classList.add('border-orange-500', 'text-orange-500');
        articlesTab.classList.remove('border-transparent', 'text-gray-600');
        commentsTab.classList.remove('border-orange-500', 'text-orange-500');
        commentsTab.classList.add('border-transparent', 'text-gray-600');
        
        articlesSection.classList.remove('hidden');
        commentsSection.classList.add('hidden');
    });

    commentsTab.addEventListener('click', function() {
        commentsTab.classList.add('border-orange-500', 'text-orange-500');
        commentsTab.classList.remove('border-transparent', 'text-gray-600');
        articlesTab.classList.remove('border-orange-500', 'text-orange-500');
        articlesTab.classList.add('border-transparent', 'text-gray-600');
        
        commentsSection.classList.remove('hidden');
        articlesSection.classList.add('hidden');
    });
});
</script>
@endsection
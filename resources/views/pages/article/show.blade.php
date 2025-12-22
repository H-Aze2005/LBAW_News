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
<div class="max-w-4xl mx-auto py-8 px-4" data-article-id="{{ $article->id }}">
    <article class="bg-white shadow-md rounded-xl overflow-hidden">
        {{-- Header --}}
        <header class="p-6 border-b border-gray-200">
            <div class="flex items-center justify-between mb-2">
                <h2 class="text-3xl font-bold text-gray-800">
                    {{ $article->title }}
                </h2>
                {{-- Report SVG --}}
                
                @if (Auth::check())
                    <a href="{{ route('reports.create.article', $article->id) }}" class="text-orange-500 hover:text-red-600" title="Report article">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-10">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                          </svg>
                    </a>
                
                @endif
                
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
        <div class="p-6 prose prose-lg text-gray-700 whitespace-pre-wrap">
            {{ $article->content }}
        </div>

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
@props(['comment', 'currentUser' => null, 'storeRoute'])
@php
    $userUpvote = auth()->check()
        ? $comment->reactions
            ->where('user_id', auth()->id())
            ->where('type', 'upvote')
            ->isNotEmpty()
        : false;

    $userDownvote = auth()->check()
        ? $comment->reactions
            ->where('user_id', auth()->id())
            ->where('type', 'downvote')
            ->isNotEmpty()
        : false;

    $userFavorite = auth()->check()
        ? $comment->reactions
            ->where('user_id', auth()->id())
            ->where('type', 'favorite')
            ->isNotEmpty()
        : false;
@endphp





@if($comment)
<div class="mb-4 border-l pl-4 comment-container" 
     data-comment-id="{{ $comment->id }}" 
     data-comment-status="{{ $comment->status }}">

    {{-- Main comment --}}
    @if($comment->status === 'visible')
        <p class="font-semibold">{{ $comment->user->name }}</p>
        <p class="comment-text" data-id="{{ $comment->id }}">{{ $comment->displayContent() }}</p>

    {{-- Reactions --}}
    <div class="flex items-center gap-2 mt-2">
        {{-- Upvote --}}
        <button
            class="comment-react p-0 bg-transparent border-0
                {{ $userUpvote
                    ? 'text-green-600'
                    : 'text-gray-400 hover:text-green-500'
                }}"
            data-id="{{ $comment->id }}"
            data-type="upvote"
        >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M5 15l7-7 7 7" />
            </svg>
        </button>
            
        {{-- Score --}}
        <span class="comment-score font-medium text-sm text-gray-600">
            {{ $comment->score() }}
        </span>

        {{-- Downvote --}}
        <button
            class="comment-react p-0 bg-transparent border-0
                {{ $userDownvote
                    ? 'text-red-500'
                    : 'text-gray-400 hover:text-red-400'
                }}"
            data-id="{{ $comment->id }}"
            data-type="downvote"
        >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M19 9l-7 7-7-7" />
            </svg>
        </button>

            
        {{-- Favorite --}}
        <button
            class="comment-react p-0 bg-transparent border-0
                {{ $userFavorite
                    ? 'text-orange-600'
                    : 'text-gray-400 hover:text-orange-500'
                }}"
            data-id="{{ $comment->id }}"
            data-type="favorite"
        >
            <svg
                class="w-4 h-4"
                fill="{{ $userFavorite ? 'currentColor' : 'none' }}"
                stroke="currentColor"
                viewBox="0 0 24 24"
            >
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z" />
            </svg>
        </button>
  
    </div>



        {{-- Edit box for author --}}
        @if($currentUser && $currentUser->id === $comment->user_id)
            <textarea class="edit-box hidden w-full p-2 border rounded mt-2" data-id="{{ $comment->id }}">{{ $comment->displayContent() }}</textarea>
            <button class="save-edit hidden bg-green-600 text-white px-2 py-1 rounded text-sm" data-id="{{ $comment->id }}">Save</button>
            <button class="cancel-edit hidden text-gray-600 text-sm" data-id="{{ $comment->id }}">Cancel</button>
        @endif

    @else
        {{-- Deleted comment --}}
        <p class="text-gray-400 italic">{{ $comment->user->name }} deleted this comment</p>
    @endif

    {{-- Actions --}}
    <div class="mt-2 flex gap-3">
        @if($currentUser && $comment->status === 'visible')
            <button class="text-sm text-blue-600 reply-button" data-id="{{ $comment->id }}" data-store-route="{{ $storeRoute }}">Reply</button>
        @endif

        @if($currentUser && $comment->status === 'visible')
            @can('update', $comment)
                <button class="text-sm text-yellow-600 edit-button" data-id="{{ $comment->id }}">Edit</button>
            @endcan
                
            @can('delete', $comment)
                <button class="text-sm text-red-600 delete-button" data-id="{{ $comment->id }}">Delete</button>
            @endcan
        @endif
    </div>

    {{-- Replies--}}
    @if($comment->replies->count())
        <div class="ml-6 mt-3 border-l pl-4">
            @foreach($comment->replies as $reply)
                @include('components.comment-compact', [
                    'comment' => $reply,
                    'currentUser' => $currentUser,
                    'storeRoute' => $storeRoute
                ])
            @endforeach
        </div>
    @endif

</div>
@endif

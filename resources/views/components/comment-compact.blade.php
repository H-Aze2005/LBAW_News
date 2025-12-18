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
        <button class="comment-react px-3 py-1 rounded-lg border transition
            {{ $userUpvote
                ? 'bg-green-200 border-green-300'
                : 'bg-gray-100 border-gray-200 hover:bg-green-100'
            }}"
            data-id="{{ $comment->id }}"
            data-type="upvote"
        >▲</button>
            
        {{-- Score --}}
        <span class="comment-score font-medium text-sm text-gray-700">
            {{ $comment->score() }}
        </span>

        {{-- Downvote --}}
        <button class="comment-react px-3 py-1 rounded-lg border transition
            {{ $userDownvote
                ? 'bg-red-200 border-red-300'
                : 'bg-gray-100 border-gray-200 hover:bg-red-100'
            }}"
            data-id="{{ $comment->id }}"
            data-type="downvote"
        >▼</button>
            
        {{-- Favorite --}}
        <button class="comment-react px-3 py-1 rounded-lg border transition
            {{ $userFavorite
                ? 'bg-yellow-300 border-yellow-400'
                : 'bg-gray-100 border-gray-200 hover:bg-yellow-100'
            }}"
            data-id="{{ $comment->id }}"
            data-type="favorite"
        >★</button>
    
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

        @if($currentUser && $comment->status === 'visible' && $currentUser->id === $comment->user_id)
            <button class="text-sm text-yellow-600 edit-button" data-id="{{ $comment->id }}">Edit</button>
            <button class="text-sm text-red-600 delete-button" data-id="{{ $comment->id }}">Delete</button>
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

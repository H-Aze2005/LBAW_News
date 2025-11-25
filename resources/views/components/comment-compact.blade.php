@props(['comment', 'currentUser' => null, 'storeRoute'])


@if($comment)
<div class="mb-4 border-l pl-4 comment-container" data-comment-id="{{ $comment->id }}" data-comment-status="{{ $comment->status }}">

    {{-- main comment --}}
    @if($comment->isVisible())
        <p class="font-semibold">{{ $comment->user->name }}</p>
        <p class="comment-text" data-id="{{ $comment->id }}">{{ $comment->displayContent() }}</p>
        <button class="comment-react" data-id="{{ $comment->id }}" data-type="upvote">▲</button>
        <span class="comment-score">{{ $comment->score() }}</span>
        <button class="comment-react" data-id="{{ $comment->id }}" data-type="downvote">▼</button>
        <button class="comment-react" data-id="{{ $comment->id }}" data-type="favorite">★</button>
    @else
        <p class="text-gray-400 italic">Comment deleted</p>
    @endif

    {{-- Edit box: --}}
    @if($comment->isVisible() && $currentUser && $currentUser->id === $comment->user_id)
        <textarea class="edit-box hidden w-full p-2 border rounded mt-2" data-id="{{ $comment->id }}">{{ $comment->displayContent() }}</textarea>
        <button class="save-edit hidden bg-green-600 text-white px-2 py-1 rounded text-sm" data-id="{{ $comment->id }}">Save</button>
        <button class="cancel-edit hidden text-gray-600 text-sm" data-id="{{ $comment->id }}">Cancel</button>
    @endif

    {{-- Actions --}}
    <div class="mt-2 flex gap-3">
        @if($currentUser && $comment->isVisible())
            <button
                class="text-sm text-blue-600 reply-button"
                data-id="{{ $comment->id }}"
                data-store-route="{{ $storeRoute }}"
            >
                Reply
            </button>
        @endif

        @if($comment->isVisible() && $currentUser && $currentUser->id === $comment->user_id)
            <button class="text-sm text-yellow-600 edit-button" data-id="{{ $comment->id }}">Edit</button>
            <button class="text-sm text-red-600 delete-button" data-id="{{ $comment->id }}">Delete</button>
        @endif
    </div>

    {{-- replies--}}
    @if($comment->replies->where('status', 'visible')->count())
        <div class="ml-6 mt-3 border-l pl-4">
            @foreach($comment->replies->where('status', 'visible') as $reply)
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


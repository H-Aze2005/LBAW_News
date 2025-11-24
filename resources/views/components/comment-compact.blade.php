@props(['comment', 'currentUser' => null, 'storeRoute'])

@if($comment || $comment->replies->count())
<div class="mb-4 border-l pl-4 comment-container" data-comment-id="{{ $comment->id }}" data-comment-status="{{ $comment->status }}">

    {{-- main comment--}}
    @if($comment->isVisible())
        <p class="font-semibold">{{ $comment->user->name }}</p>
        <p class="comment-text">{{ $comment->displayContent() }}</p>
    @else
        <p class="text-gray-400 italic">Comment deleted</p>
    @endif

    {{-- Edit box--}}
    @if($currentUser && $currentUser->id === $comment->user_id && $comment->isVisible())
        <textarea class="edit-box hidden w-full p-2 border rounded mt-2" data-id="{{ $comment->id }}">{{ $comment->content }}</textarea>
        <button class="save-edit hidden bg-green-600 text-white px-2 py-1 rounded text-sm" data-id="{{ $comment->id }}">Save</button>
        <button class="cancel-edit hidden text-gray-600 text-sm" data-id="{{ $comment->id }}">Cancel</button>
    @endif

    {{-- Actions --}}
    <div class="mt-2 flex gap-3">
        {{-- Reply --}}
        @if($currentUser && $comment->isVisible())
            <button class="text-sm text-blue-600 reply-button" data-store-route="{{ $storeRoute }}">Reply</button>
        @endif

        {{-- Edit/Delete --}}
        @if($currentUser && $currentUser->id === $comment->user_id && $comment->isVisible())
            <button class="text-sm text-yellow-600 edit-button">Edit</button>
            <button class="text-sm text-red-600 delete-button">Delete</button>
        @endif
    </div>

    {{-- rendering replies--}}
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

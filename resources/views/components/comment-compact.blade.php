@props(['comment', 'currentUser' => null, 'storeRoute'])

<div class="mb-4 border-l pl-4">
    <p class="font-semibold">{{ $comment->user->name }}</p>
    <p>{{ $comment->content }}</p>

    @if($currentUser)
        <button 
            class="text-sm text-blue-600 reply-button" 
            data-id="{{ $comment->id }}" 
            data-store-route="{{ $storeRoute }}"
        >
            Reply
        </button>
    @endif

    @if($comment->replies->count())
        <div class="ml-6 mt-3 border-l pl-4">
            @foreach($comment->replies as $reply)
                @if($reply->isVisible())
                    @include('components.comment-compact', [
                        'comment' => $reply,
                        'currentUser' => $currentUser,
                        'storeRoute' => $storeRoute
                    ])
                @endif
            @endforeach
        </div>
    @endif
</div>

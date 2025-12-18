@props(['article', 'currentUser' => Auth::user(), 'compact' => false])

@php
    $netVotes = $article->reactions->where('type', 'upvote')->count()- $article->reactions->where('type', 'downvote')->count();
    $isFavorited = $currentUser 
        ? $article->reactions->where('user_id', $currentUser->id)->where('type', 'favorite')->isNotEmpty() 
        : false;
    $followedTagIds = auth()->check()
    ? auth()->user()->followedTags()->pluck('tag.id')->toArray()
    : [];
    // Calculate time ago inline
    $now = now();
    $published = \Carbon\Carbon::parse($article->publish_date);
    $diffMinutes = abs($published->diffInMinutes($now));
    
    if ($diffMinutes < 60) {
        $timeAgo = round($diffMinutes) . 'm ago';
    } elseif ($diffMinutes < 1440) {
        $timeAgo = round($published->diffInHours($now)) . 'h ago';
    } else {
        $timeAgo = round($published->diffInDays($now)) . 'd ago';
    }
@endphp

<div class="overflow-hidden hover:shadow-lg transition-shadow bg-white rounded-lg border">
    <div class="flex gap-3 p-3 lg:gap-4 lg:p-4">
        {{-- Image Column - Responsive sizing --}}
        <div class="w-20 h-20 lg:w-32 lg:h-32 flex-shrink-0">
            <div class="relative w-full h-full overflow-hidden rounded-lg {{ $article->coverImage ? '' : 'flex items-center justify-center bg-gray-100' }}">
                @if($article->coverImage)
                    <img 
                        src="{{ $article->coverImage ? asset($article->coverImage->file_path) : asset('fallback.jpg') }}" 
                        alt="{{ $article->title }}"
                        class="w-full h-full object-cover"
                    />
                @else
                    <svg class="text-gray-400 w-8 h-8 lg:w-12 lg:h-12" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                        <path d="M14.7 2H5.3C3.48 2 2 3.48 2 5.3v9.4C2 16.52 3.48 18 5.3 18h9.4c1.82 0 3.3-1.48 3.3-3.3V5.3C18 3.48 16.52 2 14.7 2zm1.5 12.7c0 .83-.67 1.5-1.5 1.5H5.3c-.83 0-1.5-.67-1.5-1.5V5.3c0-.83.67-1.5 1.5-1.5h9.4c.83 0 1.5.67 1.5 1.5v9.4z"></path><path d="M12 11.1H6v1.8h6v-1.8zM14 7.1H6v1.8h8V7.1z"></path>
                    </svg>
                @endif
            </div>
        </div>

        {{-- Content Column --}}
        <div class="flex-1 min-w-0">
            {{-- Title and Actions --}}
            <div class="flex items-start justify-between gap-2 mb-2">
                <a 
                    href="{{ route('articles.show', $article->id) }}"
                    class="hover:text-orange-600 transition-colors flex-1 min-w-0"
                >
                    <h3 class="text-base lg:text-lg font-semibold line-clamp-2">{{ $article->title }}</h3>
                </a>
                
                {{-- Edit & Delete --}}
                @if(auth()->check() && auth()->id() === $article->author_id)
                    <div class="flex items-center gap-2 text-sm text-gray-600">
                        <a href="{{ route('articles.edit', $article->id) }}" class="hover:text-orange-600">
                            Edit
                        </a>
                        <span class="text-gray-400">•</span>
                        <form action="{{ route('articles.destroy', $article->id) }}" method="POST" onsubmit="return confirm('Delete this article?')" class="inline m-0">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="hover:text-orange-600">
                                Delete
                            </button>
                        </form>
                    </div>
                @endif
            </div>

            {{-- Tags --}}
            @if($article->tags->isNotEmpty())
                <div class="flex gap-1 lg:gap-2 mb-2 flex-wrap">
                    @foreach($article->tags->take(3) as $tag)
                        @php
                            $isFollowed = in_array($tag->id, $followedTagIds);
                        @endphp
                        <span class="text-xs px-2 py-0.5 rounded
                            {{ $isFollowed
                                ? 'bg-orange-100 text-orange-700 border border-orange-300'
                                : 'bg-gray-100 text-gray-800'
                            }}">
                            {{ $tag->name }}
                        </span>
                    @endforeach
                    @if($article->tags->count() > 3)
                        <span class="text-gray-400 text-xs">+{{ $article->tags->count() - 3 }}</span>
                    @endif
                </div>
            @endif

            {{-- Meta Info - Responsive Layout --}}
            <div class="flex flex-wrap lg:flex-nowrap items-center gap-x-3 gap-y-1 text-gray-500 text-xs lg:text-sm mt-4">
                {{-- Vote Section --}}
                <div class="flex items-center gap-1">
                    <button class="p-1 rounded
                        {{ $article->reactions->where('user_id', $currentUser?->id)->where('type','upvote')->isNotEmpty() ? 'text-green-600' : 'text-gray-500' }}
                        {{ $currentUser ? '' : 'opacity-50 cursor-not-allowed' }}"
                        {{ $currentUser ? '' : 'disabled' }}
                    >
                        <svg class="w-4 h-4 lg:w-5 lg:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7" />
                        </svg>
                    </button>
                
                    <span class="{{ $netVotes > 0 ? 'text-orange-600' : ($netVotes < 0 ? 'text-blue-600' : 'text-gray-600') }} font-medium">
                        {{ $netVotes }}
                    </span>
                
                    <button class="p-1 rounded
                        {{ $article->reactions->where('user_id', $currentUser?->id)->where('type','downvote')->isNotEmpty() ? 'text-red-600' : 'text-gray-500' }}
                        {{ $currentUser ? '' : 'opacity-50 cursor-not-allowed' }}"
                        {{ $currentUser ? '' : 'disabled' }}
                    >
                        <svg class="w-4 h-4 lg:w-5 lg:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                </div>

                <span class="text-gray-400 hidden lg:inline">•</span>

                {{-- Author with Profile Image --}}
                <a href="{{ route('users.show', $article->author->id) }}" class="flex items-center gap-1.5 hover:text-orange-600 transition-colors truncate max-w-[150px] lg:max-w-none">
                    <img 
                        src="{{ $article->author->profileImage ? asset($article->author->profileImage->file_path) : asset('img/default_profile.png') }}" 
                        alt="{{ $article->author->name }}"
                        class="w-4 h-4 lg:w-5 lg:h-5 rounded-full object-cover flex-shrink-0"
                    />
                    <span class="truncate">{{ $article->author->name }}</span>
                </a>

                <span class="text-gray-400">•</span>
                <span>{{ $timeAgo }}</span>

                <span class="text-gray-400 hidden lg:inline">•</span>

                <div class="flex items-center gap-3 lg:gap-4">
                    <a href="{{ route('articles.show', $article->id) }}" class="flex items-center gap-1 hover:text-orange-600 transition-colors">
                        <svg class="w-3.5 h-3.5 lg:w-4 lg:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                        </svg>
                        <span>{{ $article->comments->count() }}</span>
                    </a>

                    <button
                        class="p-0.5 {{ $isFavorited ? 'text-orange-600' : 'text-gray-500' }} {{ $currentUser ? '' : 'opacity-50 cursor-not-allowed' }}"
                        {{ $currentUser ? '' : 'disabled' }}
                        onclick="toggleFavorite({{ $article->id }})"
                    >
                        <svg class="w-3.5 h-3.5 lg:w-4 lg:h-4" fill="{{ $isFavorited ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z" />
                        </svg>
                    </button>

                    <button 
                        class="p-0.5 text-gray-500 share-button"
                        data-article-id="{{ $article->id }}"
                        data-view-type="compact"
                    >
                        <svg class="w-3.5 h-3.5 lg:w-4 lg:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        {{-- Share Modal --}}
        <div 
            id="share-modal-compact-{{ $article->id }}" 
            class="fixed inset-0 z-50 hidden bg-black bg-opacity-50 flex items-center justify-center"
        >
            <div class="bg-white rounded-lg p-6 w-80">
                <h3 class="text-lg font-semibold mb-4">Share this article</h3>
                <div class="flex flex-col gap-3">
                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ route('articles.show', $article->id) }}" 
                    target="_blank" 
                    class="flex items-center gap-2 text-blue-600 hover:underline">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M22 12c0-5.52-4.48-10-10-10S2 6.48 2 12c0 4.84 3.44 8.87 8 9.8v-6.93H7.5v-2.87H10V9.5c0-2.5 1.5-3.87 3.78-3.87 1.1 0 2.24.2 2.24.2v2.46h-1.26c-1.24 0-1.62.77-1.62 1.56v1.87h2.75l-.44 2.87h-2.31v6.93c4.56-.93 8-4.96 8-9.8z"/>
                        </svg>
                        Facebook
                    </a>
                    <a href="https://twitter.com/intent/tweet?url={{ route('articles.show', $article->id) }}" 
                    target="_blank" 
                    class="flex items-center gap-2 text-blue-400 hover:underline">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M22.46 6c-.77.35-1.6.58-2.46.69a4.28 4.28 0 001.88-2.37 8.56 8.56 0 01-2.71 1.03 4.28 4.28 0 00-7.29 3.9A12.14 12.14 0 013 4.89a4.28 4.28 0 001.32 5.71 4.26 4.26 0 01-1.94-.54v.05a4.28 4.28 0 003.44 4.2 4.3 4.3 0 01-1.93.07 4.28 4.28 0 004 2.97A8.6 8.6 0 012 19.54a12.1 12.1 0 006.29 1.84c7.55 0 11.68-6.26 11.68-11.68 0-.18-.01-.35-.02-.53A8.36 8.36 0 0022.46 6z"/>
                        </svg>
                        Twitter
                    </a>
                    <button 
                        class="flex items-center gap-2 text-gray-600 hover:underline"
                        onclick="copyToClipboard('{{ route('articles.show', $article->id) }}')"
                    >
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M8 2a2 2 0 00-2 2v12a2 2 0 002 2h8a2 2 0 002-2V4a2 2 0 00-2-2H8zm0 2h8v12H8V4zm-4 4a2 2 0 00-2 2v8a2 2 0 002 2h8v-2H4v-8h2V8H4zm16 0h-2v2h2v8h-8v2h8a2 2 0 002-2v-8a2 2 0 00-2-2z"/>
                        </svg>
                        Copy Link
                    </button>
                </div>
                <button 
                    class="mt-4 w-full bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-lg py-2"
                    onclick="closeShareModal('compact', {{ $article->id }})"
                >
                    Close
                </button>
            </div>
        </div>
    </div>
</div>
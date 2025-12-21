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
                <div class="flex items-center gap-2 text-sm text-gray-600">
                    @if(auth()->check() && auth()->id() === $article->author_id)
                        <a href="{{ route('articles.edit', $article->id) }}" class="hover:text-orange-600">
                            Edit
                        </a>
                    @endif
                    
                    @can('delete', $article)
                        <form action="{{ route('articles.destroy', $article->id) }}" method="POST" onsubmit="return confirm('Delete this article?')" class="inline m-0">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="hover:text-orange-600">
                                Delete
                            </button>
                        </form>
                        
                    @endcan   
                </div>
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
                        onclick="handleArticleReaction(event, {{ $article->id }}, 'upvote')"
                    >
                        <svg class="w-4 h-4 lg:w-5 lg:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7" />
                        </svg>
                    </button>

                    <span id="article-score-{{ $article->id }}"class="{{ $netVotes > 0 ? 'text-orange-600' : ($netVotes < 0 ? 'text-blue-600' : 'text-gray-600') }} font-medium">
                        {{ $netVotes }}
                    </span>

                    <button class="p-1 rounded
                        {{ $article->reactions->where('user_id', $currentUser?->id)->where('type','downvote')->isNotEmpty() ? 'text-red-600' : 'text-gray-500' }}
                        {{ $currentUser ? '' : 'opacity-50 cursor-not-allowed' }}"
                        {{ $currentUser ? '' : 'disabled' }}
                        onclick="handleArticleReaction(event, {{ $article->id }}, 'downvote')"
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
        <x-article-share-modal :article="$article" viewType="compact" />
    </div>
</div>
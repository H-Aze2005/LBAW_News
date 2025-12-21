@props(['article', 'currentUser' => Auth::user(), 'compact' => false])

@php
    $netVotes = $article->reactions->where('type', 'upvote')->count() - $article->reactions->where('type', 'downvote')->count();
    $isFavorited = $currentUser 
        ? $article->reactions->where('user_id', $currentUser->id)->where('type', 'favorite')->isNotEmpty() 
        : false;

    $hasUpvoted = $currentUser
        ? $article->reactions->where('user_id', $currentUser->id)->where('type', 'upvote')->isNotEmpty()
        : false;

    $hasDownvoted = $currentUser
        ? $article->reactions->where('user_id', $currentUser->id)->where('type', 'downvote')->isNotEmpty()
        : false;

    $followedTagIds = auth()->check()
    ? auth()->user()->followedTags()->pluck('tag.id')->toArray()
    : [];

    // Calcular tempo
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
    <div class="{{ $compact ? 'flex gap-4' : '' }}">
        {{-- Content --}}
        <div class="flex-1">
            <div class="p-4">

                {{-- Meta Info --}}
                <div class="text-gray-500 text-sm">
                    <a
                        href="{{ route('users.show', $article->author->id) }}"
                        class="flex items-center gap-2"
                    >
                        <img 
                            src="{{ $article->author->profileImage ? asset($article->author->profileImage->file_path) : asset('default-avatar.png') }}" 
                            alt="{{ $article->author->name }}"
                            class="w-6 h-6 rounded-full object-cover"
                        />
                        <span class="hover:text-orange-600 transition-colors">
                            {{ $article->author->name }}
                        </span>
                        <span>•</span>
                        <span>{{ $timeAgo }}</span>
                        @if ($article->read_time)
                            <span>•</span>
                            <span>{{ $article->read_time }} min read</span>  
                        @endif
                    </a>
                </div>

                {{-- Title --}}
                <a 
                    href="{{ route('articles.show', $article->id) }}"
                    class="block w-full mt-2 hover:text-orange-600 transition-colors"
                >
                    <h3 class="text-lg font-semibold">{{ $article->title }}</h3>
                

                {{-- Content Preview --}}
                @if(!$compact)
                    <p class="text-gray-600 mb-3 line-clamp-2">
                        {{ Str::limit(strip_tags($article->content), 150) }}
                    </p>
                @endif
                </a>
            </div>

            {{-- Tags --}}
            <div class="flex gap-2 mb-2 ml-4 flex-wrap">
                @foreach($article->tags as $tag)
                    @php
                        $isFollowed = in_array($tag->id, $followedTagIds);
                    @endphp

                    <span
                        class="text-xs px-2 py-1 rounded
                            {{ $isFollowed
                                ? 'bg-orange-100 text-orange-700 border border-orange-300'
                                : 'bg-gray-100 text-gray-800'
                            }}"
                    >
                        {{ $tag->name }}
                    </span>
                @endforeach
            </div>

            @if($article->coverImage && !$compact)
                <a 
                    href="{{ route('articles.show', $article->id) }}"
                >
                    <div class="relative h-full overflow-hidden p-4">
                        <img 
                            src="{{ $article->coverImage ? asset($article->coverImage->file_path) : asset('fallback.jpg') }}" 
                            alt="{{ $article->title }}"
                            class="w-full h-full object-cover rounded-lg"
                        />
                    </div>
                </a>
            @endif
        </div>
        <div class="flex items-center justify-between text-gray-500 text-sm">
            {{-- Vote Section --}}
            <div class="flex {{ $compact ? 'flex-col items-center p-4' : 'items-center gap-2 px-4 pb-4' }}">
                {{-- Upvote --}}
                <button
                    class="text-gray-500 hover:text-orange-600 p-2 rounded {{ $hasUpvoted ? 'text-green-600' : '' }} {{ $currentUser ? '' : 'opacity-50 cursor-not-allowed' }}"
                    {{ $currentUser ? '' : 'disabled' }}
                    onclick="handleArticleReaction(event, {{ $article->id }}, 'upvote')"
                >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7" />
                    </svg>
                </button>

                {{-- Score --}}
                <span id="article-score-{{ $article->id }}" class="{{ $netVotes > 0 ? 'text-orange-600' : ($netVotes < 0 ? 'text-blue-600' : 'text-gray-600') }} font-medium">
                    Score: {{ $netVotes }}
                </span>

                {{-- Downvote --}}
                <button
                    class="text-gray-500 hover:text-blue-600 p-2 rounded {{ $hasDownvoted ? 'text-red-600' : '' }} {{ $currentUser ? '' : 'opacity-50 cursor-not-allowed' }}"
                    {{ $currentUser ? '' : 'disabled' }}
                    onclick="handleArticleReaction(event, {{ $article->id }}, 'downvote')"
                >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
            </div>
            <div class="flex items-center gap-3 pr-4 pb-4">
                {{-- Comments --}}
                <a
                    href="{{ route('articles.show', $article->id) }}"
                    class="flex items-center gap-1 hover:text-orange-600 transition-colors"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                    </svg>
                    <span>{{ $article->comments->count() }}</span>
                </a>
            
                {{-- Favorite --}}
                <button
                    class="h-auto p-1 {{ $isFavorited ? 'text-orange-600' : 'text-gray-500' }} {{ $currentUser ? '' : 'opacity-50 cursor-not-allowed' }}"
                    {{ $currentUser ? '' : 'disabled' }}
                    onclick="toggleFavorite({{ $article->id }})"
                >
                    <svg class="w-4 h-4" fill="{{ $isFavorited ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z" />
                    </svg>
                </button>
            
                {{-- Share --}}
                <button 
                    class="h-auto p-1 text-gray-500 share-button"
                    data-article-id="{{ $article->id }}"
                    data-view-type="full"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z" />
                    </svg>
                </button>
            
                {{-- Edit --}}
                @can('update', $article)
                    <a href="{{ route('articles.edit', $article->id) }}" 
                       class="h-auto p-1 text-gray-500 hover:text-orange-600 transition-colors"
                       title="Edit">
                        <p>
                            Edit
                        </p>
                    </a>
                @endcan
            
                {{-- Delete --}}
                @can('delete', $article)
                    <form action="{{ route('articles.destroy', $article->id) }}" 
                          method="POST" 
                          onsubmit="return confirm('Delete this article?')" 
                          class="inline m-0">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                class="h-auto p-1 text-gray-500 hover:text-red-600 transition-colors"
                                title="Delete">
                            <p>Delete</p>
                        </button>
                    </form>
                @endcan
            </div>            
        </div>

        {{-- Share Modal --}}
        <x-article-share-modal :article="$article" viewType="full" />
    </div>
</div>
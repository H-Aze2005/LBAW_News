@props(['article', 'currentUser' => null, 'compact' => false])

@php
    $netVotes = $article->reactions->where('type', 'upvote')->count()- $article->reactions->where('type', 'downvote')->count();
    $isFavorited = $currentUser ? $currentUser->favorites->contains($article->id) : false;
    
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
    <div class="{{ $compact ? 'flex gap-4' : '' }}">
        {{-- Vote Section --}}
        <div class="{{ $compact ? 'flex gap-4' : '' }}">
            {{-- Votos / Score --}}
            <div class="flex {{ $compact ? 'flex-col items-center p-4' : 'items-center gap-2 px-4 pt-4' }}">
                {{-- Upvote --}}
                <button class="text-gray-300 p-2 rounded cursor-not-allowed" disabled>
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7" />
                    </svg>
                </button>
            
                {{-- Score --}}
                <span class="{{ $netVotes > 0 ? 'text-orange-600' : ($netVotes < 0 ? 'text-blue-600' : 'text-gray-600') }} font-medium">
                    Score: {{ $netVotes }}
                </span>
            
                {{-- Downvote --}}
                <button class="text-gray-300 p-2 rounded cursor-not-allowed" disabled>
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
            </div>

        {{-- Content --}}
        <div class="flex-1">
            @if($article->coverImage && !$compact)
                <div class="relative h-48 overflow-hidden">
                    <img 
                        src="{{ asset('storage/' . $article->coverImage->filepath) }}" 
                        alt="{{ $article->title }}"
                        class="w-full h-full object-cover"
                        onerror="this.src='{{ asset('fallback.jpg') }}'"
                    />
                </div>
            @endif

            <div class="p-4">
                {{-- Tags --}}
                <div class="flex gap-2 mb-2 flex-wrap">
                    @foreach($article->tags as $tag)
                        <span class="bg-gray-100 text-gray-800 text-xs px-2 py-1 rounded">
                            {{ $tag->name }}
                        </span>
                    @endforeach
                </div>

                {{-- Title --}}
                <a 
                    href="{{ route('articles.show', $article->id) }}"
                    class="block w-full mb-2 hover:text-orange-600 transition-colors"
                >
                    <h3 class="text-lg font-semibold">{{ $article->title }}</h3>
                </a>

                {{-- Content Preview --}}
                @if(!$compact)
                    <p class="text-gray-600 mb-3 line-clamp-2">
                        {{ Str::limit(strip_tags($article->content), 150) }}
                    </p>
                @endif

                {{-- Meta Info --}}
                <div class="flex items-center justify-between text-gray-500 text-sm">
                    <div class="flex items-center gap-3">
                        <a
                            href="{{ route('users.show', $article->author->id) }}"
                            class="hover:text-orange-600 transition-colors"
                        >
                            {{ $article->author->name }}
                        </a>
                        <span>•</span>
                        <span>{{ $timeAgo }}</span>
                    </div>

                    <div class="flex items-center gap-3">
                        <a
                            href="{{ route('articles.show', $article->id) }}"
                            class="flex items-center gap-1 hover:text-orange-600 transition-colors"
                        >
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                            </svg>
                            <span>{{ $article->comments->count() }}</span>
                        </a>

                        <button
                            class="h-auto p-1 {{ $isFavorited ? 'text-orange-600' : 'text-gray-500' }} {{ $currentUser ? '' : 'opacity-50 cursor-not-allowed' }}"
                            {{ $currentUser ? '' : 'disabled' }}
                        >
                            <svg class="w-4 h-4" fill="{{ $isFavorited ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z" />
                            </svg>
                        </button>

                        <button class="h-auto p-1 text-gray-500">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
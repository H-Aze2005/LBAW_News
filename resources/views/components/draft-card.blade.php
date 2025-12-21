@props(['article', 'currentUser' => Auth::user(), 'compact' => false])

<div class="overflow-hidden hover:shadow-lg transition-shadow bg-white rounded-lg border">
    <div class="flex gap-3 p-3 lg:gap-4 lg:p-4">
        {{-- Image Column - Responsive sizing --}}
        <div class="w-20 h-20 lg:w-32 lg:h-32 flex-shrink-0">
            <div class="relative w-full h-full overflow-hidden rounded-lg {{ $article->coverImage ? '' : 'flex items-center justify-center bg-gray-100' }}">
                @if($article->coverImage)
                    <img 
                        src="{{ asset($article->coverImage->file_path) }}" 
                        alt="{{ $article->title }}"
                        class="w-full h-full object-cover"
                        onerror="this.src='{{ asset('fallback.jpg') }}'"
                    />
                @else
                    <svg class="text-gray-400 w-8 h-8 lg:w-12 lg:h-12" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                        <path d="M14.7 2H5.3C3.48 2 2 3.48 2 5.3v9.4C2 16.52 3.48 18 5.3 18h9.4c1.82 0 3.3-1.48 3.3-3.3V5.3C18 3.48 16.52 2 14.7 2zm1.5 12.7c0 .83-.67 1.5-1.5 1.5H5.3c-.83 0-1.5-.67-1.5-1.5V5.3c0-.83.67-1.5 1.5-1.5h9.4c.83 0 1.5.67 1.5 1.5v9.4z"></path><path d="M12 11.1H6v1.8h6v-1.8zM14 7.3H6v1.8h8V7.3z"></path>
                    </svg>
                @endif
            </div>
        </div>

        {{-- Content Column --}}
        <div class="flex-1 min-w-0">
            {{-- Title and Draft Badge --}}
            <div class="flex items-start justify-between gap-2 mb-2">
                <div class="flex-1 min-w-0">
                    <a 
                        href="{{ route('articles.show', $article->id) }}"
                        class="hover:text-orange-600 transition-colors"
                    >
                        <h3 class="text-base lg:text-lg font-semibold line-clamp-2">{{ $article->title }}</h3>
                    </a>
                    <span class="inline-block mt-1 px-2 py-0.5 text-xs font-medium bg-yellow-100 text-yellow-800 rounded">
                        Draft
                    </span>
                </div>
            </div>

            {{-- Tags --}}
            @if($article->tags->isNotEmpty())
                <div class="flex gap-1 lg:gap-2 mb-2 flex-wrap">
                    @foreach($article->tags->take(3) as $tag)
                        <span class="bg-gray-100 text-gray-800 text-xs px-2 py-0.5 rounded">
                            {{ $tag->name }}
                        </span>
                    @endforeach
                    @if($article->tags->count() > 3)
                        <span class="text-gray-400 text-xs">+{{ $article->tags->count() - 3 }}</span>
                    @endif
                </div>
            @endif

            {{-- Meta Info - Responsive Layout --}}
            <div class="flex flex-wrap lg:flex-nowrap items-center gap-x-3 gap-y-1 text-gray-500 text-xs lg:text-sm">
                @if ($article->read_time)
                    
                    <span>{{ $article->read_time }} min read</span>
                
                    <span class="text-gray-400">•</span>
                @endif
                

                {{-- Edit and Delete Actions --}}
                <div class="flex items-center gap-2">
                    <a href="{{ route('articles.edit', $article->id) }}" class="hover:text-orange-600 transition-colors">
                        Edit
                    </a>
                    
                    <span class="text-gray-400">•</span>
                    
                    <form action="{{ route('articles.destroy', $article->id) }}" method="POST" onsubmit="return confirm('Delete this draft?')" class="inline m-0">
                        @csrf
                        @method('DELETE')
                        <button type="button" onclick="this.form.submit()" class="hover:text-red-600 transition-colors">
                            Delete
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
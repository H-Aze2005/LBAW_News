@props(['article', 'currentUser' => Auth::user(), 'compact' => false])

<div class="bg-white border rounded-lg shadow-sm hover:shadow-lg transition-shadow overflow-hidden p-4">
    <div class="flex flex-col sm:flex-row gap-4">

        {{-- Image --}}
        @if($article->coverImage)
            <div class="sm:w-1/4 w-full h-48 sm:h-auto flex-shrink-0 overflow-hidden rounded-t-lg sm:rounded-l-lg sm:rounded-tr-none">
                <img 
                    src="{{ asset('storage/' . $article->coverImage->filepath) }}" 
                    alt="{{ $article->title }}"
                    class="w-full h-full object-cover"
                    onerror="this.src='{{ asset('fallback.jpg') }}'"
                />
            </div>
        @endif

        {{-- Content --}}
        <div class="flex items-center justify-between w-full mb-2"">

            {{-- Title --}}
            <a href="{{ route('articles.show', $article->id) }}" class="hover:text-orange-600 transition-colors">
                <h3 class="text-lg font-semibold mb-2 line-clamp-2">{{ $article->title }}</h3>
            </a>

            <h3 class="text-gray-600"> {{$article->read_time}} min read</h3>
        </div>
            {{-- Tags --}}
        </div> 
          <div class="flex flex-wrap gap-2 mb-2">
                @foreach($article->tags as $tag)
                    <span class="bg-gray-100 text-gray-800 text-xs px-2 py-1 rounded">{{ $tag->name }}</span>
                @endforeach
            </div>

            {{-- Meta Info --}}
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 text-gray-500 text-sm mt-auto">

                {{-- Edit or Delete --}}
                <div class="flex items-center gap-2">

                    <button>
                        <a href="{{ route('articles.edit', $article->id)}}"class="hover:text-orange-600"> Edit Draft</a>
                    </button>
                    <span>•</span>
                    
                    <form action="{{ route('articles.destroy', $article->id) }}" method="POST" onsubmit="return confirm('Delete this draft?')" class="inline">
                        @csrf
                        @method('DELETE')
                        <button class="hover:text-orange-600 mt-3.5" >
                            Delete Draft
                        </button>
                    </form>
                </div>  
            </div>
        </div>
    </div>
</div>
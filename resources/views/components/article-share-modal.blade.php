@props(['article', 'viewType' => 'full'])

<div 
    id="share-modal-{{ $viewType }}-{{ $article->id }}" 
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
                    <path d="M22.46 6c-.77.35-1.6.58-2.46.69a4.28 4.28 0 001.88-2.37 8.56 8.56 0 01-2.71 1.03 4.28 4.28 0 00-7.29 3.9A12.14 12.14 0 013 4.89a4.28 4.28 0 001.32 5.71 4.26 4.26 0 01-1.94-.54v.05a4.28 4.28 0 003.44 4.2 4.3 4.3 0 01-1.93.07 4.28 4.28 0 004 2.97A8.6 8.6 0 012 19.54a12.1 12.1 0 006.29 1.84c7.55 0 11.67-6.25 11.67-11.67 0-.18 0-.35-.01-.53A8.35 8.35 0 0024 4.56a8.18 8.18 0 01-2.36.65 4.12 4.12 0 001.8-2.27 8.24 8.24 0 01-2.6 1z"/>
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
            onclick="closeShareModal('{{ $viewType }}', {{ $article->id }})"
        >
            Close
        </button>
    </div>
</div>
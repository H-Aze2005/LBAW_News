@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto py-8 px-4">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-2">Edit Article</h1>
        <p class="text-gray-600">Update your article content and settings</p>
    </div>

    {{-- Loading Popup --}}
    <div id="loading-popup" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center">
        <div class="bg-white rounded-lg p-8 max-w-md mx-4 text-center">
            <div class="mb-4">
                <svg class="animate-spin h-16 w-16 mx-auto text-orange-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
            </div>
            <h3 class="text-xl font-bold text-gray-800 mb-2">Generating Trust Analysis...</h3>
            <p class="text-gray-600">We're analyzing your article for credibility and trustworthiness. This may take a few moments.</p>
        </div>
    </div>

    <form id="editArticle-form" action="{{ route('articles.update', $article->id) }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-lg shadow-md border overflow-hidden" data-original-status="{{ $article->status }}" data-original-content="{{ base64_encode($article->content) }}" data-requires-trust="{{ $article->tags()->where('requires_trust_score', true)->exists() ? '1' : '0' }}" data-all-tags='@json($tags)'
        data-selected-tag-ids='@json($article->tags->pluck('id'))'>   
        @csrf
        @method('PUT')

        <div class="p-6 space-y-6">
            {{-- Title --}}
            <div>
                <label for="title" class="block text-sm font-semibold text-gray-700 mb-2">
                    Title <span class="text-red-500">*</span>
                </label>
                <input 
                    type="text" 
                    id="title" 
                    name="title" 
                    value="{{ old('title', $article->title) }}"
                    required
                    placeholder="Enter a compelling title for your article"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent transition"
                >
                @error('title')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Subtitle --}}
            <div>
                <label for="subtitle" class="block text-sm font-semibold text-gray-700 mb-2">
                    Subtitle
                </label>
                <input 
                    type="text" 
                    id="subtitle" 
                    name="subtitle"
                    value="{{ old('subtitle', $article->subtitle) }}"
                    placeholder="Add a subtitle to provide more context (optional)"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent transition"
                >
                @error('subtitle')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Summary --}}
            <div>
                <label for="summary" class="block text-sm font-semibold text-gray-700 mb-2">
                    Summary
                </label>
                <textarea 
                    id="summary" 
                    name="summary" 
                    rows="3"
                    placeholder="Write a brief summary of your article (optional)"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent transition resize-none"
                >{{ old('summary', $article->summary) }}</textarea>
                @error('summary')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Tags (Searchable) --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Tags
                </label>
                <div class="relative">
                    <input 
                        type="text" 
                        id="tag-search-input"
                        placeholder="Search and select tags..."
                        autocomplete="off"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent transition"
                    >
                    
                    {{-- Dropdown for tag results --}}
                    <div id="tag-search-results" class="hidden absolute z-10 w-full mt-1 bg-white border border-gray-300 rounded-lg shadow-lg max-h-60 overflow-y-auto">
                        {{-- Results will be populated via JavaScript --}}
                    </div>
                </div>

                {{-- Selected tags display --}}
                <div id="selected-tags" class="mt-3 flex flex-wrap gap-2">
                    {{-- Selected tags will appear here --}}
                </div>

                {{-- Hidden inputs for selected tags --}}
                <div id="tag-hidden-inputs">
                    {{-- Hidden inputs will be added here --}}
                </div>
            </div>

            {{-- Content --}}
            <div>
                <label for="content" class="block text-sm font-semibold text-gray-700 mb-2">
                    Content <span class="text-red-500">*</span>
                </label>
                <textarea 
                    id="content" 
                    name="content" 
                    rows="12"
                    required
                    placeholder="Write your article content here..."
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent transition resize-none"
                >{{ old('content', $article->content) }}</textarea>
                @error('content')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Cover Image --}}
            <div>
                <label for="cover_image" class="block text-sm font-semibold text-gray-700 mb-2">
                    Cover Image
                </label>
                
                @if($article->coverImage)
                    <div class="mb-3">
                        <p class="text-sm text-gray-600 mb-2">Current image:</p>
                        <img 
                            src="{{ asset($article->coverImage->file_path) }}" 
                            alt="Current cover"
                            class="w-48 h-32 object-cover rounded-lg border"
                        >
                    </div>
                @endif

                <div class="mt-1 flex items-center gap-4">
                    <label for="cover_image" class="flex items-center justify-center px-4 py-2 border border-gray-300 rounded-lg shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 cursor-pointer transition">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                        {{ $article->coverImage ? 'Change Image' : 'Choose Image' }}
                    </label>
                    <span id="file-name" class="text-sm text-gray-500">
                        {{ $article->coverImage ? 'Current image will be replaced' : 'No file chosen' }}
                    </span>
                </div>
                <input 
                    type="file" 
                    id="cover_image" 
                    name="cover_image"
                    accept="image/*"
                    class="hidden"
                >
                @error('cover_image')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Read Time --}}
            <div>
                <label for="read_time" class="block text-sm font-semibold text-gray-700 mb-2">
                    Estimated Read Time (minutes)
                </label>
                <input 
                    type="number" 
                    id="read_time" 
                    name="read_time" 
                    value="{{ old('read_time', $article->read_time) }}"
                    min="1"
                    placeholder="5"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent transition"
                >
                @error('read_time')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Status --}}
            <div>
                <label for="status" class="block text-sm font-semibold text-gray-700 mb-2">
                    Status <span class="text-red-500">*</span>
                </label>
                <select 
                    id="status" 
                    name="status" 
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent transition"
                >
                    <option value="draft" {{ old('status', $article->status) === 'draft' ? 'selected' : '' }}>Draft</option>
                    <option value="published" {{ old('status', $article->status) === 'published' ? 'selected' : '' }}>Published</option>
                </select>
                @error('status')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        {{-- Footer Actions --}}
        <div class="bg-gray-50 px-6 py-4 border-t flex justify-end gap-3">
            <a 
                href="{{ route('articles.show', $article->id) }}" 
                class="px-6 py-2.5 border border-gray-300 rounded-lg text-gray-700 font-medium hover:bg-gray-100 transition"
            >
                Cancel
            </a>
            <button 
                type="submit" 
                class="px-6 py-2.5 bg-orange-500 text-white rounded-lg font-medium hover:bg-orange-600 transition shadow-sm"
            >
                Update Article
            </button>
        </div>
    </form>
</div>
@endsection
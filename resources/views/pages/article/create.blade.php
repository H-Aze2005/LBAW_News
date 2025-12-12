@extends('layouts.app')

@section('content')
<section class="max-w-3xl mx-auto mt-10 px-4">
    
    <h1 class="text-3xl font-semibold mb-8 text-gray-800">Create New Article</h1>

    {{-- Loading Popup --}}
    <div id="loading-popup" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center">
        <div class="bg-white rounded-lg p-8 max-w-md mx-4 text-center">
            <div class="mb-4">
                <svg class="animate-spin h-16 w-16 mx-auto text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
            </div>
            <h3 class="text-xl font-bold text-gray-800 mb-2">Generating Trust Analysis...</h3>
            <p class="text-gray-600">We're analyzing your article for credibility and trustworthiness. This may take a few moments.</p>
        </div>
    </div>

    <form id="article-form" action="{{ route('articles.store')}}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf

        {{-- Title --}}
        <div>
            <label for="title" class="block text-sm font-medium text-gray-700 mb-1">Title</label>
            <input 
                type="text" 
                id="title" 
                name="title" 
                value="{{ old('title') }}"
                required
                class="w-full px-4 py-2 border rounded-xl focus:ring-2 focus:ring-black focus:outline-none"
            >
            @error('title')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Subtitle --}}
        <div>
            <label for="subtitle" class="block text-sm font-medium text-gray-700 mb-1">Subtitle</label>
            <input 
                type="text" 
                id="subtitle" 
                name="subtitle"
                value="{{ old('subtitle') }}"
                class="w-full px-4 py-2 border rounded-xl focus:ring-2 focus:ring-black focus:outline-none"
            >
            @error('subtitle')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Read Time --}}
        <div>
            <label for="read_time" class="block text-sm font-medium text-gray-700 mb-1">Read Time (minutes)</label>
            <input 
                type="number" 
                id="read_time" 
                name="read_time"
                min="1"
                value="{{ old('read_time') }}"
                class="w-full px-4 py-2 border rounded-xl focus:ring-2 focus:ring-black focus:outline-none"
            >
            @error('read_time')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Summary --}}
        <div>
            <label for="summary" class="block text-sm font-medium text-gray-700 mb-1">Summary</label>
            <textarea 
                id="summary" 
                name="summary" 
                rows="3"
                class="w-full px-4 py-2 border rounded-xl focus:ring-2 focus:ring-black focus:outline-none"
            >{{ old('summary') }}</textarea>
            @error('summary')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Tags --}}
        <div class="grid grid-cols-2 gap-2">
            <label class="block text-sm font-medium text-gray-700 mb-1 col-span-2">Tags</label>
            @foreach($tags as $tag)
                <label class="flex items-center space-x-2">
                    <input 
                        type="checkbox" 
                        name="tags[]" 
                        value="{{ $tag->id }}"
                        {{ in_array($tag->id, old('tags', [])) ? 'checked' : '' }}
                    >
                    <span>{{ $tag->name }}</span>
                </label>
            @endforeach
        </div>

        {{-- Content --}}
        <div>
            <label for="content" class="block text-sm font-medium text-gray-700 mb-1">Content</label>
            <textarea 
                id="content" 
                name="content" 
                rows="6"
                required
                class="w-full px-4 py-2 border rounded-xl focus:ring-2 focus:ring-black focus:outline-none"
            >{{ old('content') }}</textarea>
            @error('content')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Cover Image --}}
        <div>
            <label for="cover_image" class="block text-sm font-medium text-gray-700 mb-1">Cover Image</label>
            <input 
                type="file" 
                id="cover_image" 
                name="cover_image"
                class="w-full text-sm text-gray-700 file:px-4 file:py-2 file:rounded-xl file:border-0 file:bg-black file:text-white hover:file:bg-gray-800"
            >
            @error('cover_image')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Status --}}
        <div>
            <label for="status" class="block font-medium mb-1">Status</label>
            <select id="status" name="status" class="w-full border border-gray-300 rounded-md p-2 focus:ring-2 focus:ring-blue-500">
                <option value="draft" {{ old('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                <option value="published" {{ old('status') === 'published' ? 'selected' : '' }}>Published</option>
            </select>
            @error('status')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" 
                class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition">
            Commit
        </button>
    </form>

</section>
@endsection

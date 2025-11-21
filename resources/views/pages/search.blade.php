@extends('layouts.app')

@section('title', 'Search')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-2xl font-bold mb-4">Search</h1>

    <!-- Search Form -->
    <form action="{{ route('search.index') }}" method="GET" class="space-y-4">
        <div>
            <label for="q" class="block text-sm font-medium text-gray-700">Search Query</label>
            <input type="text" name="q" id="q" value="{{ request('q') }}" placeholder="Search..." class="w-full border-gray-300 rounded-md shadow-sm">
        </div>

        <div>
            <label for="author" class="block text-sm font-medium text-gray-700">Author</label>
            <input type="text" name="author" id="author" value="{{ request('author') }}" placeholder="Author name" class="w-full border-gray-300 rounded-md shadow-sm">
        </div>

        <div>
            <label for="tags" class="block text-sm font-medium text-gray-700">Tags</label>
            <select name="tags[]" id="tags" multiple class="w-full border-gray-300 rounded-md shadow-sm">
                @foreach (\App\Models\Tag::all() as $tag)
                    <option value="{{ $tag->name }}" {{ collect(request('tags'))->contains($tag->name) ? 'selected' : '' }}>
                        {{ $tag->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="date_range" class="block text-sm font-medium text-gray-700">Date Range</label>
            <input type="date" name="date_range[]" value="{{ request('date_range.0') }}" class="border-gray-300 rounded-md shadow-sm">
            <input type="date" name="date_range[]" value="{{ request('date_range.1') }}" class="border-gray-300 rounded-md shadow-sm">
        </div>

        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md">Search</button>
    </form>

    <!-- Search Results -->
    @if (isset($results))
        <div class="mt-8">
            <h2 class="text-xl font-semibold mb-4">Search Results</h2>

            @if ($results->isEmpty())
                <p>No results found for "{{ $query }}".</p>
            @else
                <ul class="space-y-4">
                    @foreach ($results as $article)
                        <li>
                            <a href="{{ route('articles.show', $article->id) }}" class="text-lg font-semibold text-blue-600 hover:underline">
                                {{ $article->title }}
                            </a>
                            <p class="text-sm text-gray-500">
                                By {{ $article->author->name ?? 'Unknown' }} 
                                @if ($article->publish_date)
                                    on {{ $article->publish_date->format('M d, Y') }}
                                @endif
                            </p>
                            <p class="text-gray-700">{{ Str::limit($article->summary, 150) }}</p>
                        </li>
                    @endforeach
                </ul>

                <div class="mt-6">
                    {{ $results->links() }}
                </div>
            @endif
        </div>
    @endif
</div>
@endsection
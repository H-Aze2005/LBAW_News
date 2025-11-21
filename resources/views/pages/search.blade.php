@extends('layouts.app')

@section('title', 'Search')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Search Results -->
    @if (isset($results))
        <div class="mt-8">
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
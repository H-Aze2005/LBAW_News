@extends('layouts.app')

@section('content')
<div class="home-page">
    <section class="hero">
        <div class="hero-content">
            <h1>Welcome to NewsHive</h1>
            <p>Your trusted collaborative news platform</p>
        </div>
    </section>

    <section class="featured-articles">
        {{-- Header --}}
        <div class="mb-6">
            <h2 class="mb-4">
                {{ ($type ?? 'recent') === 'top' ? 'Top News' : 'Recent News' }}
            </h2>

            {{-- Tag Filter --}}
            <div class="flex gap-2 overflow-x-auto pb-2">
                <a href="{{ route('home', ['type' => $type ?? 'recent']) }}" 
                   class="btn {{ !request('tag') ? 'btn-primary' : 'btn-outline' }}">
                    All
                </a>
                @foreach($allTags ?? [] as $tag)
                    <a href="{{ route('home', ['type' => $type ?? 'recent', 'tag' => $tag]) }}" 
                       class="btn {{ request('tag') === $tag ? 'btn-primary' : 'btn-outline' }}">
                        {{ $tag }}
                    </a>
                @endforeach
            </div>
        </div>

        {{-- News List --}}
        <div class="space-y-4">
            @forelse($filteredArticles ?? [] as $article)
                <x-news-card :article="$article" />
            @empty
                <div class="text-center py-12 text-gray-500">
                    <p>No news articles found for this tag.</p>
                </div>
            @endforelse
        </div>
    </section>
</div>
@endsection
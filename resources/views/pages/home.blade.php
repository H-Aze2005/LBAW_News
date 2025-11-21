@extends('layouts.app')

@section('content')
<div class="home-page">
    <section class="mx-4 sm:mx-6 lg:mx-8">
        {{-- Header --}}
        <div class="mb-6 mt-6">
            {{-- Tag Filter --}}
            <div class="flex gap-2 overflow-x-auto pb-2">
                <a href="{{ route('home', ['type' => $type ?? 'recent']) }}" 
                   class="px-4 py-2 rounded-xl text-sm font-medium {{ !request('tag') ? 'bg-black text-white' : 'bg-gray-200 text-black' }}">
                    All
                </a>
                @foreach($allTags ?? [] as $tag)
                    <a href="{{ route('home', ['type' => $type ?? 'recent', 'tag' => $tag]) }}" 
                       class="px-4 py-2 rounded-xl text-sm font-medium {{ request('tag') === $tag ? 'bg-black text-white' : 'bg-gray-200 text-black' }}">
                        {{ $tag }}
                    </a>
                @endforeach
            </div>
        </div>

        {{-- News List --}}
        <div class="space-y-4 ">
            @forelse($filteredArticles ?? [] as $article)
                <x-news-card :article="$article" :currentUser="Auth::user()" />
            @empty
                <div class="text-center py-12 text-gray-500">
                    <p>No news articles found for this tag.</p>
                </div>
            @endforelse
        </div>
    </section>
</div>
@endsection
{{-- filepath: /home/mariafjesus/Documents/LEIC/LBAW/lbaw25121/resources/views/pages/home.blade.php --}}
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
        <h2>Latest Articles</h2>
        
        <div class="articles-grid">
            @foreach($latestArticles ?? [] as $article)
                <article class="article-card">
                    @if($article->cover_img_id)
                        <img src="{{ $article->coverImage->file_path }}" alt="{{ $article->coverImage->alt_text }}">
                    @endif

                    <div class="article-content">
                        <h3>
                            <a href="{{ route('articles.show', $article->id) }}" class="button"> {{ $article->title }} </a>
                        </h3>

                        <p class="article-summary">{{ Str::limit($article->summary ?? $article->content, 150) }}</p>
    
                        <div class="article-meta">
                            <span class="author">
                                By {{ $article->author->name }}
                            </span>
                            <span class="date">{{ $article->publish_date->diffForHumans() }}</span>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </section>
</div>
@endsection
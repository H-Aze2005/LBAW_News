@extends('layouts.app')



@section('content')
<article class="article-page">
    <header class="article-header">
        <h1>{{ $article->title }}</h1>
        <div class="article-meta">
            <span class="author">By <a href="{{route('users.show', $article->author->id)}}">{{$article->author->name }}</a></span>
            <span class="date">{{ $article->publish_date->format('F j, Y') }}</span>
        </div>
        @if($article->cover_img_id)
            <img src="{{ $article->coverImage->file_path }}" alt="{{ $article->coverImage->alt_text }}" class="cover-image">
        @endif
    </header>

    <section class="article-content">
        {{ nl2br(e($article->content))}}
    </section>
</article>

@endsection
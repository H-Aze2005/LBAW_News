@extends('layouts.app')

@section('content')
<section class="user-profile">
    <header class="user-header">
        <h1>{{ $user->name }}</h1>
        <p>{{ $user->bio }}</p>
    </header>
    
    <section class="user-details">
        <ul>
            <li><strong>Username:</strong> {{ $user->username }}</li>
            <li><strong>Email:</strong> {{ $user->email }}</li>
            <li><strong>Joined:</strong> {{ $user->created_at->format('F j, Y') }}</li>
            <li><strong>Following:</strong> {{ $user->following->count() }}</li>
            <li><strong>Followers:</strong> {{ $user->followers->count() }}</li>
            <li><strong>Articles Published:</strong> {{ $user->articles->count() }}</li>
            <li><strong>Reputation:</strong> {{ $user->reputation}}</li>
            
            @if(auth()->check() && auth()->id() !== $user->id)
                @if ($isFollowing)
                    <li><a href="" class="button">Unfollow</a></li>
                @else
                    <li><a href="" class="button">Follow</a></li>
                @endif
            @endif

            @if (auth()->check() && auth()->id() === $user->id)
                <li><a href=""class="button">Create Article</a></li>
            @endif
            
        </ul>
    </section>

    @if($user->articles->isNotEmpty())
        <section class="user-articles">
            <ul>
            <h2>Published Articles</h2>
                @foreach ($user->articles as $article)
                    <li>
                        <a href="{{ route('articles.show', $article->id) }}" class="button">
                            {{ $article->title }}
                        </a>
                        <span class="article-date">
                            ({{ $article->publish_date->format('F j, Y') }})
                        </span>
                    </li>
                @endforeach
            </ul>
        </section>
    @else
        <p>This user has not published any articles yet.</p>
    @endif
</section>
@endsection
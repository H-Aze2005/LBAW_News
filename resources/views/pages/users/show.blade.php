@extends('layouts.app')
<script src="{{ asset('js/follow.js') }}"></script>

@section('content')
<section class="user-profile max-w-4xl mx-auto p-6 bg-white shadow-md rounded-lg">
    <header class="user-header text-center mb-6">
        <h1 class="text-3xl font-bold text-gray-800">{{ $user->name }}</h1>
        <p class="text-gray-600 mt-2">{{ $user->bio }}</p>
    </header>
    
    <section class="user-details bg-gray-50 p-4 rounded-lg shadow-sm">
        <ul class="space-y-4">
            <li><strong>Username:</strong> <span class="text-gray-700">{{ $user->username }}</span></li>
            <li><strong>Email:</strong> <span class="text-gray-700">{{ $user->email }}</span></li>
            <li><strong>Joined:</strong> <span class="text-gray-700">{{ $user->created_at->format('F j, Y') }}</span></li>
            <li><strong>Following:</strong> <span class="text-gray-700">{{ $user->following->count() }}</span></li>
            <li><strong>Followers:</strong> <span class="text-gray-700">{{ $user->followers->count() }}</span></li>
            <li><strong>Articles Published:</strong> <span class="text-gray-700">{{ $user->articles->count() }}</span></li>
            <li><strong>Reputation:</strong> <span class="text-gray-700">{{ $user->reputation }}</span></li>
            
            @if(auth()->check() && auth()->id() !== $user->id)
                @if ($isFollowing)
                    <li>
                    <button id="followBtn" data-user-id="{{ $user->id }}" data-following="1"class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600">
                        Unfollow
                    </button>
                    </li>
                @else
                <li>
                    <button id="followBtn" data-user-id="{{ $user->id }}" data-following="0"class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">
                        Follow
                    </button>
                    </li>
                @endif
            @endif

            @if (auth()->check() && auth()->id() === $user->id)
                <li>
                    <a href="" class="button bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">Create Article</a>
                </li>
            @endif
        </ul>
    </section>

    @if($user->articles->isNotEmpty())
        <h2 class="text-2xl font-semibold text-gray-800 mb-4">Published Articles</h2>
        <ul class="space-y-4">
        
        <section class="user-articles mt-8 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach ($user->articles as $article)
                    <x-news-card :article="$article"/>
                @endforeach
            </ul>
        </section>
    @else
        <p class="text-gray-500 mt-6">This user has not published any articles yet.</p>
    @endif
</section>
@endsection
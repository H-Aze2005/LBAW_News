@extends('layouts.app')
<script src="{{ asset('js/follow.js') }}"></script>

@php
$drafts = $user->articles->where('status', 'draft');
$published = $user->articles->where('status', 'published');
@endphp

@section('content')
<section class="w-full space-y-8 space-x-8">

    {{-- Header --}}
    <div class="w-full h-48 bg-gray-200">
        <img 
            src="{{ asset('storage/' . $user->banner_image_id) }}" 
            alt="Banner Image" 
            class="w-full h-48 object-cover"
            onerror="this.src='{{ asset('fallback.jpg') }}'"
        >
    </div>

    <img 
        src="{{ asset('storage/' . $user->profile_image_id) }}" 
        alt="Profile Picture"
        class="w-32 h-32 rounded-full object-cover shadow-lg border-4 border-white absolute top-32 left-6"
        onerror="this.src='{{ asset('fallback.jpg') }}'"
    >

    <h1 class="text-3xl font-bold text-gray-800">{{ $user->name }}</h1>
    <p class="text-gray-600 mt-2">{{ $user->bio }}</p>
    
    {{-- User Details --}}
    <section class="bg-gray-50 p-4 rounded-lg shadow-sm">
        <ul class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4 text-gray-700">
            <li><strong>Username:</strong> {{ $user->username }}</li>
            <li><strong>Joined:</strong> {{ $user->created_at->format('F j, Y') }}</li>
            <li><strong>Following:</strong> {{ $user->following->count() }}</li>
            <li><strong>Followers:</strong> {{ $user->followers->count() }}</li>
            <li><strong>Articles Published:</strong> {{ $published->count() }}</li>
            <li><strong>Reputation:</strong> {{ $user->reputation }}</li>
        </ul>
        <br>
            @if(auth()->check() && auth()->id() !== $user->id)
                <div class="col-span-1 sm:col-span-2 md:col-span-1 w-full max-w-40 mx-auto mt-4">
                    @if($isFollowing)
                        <button id="followBtn" data-user-id="{{ $user->id }}" data-following="1"
                            class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600 w-full">
                            Unfollow
                        </button>
                    @else
                        <button id="followBtn" data-user-id="{{ $user->id }}" data-following="0"
                            class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600 w-full">
                            Follow
                        </button>
                    @endif
                </div>
            @endif
            @if(auth()->check() && auth()->id() === $user->id)
                
            <div class="flex justify-center items-center gap-10 mt-4">
                <a href="{{ route('articles.create') }}"
                   class="bg-orange-600 text-white px-4 py-2 rounded hover:bg-black text-center">
                    Create Article
                </a>
            
                <a href="{{ route('users.edit', auth()->id()) }}"
                   class="bg-orange-600 text-white px-4 py-2 rounded hover:bg-black text-center">
                    Edit Profile
                </a>
            </div>
            @endif
        </div>
    </section>

    {{-- Published Articles --}}
    @if($published->isNotEmpty())
        <section>
            <h2 class="text-2xl font-semibold text-gray-800 mb-4">Published Articles</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($published as $article)
                    <x-news-card-compact :article="$article"/>
                @endforeach
            </div>
        </section>
    @else
        <p class="text-gray-500 mt-4">This user has not published any articles yet.</p>
    @endif

    {{-- Draft Articles (only visible to owner) --}}
    @if(auth()->check() && auth()->id() === $user->id && $drafts->isNotEmpty())
        <section>
            <h2 class="text-2xl font-semibold text-gray-800 mb-4">Draft Articles</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($drafts as $article)
                    <x-draft-card :article="$article"/>
                @endforeach
            </div>
        </section>
    @endif

</section>
@endsection
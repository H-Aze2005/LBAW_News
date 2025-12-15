@extends('layouts.app')
<script src="{{ asset('js/user/follow.js') }}"></script>
@php
$drafts = $user->articles->where('status', 'draft');
$published = $user->articles->where('status', 'published');
@endphp

@section('content')
<div class="user-page">
    <section>
        {{-- Header --}}
        <div class="w-full h-48 bg-gray-200">
            <img src="{{ $user->profileBanner ? asset($user->profileBanner->file_path) : asset('fallback.jpg') }}"
                alt="Banner Image"    
                class="w-full h-48 object-cover"
            >
        </div>

        <div class="relative bottom-16 px-6 sm:px-8 lg:px-10">
            <img src="{{ $user->profileImage ? asset($user->profileImage->file_path) : asset('fallback.jpg') }}" 
                alt="Profile Picture"
                class="w-32 h-32 rounded-full object-cover shadow-lg border-4 border-white"
            >
        </div>

        <div class="relative mx-4 sm:mx-6 lg:mx-8 bottom-12">
            <div class="space-y-0 pt-2">
                <h1 class="text-3xl font-bold text-gray-800">{{ $user->name }}</h1>
                <p>{{"@".$user->username }}</p>
                <p>Joined: {{ $user->created_at->format('F j, Y') }}</p>
                <p>
                    Location: 
                    @if($user->location)
                        @php
                            $countries = config('countries');
                            $flag = $countries[$user->location] ?? '';
                        @endphp
                        {{ $flag }} {{ $user->location }}
                    @else
                        Not specified
                    @endif
                </p>

            </div>
            <p class="text-gray-600 mt-2">{{ $user->bio }}</p>

            <div class="flex items-center gap-6 text-gray-800">

                <div class="flex items-center gap-1">
                    <span class="font-bold">{{ $user->following->count() }}</span>
                    <span class="text-gray-500">Following</span>
                </div>
            
                <div class="flex items-center gap-1">
                    <span id="followersCount" class="font-bold">{{ $user->followers->count() }}</span>
                    <span class="text-gray-500">Followers</span>
                </div>
            
                <div class="flex items-center gap-1">
                    <span class="font-bold">{{ $user->reputation }}</span>
                    <span class="text-gray-500">Reputation</span>
                </div>
            
            </div>
            {{-- Followed Tags --}}
            @if($user->followedTags->isNotEmpty())
                <section class="mt-6">
                    <h2 class="text-xl font-bold mb-2">Followed Tags</h2>
                
                    <div class="flex flex-wrap gap-2">
                        @foreach($user->followedTags as $tag)
                            <a
                                href="{{ route('tags.show', $tag->id) }}"
                                class="px-3 py-1 rounded-full bg-black text-white hover:bg-gray-800"
                            >
                                {{ $tag->name }}
                            </a>
                        @endforeach
                    </div>
                </section>
            @endif
            {{-- User Details --}}
            <section class="mt-6 mb-8">

                {{-- FOLLOW / UNFOLLOW --}}
                @if ($user->status !== 'deleted')

                    @if(auth()->check() && auth()->id() !== $user->id)
                        <div class="max-w-50">
                            @if($isFollowing)
                                <button id="followBtn1"
                                    data-user-id="{{ $user->id }}"
                                    data-following="1"
                                    class="followBtn bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600 ">
                                    Unfollow
                                </button>
                            @else
                                <button id="followBtn2"
                                    data-user-id="{{ $user->id }}"
                                    data-following="0"
                                    class="followBtn bg-orange-500 text-white px-4 py-2 rounded hover:bg-orange-600">
                                    Follow
                                </button>
                            @endif
                        </div>

                        <div class="mt-4">
                            <a href="{{ route('reports.create.user', $user->id) }}"
                                class="bg-orange-500 text-white px-4 py-2 rounded hover:bg-orange-600">
                                Report User
                            </a>
                    @endif
                @endif
            
                {{-- OWNER BUTTONS --}}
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

                        <form method="POST" action="{{ route('users.destroy', $user->id)}}" onsubmit="return confirm('Are you sure you want to delete your account? This action cannot be undone.');">
                            @csrf
                            <button type="submit">Delete Account</button>
                        </form>
            
                    </div>
                @endif 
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
                        <h2 class="text-2xl font-semibold text-gray-800 mb-4 mt-4">Draft Articles</h2>
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                            @foreach($drafts as $article)
                                <x-draft-card :article="$article"/>
                            @endforeach
                        </div>
                    </section>
                @endif

            </section>

        </div>
    </div>
@endsection         


<script>
    document.addEventListener('DOMContentLoaded', function () {
        const buttons = document.querySelectorAll('.followBtn');
    
        buttons.forEach(button => {
            button.addEventListener('click', async function (e) {
                e.preventDefault();
    
                const userId = this.dataset.userId;
                let following = this.dataset.following === "1";
    
                const url = `/users/${userId}/follow`;
    
                try {
                    const response = await fetch(url, {
                        method: following ? 'DELETE' : 'POST',
                        headers: {
                            "Content-Type": "application/json",
                            "X-CSRF-TOKEN": "{{ csrf_token() }}"
                        },
                        body: following ? null : JSON.stringify({ user_id: userId })
                    });
                
                    const data = await response.json();
                
                    if (data.success) {
                        following = !following;
                        this.dataset.following = following ? "1" : "0";
                    
                        if (following) {
                            this.textContent = "Unfollow";
                            this.classList.remove('bg-orange-500', 'hover:bg-orange-600');
                            this.classList.add('bg-red-500', 'hover:bg-red-600');
                        } else {
                            this.textContent = "Follow";
                            this.classList.remove('bg-red-500', 'hover:bg-red-600');
                            this.classList.add('bg-orange-500', 'hover:bg-orange-600');
                        }
                    
                        const followersElem = document.getElementById('followersCount');
                        if (followersElem) {
                            let currentCount = parseInt(followersElem.textContent);
                            followersElem.textContent = following ? currentCount + 1 : currentCount - 1;
                        }
                    
                    } else {
                        alert(data.message || 'Something went wrong!');
                    }
                } catch (err) {
                    console.error(err);
                    alert('Something went wrong!');
                }
            });
        });
    });
</script>
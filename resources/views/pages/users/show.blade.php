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
                <div class="flex items-center gap-2">
                    <h1 class="text-3xl font-bold text-gray-800">{{ $user->name }}</h1>
                    <div class="relative">
                        <button id="infoToggle" class="text-gray-500 hover:text-gray-700 transition">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                            </svg>
                        </button>
                        
                        <!-- Info Popup -->
                        <div id="infoPopup" class="hidden absolute z-10 bg-white border border-gray-300 rounded-lg shadow-lg p-4 left-8 bottom-0 w-64">
                            <p class="mb-2"><strong>Joined:</strong> {{ $user->created_at->format('F j, Y') }}</p>
                            <p>
                                <strong>Location:</strong> 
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
                    </div>
                </div>
                
                <p>{{"@".$user->username }}</p>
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
    // Info popup toggle
    const infoToggle = document.getElementById('infoToggle');
    const infoPopup = document.getElementById('infoPopup');
    
    if (infoToggle && infoPopup) {
        infoToggle.addEventListener('click', function(e) {
            e.stopPropagation();
            infoPopup.classList.toggle('hidden');
        });
        
        // Close popup when clicking outside
        document.addEventListener('click', function(e) {
            if (!infoPopup.contains(e.target) && e.target !== infoToggle) {
                infoPopup.classList.add('hidden');
            }
        });
    }
    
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
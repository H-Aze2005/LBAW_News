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
                    
                    {{-- Filter Controls and View Toggle --}}
                    <div class="mb-4 flex flex-col sm:flex-row gap-3 items-start sm:items-center justify-between">
                        <div class="flex-1 flex gap-3 w-full sm:w-auto">
                            <input 
                                type="text" 
                                id="publishedSearch"
                                placeholder="Search published articles..." 
                                class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:outline-none"
                            >
                            <select 
                                id="publishedSort"
                                class="px-4 py-2 pr-10 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:outline-none appearance-none bg-[url('data:image/svg+xml;charset=utf-8,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20fill%3D%22none%22%20viewBox%3D%220%200%2020%2020%22%3E%3Cpath%20stroke%3D%22%236b7280%22%20stroke-linecap%3D%22round%22%20stroke-linejoin%3D%22round%22%20stroke-width%3D%221.5%22%20d%3D%22m6%208%204%204%204-4%22%2F%3E%3C%2Fsvg%3E')] bg-[length:1.5em_1.5em] bg-[right_0.5rem_center] bg-no-repeat"
                            >
                                <option value="date-desc">Newest First</option>
                                <option value="date-asc">Oldest First</option>
                                <option value="title-asc">Title (A-Z)</option>
                                <option value="title-desc">Title (Z-A)</option>
                                <option value="views-desc">Most Views</option>
                            </select>
                        </div>
                        
                        {{-- View Toggle Buttons --}}
                        <div class="flex gap-2 border rounded-md p-1">
                            <button id="published-compact-view-btn" 
                                    class="p-2 rounded bg-gray-200 hover:bg-gray-300"
                                    title="Compact View">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                                </svg>
                            </button>
                            <button id="published-full-view-btn" 
                                    class="p-2 rounded hover:bg-gray-300"
                                    title="Full View">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div id="publishedArticles" class="flex flex-col gap-6">
                        @foreach($published as $article)
                            <div class="published-article-item" 
                                data-title="{{ strtolower($article->title) }}"
                                data-date="{{ $article->publish_date ? $article->publish_date->timestamp : 0 }}"
                                data-views="{{ $article->view_count }}">
                                {{-- Compact View (default) --}}
                                <div class="published-compact-view">
                                    <x-news-card-compact :article="$article"/>
                                </div>
                                {{-- Full View (hidden by default) --}}
                                <div class="published-full-view hidden">
                                    <x-news-card :article="$article"/>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    
                    <p id="noPublishedResults" class="hidden text-gray-500 mt-4 text-center">No articles found matching your search.</p>
                </section>
            @else
                <p class="text-gray-500 mt-4">This user has not published any articles yet.</p>
            @endif

            {{-- Draft Articles (only visible to owner) --}}
            @if(auth()->check() && auth()->id() === $user->id && $drafts->isNotEmpty())
                <section class="mt-8">
                    <h2 class="text-2xl font-semibold text-gray-800 mb-4">Draft Articles</h2>
                    
                    {{-- Filter Controls --}}
                    <div class="mb-4 flex flex-col sm:flex-row gap-3">
                        <div class="flex-1">
                            <input 
                                type="text" 
                                id="draftSearch"
                                placeholder="Search drafts..." 
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:outline-none"
                            >
                        </div>
                        <select 
                            id="draftSort"
                            class="px-4 py-2 pr-10 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:outline-none appearance-none bg-[url('data:image/svg+xml;charset=utf-8,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20fill%3D%22none%22%20viewBox%3D%220%200%2020%2020%22%3E%3Cpath%20stroke%3D%22%236b7280%22%20stroke-linecap%3D%22round%22%20stroke-linejoin%3D%22round%22%20stroke-width%3D%221.5%22%20d%3D%22m6%208%204%204%204-4%22%2F%3E%3C%2Fsvg%3E')] bg-[length:1.5em_1.5em] bg-[right_0.5rem_center] bg-no-repeat"
                        >
                            <option value="date-desc">Newest First</option>
                            <option value="date-asc">Oldest First</option>
                            <option value="title-asc">Title (A-Z)</option>
                            <option value="title-desc">Title (Z-A)</option>
                        </select>
                    </div>

                    <div id="draftArticles" class="flex flex-col gap-6">
                        @foreach($drafts as $article)
                            <div class="draft-article-item gap-2"
                                 data-title="{{ strtolower($article->title) }}"
                                 data-date="{{ $article->created_at->timestamp }}">
                                <x-draft-card :article="$article"/>
                            </div>
                        @endforeach
                    </div>
                    
                    <p id="noDraftResults" class="hidden text-gray-500 mt-4 text-center">No drafts found matching your search.</p>
                </section>
            @endif

        </div>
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
    
    // Published Articles View Toggle
    const publishedCompactBtn = document.getElementById('published-compact-view-btn');
    const publishedFullBtn = document.getElementById('published-full-view-btn');
    const publishedCompactViews = document.querySelectorAll('.published-compact-view');
    const publishedFullViews = document.querySelectorAll('.published-full-view');

    if (publishedCompactBtn && publishedFullBtn) {
        // Restore saved view preference on page load
        const savedView = localStorage.getItem('userProfileArticleView') || 'compact';
        if (savedView === 'full') {
            switchPublishedToFull();
        } else {
            switchPublishedToCompact();
        }

        function switchPublishedToCompact() {
            publishedCompactViews.forEach(view => view.classList.remove('hidden'));
            publishedFullViews.forEach(view => view.classList.add('hidden'));
            publishedCompactBtn.classList.add('bg-gray-200');
            publishedFullBtn.classList.remove('bg-gray-200');
            localStorage.setItem('userProfileArticleView', 'compact');
        }

        function switchPublishedToFull() {
            publishedCompactViews.forEach(view => view.classList.add('hidden'));
            publishedFullViews.forEach(view => view.classList.remove('hidden'));
            publishedCompactBtn.classList.remove('bg-gray-200');
            publishedFullBtn.classList.add('bg-gray-200');
            localStorage.setItem('userProfileArticleView', 'full');
        }

        publishedCompactBtn.addEventListener('click', switchPublishedToCompact);
        publishedFullBtn.addEventListener('click', switchPublishedToFull);
    }
    
    // Follow/Unfollow functionality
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

    // Article Filter Functions
    function filterAndSortArticles(searchInput, sortSelect, container, noResultsElement, itemClass) {
        const searchTerm = searchInput.value.toLowerCase();
        const sortValue = sortSelect.value;
        const items = Array.from(container.querySelectorAll(`.${itemClass}`));
        
        let visibleCount = 0;

        // Filter by search term
        items.forEach(item => {
            const title = item.dataset.title;
            if (title.includes(searchTerm)) {
                item.style.display = '';
                visibleCount++;
            } else {
                item.style.display = 'none';
            }
        });

        // Get only visible items for sorting
        const visibleItems = items.filter(item => item.style.display !== 'none');

        // Sort visible items
        visibleItems.sort((a, b) => {
            switch(sortValue) {
                case 'date-desc':
                    return parseInt(b.dataset.date) - parseInt(a.dataset.date);
                case 'date-asc':
                    return parseInt(a.dataset.date) - parseInt(b.dataset.date);
                case 'title-asc':
                    return a.dataset.title.localeCompare(b.dataset.title);
                case 'title-desc':
                    return b.dataset.title.localeCompare(a.dataset.title);
                case 'views-desc':
                    return parseInt(b.dataset.views || 0) - parseInt(a.dataset.views || 0);
                default:
                    return 0;
            }
        });

        // Reorder in DOM
        visibleItems.forEach(item => {
            container.appendChild(item);
        });

        // Show/hide no results message
        if (visibleCount === 0) {
            noResultsElement.classList.remove('hidden');
        } else {
            noResultsElement.classList.add('hidden');
        }
    }

    // Published Articles Filters
    const publishedSearch = document.getElementById('publishedSearch');
    const publishedSort = document.getElementById('publishedSort');
    const publishedContainer = document.getElementById('publishedArticles');
    const noPublishedResults = document.getElementById('noPublishedResults');

    if (publishedSearch && publishedSort && publishedContainer) {
        publishedSearch.addEventListener('input', () => {
            filterAndSortArticles(publishedSearch, publishedSort, publishedContainer, noPublishedResults, 'published-article-item');
        });

        publishedSort.addEventListener('change', () => {
            filterAndSortArticles(publishedSearch, publishedSort, publishedContainer, noPublishedResults, 'published-article-item');
        });
    }

    // Draft Articles Filters
    const draftSearch = document.getElementById('draftSearch');
    const draftSort = document.getElementById('draftSort');
    const draftContainer = document.getElementById('draftArticles');
    const noDraftResults = document.getElementById('noDraftResults');

    if (draftSearch && draftSort && draftContainer) {
        draftSearch.addEventListener('input', () => {
            filterAndSortArticles(draftSearch, draftSort, draftContainer, noDraftResults, 'draft-article-item');
        });

        draftSort.addEventListener('change', () => {
            filterAndSortArticles(draftSearch, draftSort, draftContainer, noDraftResults, 'draft-article-item');
        });
    }
});
</script>
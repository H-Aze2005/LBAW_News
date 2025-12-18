@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-6">
        <a href="{{ route('users.show', $user->id) }}" class="text-orange-500 hover:text-orange-600 flex items-center gap-2 mb-4">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
            Back to Profile
        </a>
        <h1 class="text-3xl font-bold text-gray-800">Users {{ $user->name }} is Following</h1>
        <p class="text-gray-600 mt-2">{{ $following->total() }} users</p>
    </div>

    @if($following->isEmpty())
        <div class="bg-white rounded-lg shadow p-8 text-center">
            <svg class="w-16 h-16 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
            </svg>
            <h3 class="text-xl font-semibold text-gray-700 mb-2">Not Following Anyone Yet</h3>
            <p class="text-gray-500">{{ $user->name }} hasn't followed any users yet.</p>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($following as $followedUser)
                <div class="bg-white rounded-lg shadow hover:shadow-lg transition p-6">
                    <div class="flex items-center gap-4 mb-4">
                        <img src="{{ $followedUser->profileImage ? asset($followedUser->profileImage->file_path) : asset('img/default_profile.png') }}" 
                             alt="{{ $followedUser->name }}"
                             class="w-16 h-16 rounded-full object-cover">
                        <div class="flex-1 min-w-0">
                            <h3 class="font-semibold text-lg truncate">{{ $followedUser->name }}</h3>
                            <p class="text-gray-600 text-sm truncate">{{"@".$followedUser->username }}</p>
                        </div>
                    </div>
                    
                    @if($followedUser->bio)
                        <p class="text-gray-700 text-sm mb-4 line-clamp-2">{{ $followedUser->bio }}</p>
                    @endif
                    
                    <div class="flex items-center gap-4 text-sm text-gray-600 mb-4">
                        <span>{{ $followedUser->followers->count() }} followers</span>
                        <span>{{ $followedUser->articles->where('status', 'published')->count() }} articles</span>
                    </div>
                    
                    <a href="{{ route('users.show', $followedUser->id) }}" 
                       class="block w-full text-center bg-orange-500 text-white px-4 py-2 rounded-lg hover:bg-orange-600 transition">
                        View Profile
                    </a>
                </div>
            @endforeach
        </div>

        <div class="mt-8">
            {{ $following->links() }}
        </div>
    @endif
</div>
@endsection
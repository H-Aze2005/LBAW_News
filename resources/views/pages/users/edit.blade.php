@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto py-8">
    <h1 class="text-3xl font-semibold mb-8 text-gray-800">Edit Profile</h1>

    <form action="{{ route('users.update', $user->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        {{-- Name --}}
        <div>
            <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Name</label>
            <input
                type="text"
                id="name"
                name="name"
                value="{{ $user->name }}"
                required
                class="w-full px-4 py-2 border border-gray-300 rounded-xl shadow-sm focus:ring-2 focus:ring-black focus:outline-none"
            >
            @error('name')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Username --}}
        <div>
            <label for="username" class="block text-sm font-medium text-gray-700 mb-2">Username</label>
            <input
                type="text"
                id="username"
                name="username"
                value="{{ $user->username }}"
                required
                class="w-full px-4 py-2 border border-gray-300 rounded-xl shadow-sm focus:ring-2 focus:ring-black focus:outline-none"
            >
            @error('username')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Bio --}}
        <div>
            <label for="bio" class="block text-sm font-medium text-gray-700 mb-2">Bio</label>
            <textarea
                id="bio"
                name="bio"
                rows="4"
                class="w-full px-4 py-2 border border-gray-300 rounded-xl shadow-sm focus:ring-2 focus:ring-black focus:outline-none"
            >{{ $user->bio }}</textarea>
            @error('bio')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Email (optional editable) --}}
        <div>
            <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email</label>
            <input
                type="email"
                id="email"
                name="email"
                value="{{ $user->email }}"
                class="w-full px-4 py-2 border border-gray-300 rounded-xl shadow-sm focus:ring-2 focus:ring-black focus:outline-none"
            >
            @error('email')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>
        
        <div>
            <label for="location" class="block text-sm font-medium text-gray-700 mb-2">Location</label>
            <input type="text" id="location" name="location" value="{{ $user->location }}" class="w-full px-4 py-2 border border-gray-300 rounded-xl shadow-sm focus:ring-2 focus:ring-black focus:outline-none">
            
        </div>

        {{-- Profile Picture (upload) --}}
        <div>
            <label for="avatar" class="block text-sm font-medium text-gray-700 mb-2">Profile Picture</label>
            <input
                type="file"
                id="profile_image"
                name="profile_image"
                class="w-full text-gray-700 text-sm file:px-4 file:py-2 file:rounded-xl file:border-0 file:bg-black file:text-white hover:file:bg-gray-800"
            >
            @error('profile_image')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Profile Banner (upload) --}}
        <div>
            <label for="profile_banner" class="block text-sm font-medium text-gray-700 mb-2">Profile Banner</label>
            <input
                type="file"
                id="profile_banner"
                name="profile_banner"
                class="w-full text-gray-700 text-sm file:px-4 file:py-2 file:rounded-xl file:border-0 file:bg-black file:text-white hover:file:bg-gray-800"
            >
            @error('profile_banner')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Submit --}}
        <div class="pt-4">
            <button
                type="submit"
                class="bg-blue-600 text-white px-6 py-2 rounded-xl hover:bg-blue-700 transition shadow-md"
            >
                Save Changes
            </button>
        </div>
    </form>
</div>
@endsection
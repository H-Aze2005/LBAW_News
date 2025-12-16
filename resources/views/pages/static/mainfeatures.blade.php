@extends('layouts.app')

@section('content')
<div class="relative">
    <!-- Full-screen title overlay -->
    <div id="hero-title" class="fixed inset-0 flex items-center justify-center bg-white transition-opacity duration-1000 pointer-events-none z-10">
        <h1 class="text-6xl md:text-8xl lg:text-9xl font-bold text-gray-800 text-center px-4">
            Main Features
        </h1>
    </div>

    <!-- Main content -->
    <div class="max-w-3xl mx-auto py-6">
        <div class="max-w-7xl mx-auto">
            <div class="max-w-7xl mx-auto py-10 px-6">
                <article class="bg-white p-6 rounded-2xl shadow hover:shadow-lg hover:scale-105 transition-all duration-300">
                    <div class="flex items-center gap-4 mb-2">
                        <h1 class="text-3xl font-bold text-black">User Accounts</h1>
                        <div class="flex-grow h-1 bg-gradient-to-l from-blue-500 to-transparent rounded-full"></div>
                    </div>
                    <p class="text-gray-700 mb-3">The basic account experience is fully supported: users can register, log in, and also delete their accounts.</p>
                </article>
                <br>
                <article class="bg-white p-6 rounded-2xl shadow hover:shadow-lg hover:scale-105 transition-all duration-300">
                    <div class="flex items-center gap-4 mb-2">
                        <h1 class="text-3xl font-bold text-black">Profile and Personal Notifications</h1>
                        <div class="flex-grow h-1 bg-gradient-to-l from-purple-500 to-transparent rounded-full"></div>
                    </div>
                    <p class="text-gray-700 mb-3">Profiles allow viewing and editing personal information, and users have access to a notification list where they can mark notifications as read.</p>
                </article>
                <br>
                <article class="bg-white p-6 rounded-2xl shadow hover:shadow-lg hover:scale-105 transition-all duration-300">
                    <div class="flex items-center gap-4 mb-2">
                        <h1 class="text-3xl font-bold text-black">Search and Discovery</h1>
                        <div class="flex-grow h-1 bg-gradient-to-l from-green-500 to-transparent rounded-full"></div>
                    </div>
                    <p class="text-gray-700 mb-3">The platform includes robust search: exact match, full-text search, filtering, sorting, and faceted navigation - designed to help users find news as well as other users and refine results by different attributes.</p>
                </article>
                <br>
                <article class="bg-white p-6 rounded-2xl shadow hover:shadow-lg hover:scale-105 transition-all duration-300">
                    <div class="flex items-center gap-4 mb-2">
                        <h1 class="text-3xl font-bold text-black">Administration</h1>
                        <div class="flex-grow h-1 bg-gradient-to-l from-red-500 to-transparent rounded-full"></div>
                    </div>
                    <p class="text-gray-700 mb-3">Administrator accounts are supported along with tools to search, view, edit, and create users. Blocking and unblocking users is also included.</p>
                </article>
                <br>
                <article class="bg-white p-6 rounded-2xl shadow hover:shadow-lg hover:scale-105 transition-all duration-300">
                    <div class="flex items-center gap-4 mb-2">
                        <h1 class="text-3xl font-bold text-black">Product Information</h1>
                        <div class="flex-grow h-1 bg-gradient-to-l from-yellow-500 to-transparent rounded-full"></div>
                    </div>
                    <p class="text-gray-700 mb-3">Static pages like About and contact information are available, along with an overview of the platform's key features - useful for onboarding and transparency.</p>
                </article>
                <br>
                <article class="bg-white p-6 rounded-2xl shadow hover:shadow-lg hover:scale-105 transition-all duration-300">
                    <div class="flex items-center gap-4 mb-2">
                        <h1 class="text-3xl font-bold text-black">Business Rules</h1>
                        <div class="flex-grow h-1 bg-gradient-to-l from-indigo-500 to-transparent rounded-full"></div>
                    </div>
                    <p class="text-gray-700 mb-3">When a user deletes their account, shared content (comments, likes) is preserved but anonymized - meaning the history remains without being tied to a user profile.</p>
                    <p class="text-gray-700 mb-3">User reputation is based on the votes received on their contributions.</p>
                </article>
                <br>
                <article class="bg-white p-6 rounded-2xl shadow hover:shadow-lg hover:scale-105 transition-all duration-300">
                    <div class="flex items-center gap-4 mb-2">
                        <h1 class="text-3xl font-bold text-black">Technical Requirements</h1>
                        <div class="flex-grow h-1 bg-gradient-to-l from-pink-500 to-transparent rounded-full"></div>
                    </div>
                    <p class="text-gray-700 mb-3">There is an explicit performance requirement: the application should respond quickly (target of <span class="font-medium">2s</span> latency for a smooth user experience).</p>
                </article>
                <br>
                <article class="bg-white p-6 rounded-2xl shadow hover:shadow-lg hover:scale-105 transition-all duration-300">
                    <div class="flex items-center gap-4 mb-2">
                        <h1 class="text-3xl font-bold text-black">General Features for Users</h1>
                        <div class="flex-grow h-1 bg-gradient-to-l from-teal-500 to-transparent rounded-full"></div>
                    </div>
                    <p class="text-gray-700 mb-3">Users can access the main news feed and the recent news feed.</p>
                    <p class="text-gray-700 mb-3">They can open individual news items and view their comments.</p>
                    <p class="text-gray-700 mb-3">They have access to a complete search across both news and comments.</p>
                </article>
                <br>
                <article class="bg-white p-6 rounded-2xl shadow hover:shadow-lg hover:scale-105 transition-all duration-300">
                    <div class="flex items-center gap-4 mb-2">
                        <h1 class="text-3xl font-bold text-black">Authenticated Users</h1>
                        <div class="flex-grow h-1 bg-gradient-to-l from-orange-500 to-transparent rounded-full"></div>
                    </div>
                    <p class="text-gray-700 mb-3">They receive a personalized news feed.</p>
                    <p class="text-gray-700 mb-3">They can create news items, comment, and vote on both news and comments.</p>
                    <p class="text-gray-700 mb-3">They can view other user's profiles, including reputation.</p>
                    <p class="text-gray-700 mb-3">They can browse tags associated with news items.</p>
                    <p class="text-gray-700 mb-3">They can follow or unfollow users and tags.</p>
                    <p class="text-gray-700 mb-3">They can add and remove news items from their favorites.</p>
                </article>
                <br>
                <article class="bg-white p-6 rounded-2xl shadow hover:shadow-lg hover:scale-105 transition-all duration-300">
                    <div class="flex items-center gap-4 mb-2">
                        <h1 class="text-3xl font-bold text-black">News Authors</h1>
                        <div class="flex-grow h-1 bg-gradient-to-l from-cyan-500 to-transparent rounded-full"></div>
                    </div>
                    <p class="text-gray-700 mb-3">They can edit and delete their own news items.</p>
                </article>
                <br>
                <article class="bg-white p-6 rounded-2xl shadow hover:shadow-lg hover:scale-105 transition-all duration-300">
                    <div class="flex items-center gap-4 mb-2">
                        <h1 class="text-3xl font-bold text-black">Comment Authors</h1>
                        <div class="flex-grow h-1 bg-gradient-to-l from-emerald-500 to-transparent rounded-full"></div>
                    </div>
                    <p class="text-gray-700 mb-3">They can edit and delete their own comments.</p>
                </article>
                <br>
            </div>
        </div>
    </div>
</div>
@endsection
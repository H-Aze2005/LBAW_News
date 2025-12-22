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
                <article class="bg-white p-6 rounded-2xl shadow hover:shadow-lg hover:scale-105 transition-all duration-300">
                    <div class="flex items-center gap-4 mb-2">
                        <h1 class="text-3xl font-bold text-black">AI-Powered Trust Score Analysis</h1>
                        <div class="flex-grow h-1 bg-gradient-to-l from-violet-500 to-transparent rounded-full"></div>
                    </div>
                    <p class="text-gray-700 mb-3">Articles with specific tags automatically receive AI-generated trust scores using Google Gemini.</p>
                    <p class="text-gray-700 mb-3">Each analysis includes a credibility score (0-100), trust level rating, and detailed reasoning about the article's reliability.</p>
                    <p class="text-gray-700 mb-3">Trust scores are displayed with color-coded indicators: Excellent (90-100), High (75-89), Moderate (50-74), Low (25-49), and Very Low (0-24).</p>
                </article>
                <br>
                <article class="bg-white p-6 rounded-2xl shadow hover:shadow-lg hover:scale-105 transition-all duration-300">
                    <div class="flex items-center gap-4 mb-2">
                        <h1 class="text-3xl font-bold text-black">Google OAuth Authentication</h1>
                        <div class="flex-grow h-1 bg-gradient-to-l from-rose-500 to-transparent rounded-full"></div>
                    </div>
                    <p class="text-gray-700 mb-3">Users can sign in using their Google accounts for quick and secure authentication.</p>
                    <p class="text-gray-700 mb-3">The system automatically creates user profiles linked to Google accounts, streamlining the registration process.</p>
                </article>
                <br>
                <article class="bg-white p-6 rounded-2xl shadow hover:shadow-lg hover:scale-105 transition-all duration-300">
                    <div class="flex items-center gap-4 mb-2">
                        <h1 class="text-3xl font-bold text-black">Email System & Notifications</h1>
                        <div class="flex-grow h-1 bg-gradient-to-l from-amber-500 to-transparent rounded-full"></div>
                    </div>
                    <p class="text-gray-700 mb-3">Automated email notifications for important events including account blocking, admin promotions, password resets, and report submissions.</p>
                    <p class="text-gray-700 mb-3">Contact form functionality allowing users to send messages to administrators with proper validation and delivery confirmation.</p>
                    <p class="text-gray-700 mb-3">In-app notification system with real-time updates, mark as read functionality, and unread count tracking.</p>
                </article>
                <br>
                <article class="bg-white p-6 rounded-2xl shadow hover:shadow-lg hover:scale-105 transition-all duration-300">
                    <div class="flex items-center gap-4 mb-2">
                        <h1 class="text-3xl font-bold text-black">Content Reporting System</h1>
                        <div class="flex-grow h-1 bg-gradient-to-l from-fuchsia-500 to-transparent rounded-full"></div>
                    </div>
                    <p class="text-gray-700 mb-3">Users can report articles and other users for policy violations or inappropriate content.</p>
                    <p class="text-gray-700 mb-3">Administrators have a dedicated reports dashboard to review, approve, or reject reports.</p>
                    <p class="text-gray-700 mb-3">Reported users receive automatic email notifications about reports filed against them, promoting transparency.</p>
                    <p class="text-gray-700 mb-3">Approved reports can result in reputation penalties and content moderation actions.</p>
                </article>
                <br>
                <article class="bg-white p-6 rounded-2xl shadow hover:shadow-lg hover:scale-105 transition-all duration-300">
                    <div class="flex items-center gap-4 mb-2">
                        <h1 class="text-3xl font-bold text-black">Topic Proposal System</h1>
                        <div class="flex-grow h-1 bg-gradient-to-l from-lime-500 to-transparent rounded-full"></div>
                    </div>
                    <p class="text-gray-700 mb-3">Users can propose new topics (tags) for articles when existing ones don't fit their content.</p>
                    <p class="text-gray-700 mb-3">Administrators review proposals and can approve or reject them with optional reasoning.</p>
                    <p class="text-gray-700 mb-3">Approved topics are automatically converted to active tags available for all users.</p>
                    <p class="text-gray-700 mb-3">The system includes whether tags require trust score analysis when used on articles.</p>
                </article>
                <br>
                <article class="bg-white p-6 rounded-2xl shadow hover:shadow-lg hover:scale-105 transition-all duration-300">
                    <div class="flex items-center gap-4 mb-2">
                        <h1 class="text-3xl font-bold text-black">Draft Management</h1>
                        <div class="flex-grow h-1 bg-gradient-to-l from-sky-500 to-transparent rounded-full"></div>
                    </div>
                    <p class="text-gray-700 mb-3">Authors can save articles as drafts to work on them over time before publishing.</p>
                    <p class="text-gray-700 mb-3">Drafts are visible only to the author in their profile, keeping unpublished work private.</p>
                    <p class="text-gray-700 mb-3">Articles can be in three states: draft, published, or archived for flexible content lifecycle management.</p>
                </article>
                <br>
                <article class="bg-white p-6 rounded-2xl shadow hover:shadow-lg hover:scale-105 transition-all duration-300">
                    <div class="flex items-center gap-4 mb-2">
                        <h1 class="text-3xl font-bold text-black">Favorites & Bookmarking</h1>
                        <div class="flex-grow h-1 bg-gradient-to-l from-orange-500 to-transparent rounded-full"></div>
                    </div>
                    <p class="text-gray-700 mb-3">Users can favorite both articles and comments to save them for later reference.</p>
                    <p class="text-gray-700 mb-3">A dedicated favorites page displays all saved content organized by type.</p>
                    <p class="text-gray-700 mb-3">Favorites are private and only accessible by the user who saved them.</p>
                </article>
                <br>
                <article class="bg-white p-6 rounded-2xl shadow hover:shadow-lg hover:scale-105 transition-all duration-300">
                    <div class="flex items-center gap-4 mb-2">
                        <h1 class="text-3xl font-bold text-black">User Reputation System</h1>
                        <div class="flex-grow h-1 bg-gradient-to-l from-red-500 to-transparent rounded-full"></div>
                    </div>
                    <p class="text-gray-700 mb-3">Dynamic reputation score based on votes received on articles and comments.</p>
                    <p class="text-gray-700 mb-3">Reputation is displayed on user profiles and affects user standing in the community.</p>
                    <p class="text-gray-700 mb-3">Administrators can view reputation statistics including average, highest, and lowest scores across the platform.</p>
                    <p class="text-gray-700 mb-3">Users with zero reputation may face automatic account restrictions to maintain platform quality.</p>
                </article>
                <br>
                <article class="bg-white p-6 rounded-2xl shadow hover:shadow-lg hover:scale-105 transition-all duration-300">
                    <div class="flex items-center gap-4 mb-2">
                        <h1 class="text-3xl font-bold text-black">Password Management</h1>
                        <div class="flex-grow h-1 bg-gradient-to-l from-slate-500 to-transparent rounded-full"></div>
                    </div>
                    <p class="text-gray-700 mb-3">Users can change their password anytime through their profile settings.</p>
                    <p class="text-gray-700 mb-3">Forgot password functionality with email-based temporary password delivery.</p>
                    <p class="text-gray-700 mb-3">Secure password reset flow with validation and confirmation steps.</p>
                </article>
                <br>
                <article class="bg-white p-6 rounded-2xl shadow hover:shadow-lg hover:scale-105 transition-all duration-300">
                    <div class="flex items-center gap-4 mb-2">
                        <h1 class="text-3xl font-bold text-black">Image Upload & Management</h1>
                        <div class="flex-grow h-1 bg-gradient-to-l from-zinc-500 to-transparent rounded-full"></div>
                    </div>
                    <p class="text-gray-700 mb-3">Users can upload custom profile images and profile banners to personalize their accounts.</p>
                    <p class="text-gray-700 mb-3">Articles support cover images to make content more engaging and visually appealing.</p>
                    <p class="text-gray-700 mb-3">Image validation ensures only supported formats (PNG, JPG, JPEG, GIF) are uploaded.</p>
                    <p class="text-gray-700 mb-3">Default images are provided for users who haven't uploaded custom ones.</p>
                </article>
                <br>
                <article class="bg-white p-6 rounded-2xl shadow hover:shadow-lg hover:scale-105 transition-all duration-300">
                    <div class="flex items-center gap-4 mb-2">
                        <h1 class="text-3xl font-bold text-black">Interactive Wordle Game</h1>
                        <div class="flex-grow h-1 bg-gradient-to-l from-green-500 to-transparent rounded-full"></div>
                    </div>
                    <p class="text-gray-700 mb-3">Daily Wordle-style word puzzle game integrated into the platform for user engagement.</p>
                    <p class="text-gray-700 mb-3">Game state is saved in browser storage, allowing users to continue across sessions.</p>
                    <p class="text-gray-700 mb-3">New word is generated daily, resetting the game automatically at midnight.</p>
                    <p class="text-gray-700 mb-3">Color-coded feedback helps players identify correct letters and positions.</p>
                </article>
                <br>
                <article class="bg-white p-6 rounded-2xl shadow hover:shadow-lg hover:scale-105 transition-all duration-300">
                    <div class="flex items-center gap-4 mb-2">
                        <h1 class="text-3xl font-bold text-black">Advanced Reaction System</h1>
                        <div class="flex-grow h-1 bg-gradient-to-l from-blue-500 to-transparent rounded-full"></div>
                    </div>
                    <p class="text-gray-700 mb-3">Multiple reaction types for articles and comments including upvotes, downvotes, and favorites.</p>
                    <p class="text-gray-700 mb-3">Real-time reaction count updates without page refresh for smooth user experience.</p>
                    <p class="text-gray-700 mb-3">Users can change their reactions, and the system prevents duplicate reactions from the same user.</p>
                </article>
                <br>
                <article class="bg-white p-6 rounded-2xl shadow hover:shadow-lg hover:scale-105 transition-all duration-300">
                    <div class="flex items-center gap-4 mb-2">
                        <h1 class="text-3xl font-bold text-black">Social Features</h1>
                        <div class="flex-grow h-1 bg-gradient-to-l from-purple-500 to-transparent rounded-full"></div>
                    </div>
                    <p class="text-gray-700 mb-3">Users can follow and unfollow other users to curate their personalized news feed.</p>
                    <p class="text-gray-700 mb-3">Tag following system allows users to see content from specific topics they're interested in.</p>
                    <p class="text-gray-700 mb-3">Article sharing functionality with social media integration and copy-to-clipboard feature.</p>
                    <p class="text-gray-700 mb-3">Threaded comment system supporting nested replies for in-depth discussions.</p>
                </article>
                <br>
                <article class="bg-white p-6 rounded-2xl shadow hover:shadow-lg hover:scale-105 transition-all duration-300">
                    <div class="flex items-center gap-4 mb-2">
                        <h1 class="text-3xl font-bold text-black">Administrative Dashboard</h1>
                        <div class="flex-grow h-1 bg-gradient-to-l from-red-500 to-transparent rounded-full"></div>
                    </div>
                    <p class="text-gray-700 mb-3">Comprehensive admin panel with user management, content moderation, and platform statistics.</p>
                    <p class="text-gray-700 mb-3">Ability to promote users to admin status or revoke admin privileges.</p>
                    <p class="text-gray-700 mb-3">Topic proposal review system with approve/reject functionality.</p>
                    <p class="text-gray-700 mb-3">User blocking and unblocking with automatic email notifications to affected users.</p>
                    <p class="text-gray-700 mb-3">Tag management including deletion and trust score requirement configuration.</p>
                </article>
                <br>
            </div>
        </div>
    </div>
</div>
@endsection
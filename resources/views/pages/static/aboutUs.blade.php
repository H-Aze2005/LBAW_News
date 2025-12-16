@extends('layouts.app')

@section('content')
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <!-- Hero Section -->
    <div class="text-center mb-16">
        <h1 class="text-4xl font-bold text-gray-800 mb-6">About NewsHive</h1>
        <p class="text-lg text-gray-600 leading-relaxed max-w-3xl mx-auto">
            Welcome to <span class="font-semibold text-orange-500">NewsHive</span>, your trusted source for the latest news and stories from around the world. 
            Our mission is to deliver accurate, timely, and engaging content to keep you informed and inspired.
        </p>
    </div>

    <!-- Mission & Vision -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-16">
        <div class="bg-white p-8 rounded-2xl shadow-lg">
            <div class="flex items-center mb-4">
                <svg class="w-8 h-8 text-orange-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                </svg>
                <h2 class="text-2xl font-bold text-gray-800">Our Mission</h2>
            </div>
            <p class="text-gray-600 leading-relaxed">
                To connect communities through news, giving voices to local stories and hosting meaningful conversations on topics that impact people's lives. 
                We believe in the power of journalism to inform, educate, and inspire positive change.
            </p>
        </div>

        <div class="bg-white p-8 rounded-2xl shadow-lg">
            <div class="flex items-center mb-4">
                <svg class="w-8 h-8 text-orange-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                </svg>
                <h2 class="text-2xl font-bold text-gray-800">Our Vision</h2>
            </div>
            <p class="text-gray-600 leading-relaxed">
                To become the leading platform where credible journalism meets community engagement, 
                fostering informed public discourse and empowering readers to make a difference in their communities.
            </p>
        </div>
    </div>

    <!-- Core Values -->
    <div class="mb-16">
        <h2 class="text-3xl font-bold text-gray-800 text-center mb-8">Our Core Values</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-gradient-to-br from-orange-50 to-white p-6 rounded-xl border border-orange-100">
                <h3 class="text-xl font-semibold text-gray-800 mb-3">Trust & Credibility</h3>
                <p class="text-gray-600">
                    Every article includes a trust analysis score, ensuring transparency and helping readers assess content credibility.
                </p>
            </div>
            <div class="bg-gradient-to-br from-orange-50 to-white p-6 rounded-xl border border-orange-100">
                <h3 class="text-xl font-semibold text-gray-800 mb-3">Community First</h3>
                <p class="text-gray-600">
                    We prioritize community engagement through comments, discussions, and user-generated content that matters.
                </p>
            </div>
            <div class="bg-gradient-to-br from-orange-50 to-white p-6 rounded-xl border border-orange-100">
                <h3 class="text-xl font-semibold text-gray-800 mb-3">Quality Journalism</h3>
                <p class="text-gray-600">
                    We maintain high editorial standards while supporting both professional journalists and community contributors.
                </p>
            </div>
        </div>
    </div>

    <!-- What Makes Us Different -->
    <div class="bg-gray-50 rounded-2xl p-8 md:p-12 mb-16">
        <h2 class="text-3xl font-bold text-gray-800 text-center mb-8">What Makes Us Different</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div class="flex items-start">
                <div class="flex-shrink-0 mr-4">
                    <div class="flex items-center justify-center w-12 h-12 rounded-full bg-orange-500 text-white">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-gray-800 mb-2">Trust Score System</h3>
                    <p class="text-gray-600">
                        Our unique AI-powered trust analysis evaluates article credibility, helping readers make informed decisions about the content they consume.
                    </p>
                </div>
            </div>

            <div class="flex items-start">
                <div class="flex-shrink-0 mr-4">
                    <div class="flex items-center justify-center w-12 h-12 rounded-full bg-orange-500 text-white">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                    </div>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-gray-800 mb-2">Community-Driven</h3>
                    <p class="text-gray-600">
                        Users can create articles, comment, vote, and follow topics and authors they care about, creating a vibrant community ecosystem.
                    </p>
                </div>
            </div>

            <div class="flex items-start">
                <div class="flex-shrink-0 mr-4">
                    <div class="flex items-center justify-center w-12 h-12 rounded-full bg-orange-500 text-white">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                        </svg>
                    </div>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-gray-800 mb-2">Topic-Based Organization</h3>
                    <p class="text-gray-600">
                        Browse and follow specific tags and topics to customize your news feed and stay updated on what matters most to you.
                    </p>
                </div>
            </div>

            <div class="flex items-start">
                <div class="flex-shrink-0 mr-4">
                    <div class="flex items-center justify-center w-12 h-12 rounded-full bg-orange-500 text-white">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                    </div>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-gray-800 mb-2">Reputation System</h3>
                    <p class="text-gray-600">
                        User reputation is earned through quality contributions, encouraging thoughtful engagement and rewarding valuable content creators.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Team Section (Optional) -->
    <div class="mb-16">
        <h2 class="text-3xl font-bold text-gray-800 text-center mb-8">Our Commitment</h2>
        <div class="bg-white p-8 rounded-2xl shadow-lg max-w-4xl mx-auto">
            <p class="text-gray-600 leading-relaxed mb-4">
                At NewsHive, we are committed to maintaining the highest standards of journalism while embracing the collaborative nature of modern news sharing. 
                We believe that informed communities are empowered communities.
            </p>
            <p class="text-gray-600 leading-relaxed mb-4">
                Our platform is designed to foster meaningful dialogue, support local journalism, and provide readers with the tools they need to 
                verify information and engage with news that matters to them.
            </p>
            <p class="text-gray-600 leading-relaxed">
                Whether you're a reader seeking trustworthy news, a journalist looking to share your stories, or a community member wanting to contribute, 
                NewsHive welcomes you to be part of our growing community.
            </p>
        </div>
    </div>

    <!-- Call to Action -->
    <div class="bg-gradient-to-r from-orange-500 to-orange-600 rounded-2xl p-8 md:p-12 text-center text-white">
        <h2 class="text-3xl font-bold mb-4">Join Our Community</h2>
        <p class="text-lg mb-6 opacity-90">
            Start reading, writing, and engaging with stories that matter.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            @guest
                <button onclick="toggleModal('registerModal')" class="inline-block px-8 py-3 bg-white text-orange-500 rounded-full font-semibold hover:bg-gray-100 transition-colors">
                    Get Started
                </button>
                <a href="{{ route('main.features') }}" class="inline-block px-8 py-3 bg-transparent border-2 border-white text-white rounded-full font-semibold hover:bg-white hover:text-orange-500 transition-colors">
                    Learn More
                </a>
            @else
                <a href="{{ route('articles.create') }}" class="inline-block px-8 py-3 bg-white text-orange-500 rounded-full font-semibold hover:bg-gray-100 transition-colors">
                    Write an Article
                </a>
            @endguest
        </div>
    </div>
</section>
@endsection
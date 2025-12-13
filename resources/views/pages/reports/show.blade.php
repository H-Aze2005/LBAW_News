@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto py-8 px-4">
    <h1 class="text-3xl font-bold mb-6">Report Details</h1>

    <div class="space-y-6 bg-white p-6 rounded-lg shadow-md border">
        <h1 class="text-xl font-bold mb-2">Reported Article:</h1>

        <div>
            <a href="{{ route('articles.show', $article->id) }}" class="hover:text-orange-500 font-medium">
                {{ $article->title }}
            </a> by
            <a href="{{ route('users.show', $article->author->id) }}" class="hover:text-orange-500 font-medium">
                {{ $article->author->name }}
            </a>
        </div>

        {{-- Report Summary --}}
        <div class="mt-4">
            <label class="block text-sm font-medium text-gray-700 mb-1">Summary</label>
            <div class="w-full border border-gray-300 rounded-md p-4 bg-gray-50 text-gray-800">
                {{ $report->summary }}
            </div>
        </div>

        {{-- Metadata --}}
        <div class="mt-4 text-gray-600 text-sm">
            <p><strong>Reported by:</strong> {{ $report->user->name ?? 'Unknown' }}</p>
            <p><strong>Status:</strong> {{ ucfirst($report->status)}}</p>
            <p><strong>Created at:</strong> {{ $report->created_at->format('F j, Y, g:i a') }}</p>
        </div>

        


    </div>
</div>
@endsection

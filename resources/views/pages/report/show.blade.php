@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto py-8 px-4">
    <h1 class="text-3xl font-bold mb-6">Report Details</h1>

    <div class="space-y-6 bg-white p-6 rounded-lg shadow-md border">

        {{-- Header --}}
        <h1 class="text-xl font-bold mb-2">
            Reported {{ ucfirst($targetType) }}:
        </h1>

        {{-- Target --}}
        <div>
            @if ($targetType === 'article')
                <a href="{{ route('articles.show', $target->id) }}"
                   class="hover:text-orange-500 font-medium">
                    {{ $target->title }}
                </a>
                by
                <a href="{{ route('users.show', $target->author->id) }}"
                   class="hover:text-orange-500 font-medium">
                    {{ $target->author->name }}
                </a>

            @elseif ($targetType === 'user')
                <a href="{{ route('users.show', $target->id) }}"
                   class="hover:text-orange-500 font-medium">
                    {{ $target->name }}
                </a>
            @endif
        </div>

        {{-- Summary --}}
        <div class="mt-4">
            <label class="block text-sm font-medium text-gray-700 mb-1">
                Summary
            </label>
            <div class="w-full border border-gray-300 rounded-md p-4 bg-gray-50 text-gray-800">
                {{ $report->summary }}
            </div>
        </div>

        {{-- Metadata --}}
        <div class="mt-4 text-gray-600 text-sm">
            <p><strong>Reported by:</strong> {{ $report->user->name ?? 'Unknown' }}</p>
            <p><strong>Status:</strong> {{ ucfirst($report->status) }}</p>
            <p><strong>Created at:</strong> {{ $report->created_at->format('F j, Y, g:i a') }}</p>
        </div>

        {{-- Action Buttons --}}
        @if ($report->status === 'pending')
        <div class="mt-6 flex gap-4">
            <form action="{{ route('reports.approval', $report->id) }}" method="POST">
                @csrf
                @method('PUT')
                <button type="submit" 
                        class="px-6 py-2 bg-green-600 text-white font-medium rounded-md hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition-colors">
                    Approve Report
                </button>
            </form>
        
            <form action="{{ route('reports.rejected', $report->id) }}" method="POST">
                @csrf
                @method('PUT')
                <button type="submit" 
                        class="px-6 py-2 bg-red-600 text-white font-medium rounded-md hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition-colors">
                    Reject Report
                </button>
            </form>
        </div>
        @endif


    </div>
</div>
@endsection

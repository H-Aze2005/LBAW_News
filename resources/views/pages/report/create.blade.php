@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto py-8 px-4">
    <h1 class="text-3xl font-bold mb-6">Create New Report</h1>

    <form action="{{ route('reports.store') }}" method="POST"
          class="space-y-6 bg-white p-6 rounded-lg shadow-md border">

        @csrf

        <h1 class="text-xl font-bold">
            You are reporting:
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

                <input type="hidden" name="article_id" value="{{ $target->id }}">

            @elseif ($targetType === 'user')
                <a href="{{ route('users.show', $target->id) }}"
                   class="hover:text-orange-500 font-medium">
                    {{ $target->name }}
                </a>

                <input type="hidden" name="reported_user_id" value="{{ $target->id }}">
            @endif
        </div>

        {{-- Summary --}}
        <div class="mt-4">
            <label for="summary"
                   class="block text-sm font-medium text-gray-700 mb-1">
                Summary
            </label>

            <textarea name="summary" id="summary" rows="4"
                      class="w-full border border-gray-300 rounded-md p-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                      required
                      placeholder="Provide a brief summary of the issue..."
                      
                      
                      >{{ old('summary') }}
                    </textarea>

            @error('summary')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <button type="submit"
                    class="bg-orange-600 text-white px-4 py-2 rounded-md hover:bg-orange-700">
                Submit Report
            </button>
        </div>
    </form>
</div>
@endsection

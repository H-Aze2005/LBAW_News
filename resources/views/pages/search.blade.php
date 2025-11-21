@extends('layouts.app')

@section('title', 'Search')

@section('content')
<div class="container mx-auto px-4 py-8">

    <div class="flex">
        <div class="w-1/5 border-r border-gray-800 mr-8 pr-6 text-center text-sm">
            <h1>Filters</h1>
        </div>
        <div class="w-4/5 pl-6" >
            <!-- Search Results -->
            @if (isset($results))
                <div class="mt-8">
                    @if ($results->isEmpty())
                        <p>No results found for "{{ $query }}".</p>
                    @else
                        <ul class="space-y-4">
                            @foreach ($results as $article)
                                <x-news-card-compact :article="$article" :currentUser="Auth::user()" />
                            @endforeach
                        </ul>

                        <div class="mt-6">
                            {{ $results->links() }}
                        </div>
                    @endif
                </div>
            @endif            
        </div>

    </div>


</div>
@endsection
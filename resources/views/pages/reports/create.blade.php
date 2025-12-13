@extends('layouts.app') 

@section('content') 
    <div class="max-w-4xl mx-auto py-8 px-4"> 
        <h1 class="text-3xl font-bold mb-6">Create New Report</h1> 
        
        <form action="{{ route('reports.store') }}" method="POST" class="space-y-6 bg-white p-6 rounded-lg shadow-md border"> 
            
            <h1 class="text-xl font-bold"> You are reporting the article:</h1> 
            
            @csrf 
            
            <div> 
                <a href="{{ route('articles.show', $reportedArticle->id) }}" class="hover:text-orange-500"> {{$reportedArticle->title}} </a> 
                by 
                <a href="{{route('users.show', $reportedArticle->author->id)}}" class="hover:text-orange-500"> {{$reportedArticle->author->name}}</a> 
            </div> 
            
            {{-- Description --}} 
            
            <div class="mt-4"> 
                <label for="summary" class="block text-sm font-medium text-gray-700 mb-1">Summary</label> 
                
                <textarea name="summary" id="summary" rows="4" class="w-full border border-gray-300 rounded-md p-2 focus:outline-none focus:ring-2 focus:ring-blue-500" required>{{ old('summary') }}</textarea> 
                
                @error('summary') 
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p> 
                @enderror 
                
                <input type="hidden" name="article_id" value="{{ $reportedArticle->id }}"> 
            </div> 
            <br> 
            <div> 
                <button type="submit" class="bg-orange-600 text-white px-4 py-2 rounded-md hover:bg-orange-700"> Submit Report </button> 
            </div> 
        </form> 
    </div>
@endsection
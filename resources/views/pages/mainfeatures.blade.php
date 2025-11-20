@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1>Main Features</h1>
    <p>Here are the main functionalities of NewsHive.</p>

    <div class="mt-4">
        @guest
            <a href="{{ route('login') }}" class="button" >Login</a>
            <a href="{{ route('register') }}" class="button">Register</a>
        @else
            <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                @csrf
                <button type="submit" class="btn btn-danger">Logout</button>
            </form>
        @endguest
    </div>
</div>
@endsection

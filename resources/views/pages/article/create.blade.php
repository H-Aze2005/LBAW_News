@include ('layouts.app')

@section ('content')

<section class="create-article">
    <h1>Create New Article</h1>

    <form action="{{ route('articles.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="title">Title</label>
            <input type="text" id="title" name="title" value="{{ old('title') }}" required>
            @error('title')
                <div class="error">Error Title</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="summary">Summary</label>
            <textarea id="summary" name="summary" required>{{ old('summary') }}</textarea>
            @error('summary')
                <div class="error">Error Summary</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="content">Content</label>
            <textarea id="content" name="content" required>{{ old('content') }}</textarea>
            @error('content')
                <div class="error">Error Content</div>
            @enderror
        </div>

        {{--<div class="form-group">
            <label for="cover_image">Cover Image</label>
            <input type="file" id="cover_image" name="cover_image">
            @error('cover_image')
                <div class="error"></div>
            @enderror
        </div>--}}

        <button type="submit" class="button">Publish Article</button>
    </form>
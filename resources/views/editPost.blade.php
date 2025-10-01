@extends('layout')

@section('content')
    <h2>Edit Post</h2>

    <form action="{{ route('posts.update', $post->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Title</label>
            <input type="text" name="title" value="{{ $post->name }}" class="form-control" required>
            
        </div>
        <div class="mb-3">
            <label>Body</label>
            <textarea name="body" class="form-control" rows="5" required>{{ $post->body }}</textarea>
        </div>
        <button class="btn btn-success">Update</button>
        <a href="{{ route('index') }}" class="btn btn-secondary">Cancel</a>
    </form>
@endsection
@extends('layout')

@section('content')
    <h2>Create New Post</h2>

    <form action="{{ route('store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label>Title</label>
            <input type="text" name="title" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Body</label>
            <textarea name="body" class="form-control" rows="5" required></textarea>
        </div>
        <div class="mb-3">
            <label>Upload Image</label>
            <input type="file" name="file" class="form-control" required>
        </div>

        <button class="btn btn-success">Save</button>
        <a href="{{ route('index') }}" class="btn btn-secondary">Cancel</a>
    </form>
@endsection

@extends('layout')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <a href="{{ route('index') }}" class="btn btn-secondary mb-3">← Back to Posts</a>

            <div class="card shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">{{ $post->name }}</h4>
                    <div>
                        @if(auth()->user()->type === 'admin' || auth()->id() === $post->user_id)
                            <a href="{{ route('posts.edit', $post->id) }}" class="btn btn-sm btn-warning">Edit</a>
                        @endif
                        
                        @if(auth()->user()->type === 'admin')
                            <form action="" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Are you sure?')" class="btn btn-sm btn-danger">
                                    Delete
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
                
                <div class="card-body">
                    
                    <div class="mb-4">
                        <p class="card-text" style="white-space: pre-line;">{{ $post->body }}</p>
                    </div>
                    
                    
                    <div class="border-top pt-3">
                        <div class="row text-muted small">
                            <div class="col-md-6">
                                <strong>Author:</strong> {{ $post->user->name ?? 'Unknown Author' }}
                            </div>
                            <div class="col-md-6 text-md-end">
                                <strong>Created:</strong> {{ $post->created_at }}
                            </div>
                            <div class="col-md-6 mt-2">
                                <strong>Last Updated:</strong> {{ $post->updated_at}}
                            </div>
                       <div>
                     <img src="{{ Storage::url($post->file) }}" alt="Image" width="150" height="150" >
                     </a>
                     </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection




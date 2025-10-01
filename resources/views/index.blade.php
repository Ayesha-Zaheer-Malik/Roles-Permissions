@extends('layout')

@section('content')
    <h2 class="mb-3">All Posts</h2>

  
    @if(auth()->user()->type === 'admin' || auth()->user()->type === 'editor')
        <a href="{{ route('create') }}" class="btn btn-primary mb-3">+ New Post</a>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Title</th>
                <th>Author</th>
                <th>Created</th>
                <th width="200">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($posts as $post)
                <tr>
                    <td>{{ $post->name }}</td>
                    <td>{{ $post->user->name ?? 'Unknown Author' }}</td> 
                    <td>{{ $post->created_at->format('d M, Y') }}</td>
                    <td>
                        @if($post->file)
                     <div class="mt-3">
                     <strong>Attached File:</strong>
                     <img src="{{ Storage::url($post->file) }}" alt="Image" width="50" height="50" >
                     </a>
                     </div>
                      @endif</td>
                    <td>
                        <a href="{{ route('posts.show',$post->id) }}" class="btn btn-sm btn-info">View</a>

                        @if(auth()->user()->type === 'admin' || auth()->id() === $post->user_id  ||  auth()->user()->type === 'editor' && auth()->id() === $post->user_id )
                            <a href="{{ route('posts.edit' , $post->id) }}" class="btn btn-sm btn-warning">Edit</a>
                        @endif

                        
                        @if(auth()->user()->type === 'admin')
                        <a href="" class="btn btn-sm btn-danger">Del</a>

                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center">No posts available.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection



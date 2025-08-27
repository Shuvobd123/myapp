<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laravel Blog</title>
    {{-- Bootstrap CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
  @include('navbar') ;

  
  
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>All Posts</h2>
        <a href="{{ route('posts.create') }}" class="btn btn-primary">+ New Post</a>
            <a class="btn btn-primary" href="{{ route('transactions.create') }}">+ Add Trans </a>
    </div>

    @if($posts->count())
        <table class="table table-bordered table-hover">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Title</th>
                    <th>Body</th>
                    
                    <th width="180">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($posts as $key => $post)
                    <tr>
                        <td>{{ $key+1 }}</td>
                        <td>{{ $post->tititle }}</td>
                        <td>{{ Str::limit($post->body, 50) }}</td>

                        <td>
                            <a href="{{ route('posts.show', $post->id) }}" class="btn btn-info btn-sm">View</a>
                            <a href="{{ route('posts.edit', $post->id) }}" class="btn btn-warning btn-sm">Edit</a>
                            <form action="{{ route('posts.destroy', $post->id) }}" method="POST" class="d-inline">
                                @csrf 
                                @method('DELETE')<br>
                                <button type="submit" onclick="return confirm('Are you sure?')" class="btn btn-danger btn-sm">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                
            </tbody>
        </table>

        {{-- Pagination --}}
          
        
    @else

        <div class=alert alert-info">No posts found!</div>
    @endif


</div>
</body>

@extends('template.main')

@section('title', "MyBlog: " . $Blogs->title)

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-12 col-lg-10">

            <a href="{{ route('blogs.show') }}" class="d-inline-block mb-3 text-decoration-none text-dark">
                <i class="bi bi-chevron-left fs-4"></i>
            </a>

            <div class="card border rounded-3 mb-4">
                <div class="card-body p-4">
                    <h1 class="h3 fw-bold mb-2">{{ $Blogs->title }}</h1>

                    <div class="d-flex flex-wrap align-items-center gap-2 text-muted small mb-3">
                        <span>{{ $Blogs->user->name ?? 'Unknown Author' }}</span>
                        <span>&middot;</span>

                         <!-- safe even if null -->
                         @if($Blogs->category)
                              <span class="badge rounded-pill fw-normal px-3 py-2" style="background-color: #f3e8ff; color: #6b21a8;">
                                   {{ $Blogs->category->name }}
                              </span>
                         @endif

                         <!-- safe even if 0 tags -->
                         @foreach($Blogs->tags as $tag)
                              <span class="badge rounded-pill fw-normal px-3 py-2" style="background-color: #e0f2fe; color: #0369a1;">
                                   #{{ $tag->name }}
                              </span>
                         @endforeach

                        <span>&middot;</span>
                        <span>{{ $Blogs->created_at->format('M j, Y') }}</span>
                    </div>

                    <div class="card-text">
                        {!! $Blogs->body !!}
                    </div>
                </div>
            </div>

            <h2 class="h5 fw-bold mb-3">
                Comments ({{ $Blogs->comment->count() }})
            </h2>

            @forelse($Blogs->comment as $comment)
               <div class="card border rounded-3 mb-3">
                    <div class="card-body p-3">
                         <div class="d-flex justify-content-between align-items-start mb-1">
                              <div>
                                   <span class="fw-bold">{{ $comment->user?->name ?? 'Anonymous' }}</span>
                                   <span class="text-muted small ms-1">&middot; {{ $comment->created_at?->diffForHumans() }}</span>
                              </div>

                              <form action="{{ route('comments.delete', $comment->id) }}" method="POST" class="d-inline">
                                   @csrf
                                   @method('DELETE')
                                   <button type="submit" class="btn btn-link text-danger text-decoration-none p-0 small">
                                   Delete
                                   </button>
                              </form>
                         </div>

                         <p class="mb-0">{{ $comment->text }}</p>
                    </div>
               </div>
               @empty
               <p class="text-muted small mb-3">No comments yet. Be the first to comment!</p>
               @endforelse

            <div class="card border rounded-3 mt-4">
                <div class="card-body p-4">
                    <form action="{{ route('comment.submit', $Blogs->id) }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <select name="input_commenter" class="form-select w-auto mw-100" required>
                                <option value="" disabled selected>Comment as...</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <textarea name="input_text" class="form-control" rows="3" placeholder="Isulat ang comment" required></textarea>
                        </div>

                        <button type="submit" class="btn btn-dark px-4">
                            Post comment
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
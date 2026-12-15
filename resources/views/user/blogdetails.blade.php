@extends('template.main')

@section('title', "MyBlog: " . $Blogs->title)

@section('content')
<style>
    .blog-body {
        line-height: 1.7;
        word-wrap: break-word;
    }
    .blog-body b,
    .blog-body strong {
        font-weight: 700;
    }
    .blog-body i,
    .blog-body em {
        font-style: italic;
    }
    .blog-body s,
    .blog-body strike,
    .blog-body del {
        text-decoration: line-through;
    }
    .blog-body h2 {
        font-size: 1.5rem;
        font-weight: 700;
        margin-top: 1.25rem;
        margin-bottom: 0.5rem;
    }
    .blog-body blockquote {
        border-left: 3px solid #adb5bd;
        padding-left: 0.75rem;
        margin: 1rem 0;
        color: #495057;
    }
    .blog-body ul,
    .blog-body ol {
        padding-left: 1.5rem;
        margin-bottom: 1rem;
    }
    .blog-body a {
        text-decoration: underline;
    }
</style>

<div class="container pb-4">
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

                    <div class="card-text blog-body">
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
                            <span class="text-muted small ms-1">&middot; {{$comment->created_at?->diffForHumans() }}</span>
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

            @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endif

            <div class="card border rounded-3 mt-4">
                <div class="card-body p-4">
                    <form action="{{ route('comment.submit', $Blogs->id) }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <select name="input_commenter" class="form-select w-auto mw-100 @error('input_commenter') is-invalid @enderror">
                                <option value="" disabled selected>Comment as...</option>
                                @foreach($users as $user)
                                <option value="{{ $user->id }}" {{ old('input_commenter') == $user->id ? 'selected' : '' }}>
                                    Comment as... {{ $user->name }}
                                </option>
                                @endforeach
                            </select>

                            @error('input_commenter')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <textarea name="input_text" class="form-control @error('input_text') is-invalid @enderror" rows="3" placeholder="Isulat ang comment" required>{{ old('input_text') }}</textarea>

                            @error('input_text')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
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
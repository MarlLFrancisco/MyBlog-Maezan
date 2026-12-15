@extends('template.main')

@section('title', "MyBlog: Blogs")

@section('content')
     <h1>Blogs </h1>

<div class="row">
     @forelse($Blogs as $blog)
     @php $blogId = $blog->blogs_id; @endphp
     <div class="col-md-6 col-lg-4 g-3">
          <div class="card h-100">
               <div class="card-body d-flex flex-column">
                    @if($blog->category)
                    <span class="badge bg-danger-subtle text-danger-emphasis align-self-start mb-2">
                         {{ $blog->category->display_name ?? $blog->category->name }}
                    </span>
                    @endif

                    {{-- 1. stretched-link makes the whole .card clickable --}}
                    <h5 class="card-title">
                         @if (!empty($blogId))
                         <a href="{{ route('blog.details.show', ['id' => $blogId]) }}" class="text-decoration-none text-dark stretched-link">
                              {{ $blog->title }}
                         </a>
                         @else
                         <span class="text-dark">{{ $blog->title }}</span>
                         @endif
                    </h5>

                    <p class="card-text">{{ $blog->description }}</p>

                    <h6 class="card-subtitle mb-2 text-body-secondary">
                         {{ $blog->User?->name ?? 'Unknown User' }}
                         @if($blog->created_at)
                              · {{ \Illuminate\Support\Carbon::parse($blog->created_at)->format('M d') }}
                         @endif
                    </h6>

                    {{-- 2. position-relative z-2 keeps Edit & Delete clickable above stretched-link --}}
                    <div class="d-flex justify-content-end align-items-center gap-3 mt-auto position-relative z-2">
                         @if (!empty($blogId))
                         <a href="{{ route('blog.edit.show', ['id' => $blogId]) }}" class="text-primary text-decoration-underline">
                              Edit
                         </a>
                         <button type="button" class="btn btn-link p-0 text-danger text-decoration-underline" data-bs-toggle="modal" data-bs-target="#deleteBlog{{ $blogId }}">
                              Delete
                         </button>
                         @endif
                    </div>
               </div>
          </div>

          @if (!empty($blogId))
          <x-delete
               modalId="deleteBlog{{ $blogId }}"
               title="Delete blog?"
               :message="'Ang blog na \'' . $blog->title . '\' ay ililipat na sa Trash. Puwede pa itong i-restore.'"
               :action="route('blogs.delete', $blogId)"
               buttonText="Delete" />
          @endif
     </div>
     @empty
     <div class="col-12">
          <p>No blogs found.</p>
     </div>
     @endforelse
</div>
@endsection

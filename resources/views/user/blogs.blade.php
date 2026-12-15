@extends('template.main')

@section('title', "MyBlog: Blogs")

@section('content')
@if(session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert"> {{session('success') }}
     <button type="button" data-bs-dismiss="alert" style="float:right; border: none; background: none; font-size: 20px;">X</button>
</div>
@endif

<h1>Blogs </h1>

<form method="GET" action="{{ route('blogs.show') }}">
     <div class="row g-2 py-3 px-4 align-items-center">

          <div class="col-sm-12 col-md-6 col-lg-5">
               <input class="form-control"
                    type="search"
                    name="q"
                    value="{{ request('q') }}"
                    placeholder="Search title, description, or body..."
                    aria-label="Search" />
          </div>

          <div class="col-sm-12 col-md-6 col-lg-3">
               <select class="form-select" aria-label="Filter by Author" name="author">
                    <option value="" @selected(request('author')===null || request('author')==='' )>
                         All Authors
                    </option>
                    @foreach($users as $user)
                    <option value="{{ $user->id }}" @selected((string) request('author')===(string) $user->id)>
                         {{ $user->name }}
                    </option>
                    @endforeach
               </select>
          </div>

          <div class="col-sm-12 col-md-6 col-lg-2">
               <select class="form-select" aria-label="Filter by Category" name="category">
                    <option value="" @selected(request('category')===null || request('category')==='' )>
                         All Categories
                    </option>
                    @foreach($categories as $category)
                    <option value="{{ $category->id }}" @selected((string) request('category')===(string) $category->id)>
                         {{ $category->display_name ?? $category->name }}
                    </option>
                    @endforeach
               </select>
          </div>

          <div class="col-sm-12 col-md-3 col-lg-2 px-1 py-2">
               <div class="d-flex justify-content-center align-items-center gap-2 h-100">
                    <button type="submit" class="btn btn-danger form-button shadow-sm rounded-2">
                         Filter
                    </button>
                    <a href="{{ route('blogs.show') }}" class="btn btn-outline-secondary form-button shadow-sm rounded-2">
                         Reset
                    </a>
               </div>
          </div>
</form>


</form>



<div class="row">
     @forelse($Blogs as $blog)
     <div class="col-md-6 col-lg-4 g-3">
          <div class="card h-100">
               <div class="card-body d-flex flex-column">
                    @if($blog->category)
                    <span class="badge rounded-pill fw-medium px-3 py-2 align-self-start mb-2"
                         style="background-color: #eeedfe; color: #4c469c;">
                         {{ $blog->category->display_name }}
                    </span>
                    @endif

                    <h5 class="card-title">
                         <a href="{{ route('blog.details.show', $blog->id) }}" class="text-decoration-none text-dark stretched-link">
                              {{ $blog->title }}
                         </a>
                    </h5>

                    <p class="card-text">{{ $blog->description }}</p>

                    <h6 class="card-subtitle mb-2 text-body-secondary">
                         {{ $blog->User?->name ?? 'Unknown User' }} · {{ $blog->created_at->format('M d') }}
                    </h6>

                    <div class="text-end mt-auto">
                         <a href="{{ route('blog.edit.show', $blog->id) }}" class="card-link position-relative z-2">Edit</a>
                         <button type="button" class="card-link btn btn-link text-danger position-relative z-2" data-bs-toggle="modal" data-bs-target="#deleteBlog{{ $blog->id }}">
                              Delete
                         </button>
                    </div>
               </div>
          </div>

          <x-delete
               modalId="deleteBlog{{ $blog->id }}"
               title="Delete blog?"
               :message="'Ang blog na '.$blog->title.' ay ililipat na sa Trash. Puwede pa itong i-restore.'"
               :action="route('blogs.delete', $blog->id)"
               buttonText="Delete" />
     </div>
     @empty
     <div class="col-12">
          <p>No blogs found.</p>
     </div>
     @endforelse

     <div class="d-flex justify-content-center mt-4">{{$Blogs->links() }}</div>

     <!-- <div class = "bg-danger col-md-4 col-lg-6 col-sm-3"> div2</div>
          <div class = "bg-warning col-md-4 col-lg-6 col-sm-3"> div3</div> -->
</div>
@endsection
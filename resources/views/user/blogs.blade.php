@extends('template.main')

@section('title', "MyBlog: Blogs")

@section('content')
     @if(session('success'))
          <div class="alert alert-success alert-dismissible fade show" role="alert"> {{session('success') }}
               <button type="button" data-bs-dismiss="alert" style="float:right; border: none; background: none; font-size: 20px;">X</button>
          </div>
     @endif

     <h1>Blogs </h1>

     <div class = "row"> 
          @forelse($Blogs as $blog)
               <div class="col-md-6 col-lg-4 g-3">
                    <div class="card h-100">
                         <div class="card-body d-flex flex-column">
                              @if($blog->category)
                                   <span class="badge bg-danger-subtle text-danger-emphasis align-self-start mb-2">
                                        {{ $blog->category->name }}
                                   </span>
                              @endif

                              {{-- 1. stretched-link makes the whole .card clickable --}}
                              <h5 class="card-title">
                                   <a href="{{ route('blog.details.show', $blog->id) }}" class="text-decoration-none text-dark stretched-link">
                                        {{ $blog->title }}
                                   </a>
                              </h5>

                              <p class="card-text">{{ $blog->description }}</p>

                              <h6 class="card-subtitle mb-2 text-body-secondary">
                                   {{ $blog->User?->name ?? 'Unknown User' }} · {{ $blog->created_at->format('M d') }}
                              </h6>

                              {{-- 2. position-relative z-2 keeps Edit & Delete clickable above stretched-link --}}
                              <div class="text-end mt-auto">
                                   <a href="#" class="card-link position-relative z-2">Edit</a>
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
                         buttonText="Delete"/>
                    </div>
          @empty
               <div class="col-12">
                    <p>No blogs found.</p>
               </div>
          @endforelse

          <!-- <div class = "bg-danger col-md-4 col-lg-6 col-sm-3"> div2</div>
          <div class = "bg-warning col-md-4 col-lg-6 col-sm-3"> div3</div> -->
     </div>
@endsection
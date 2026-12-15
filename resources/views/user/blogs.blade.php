@extends('template.main')

@section('title', "MyBlog: Blogs")

@section('content')
     <h1>Blogs </h1>

     <div class = "row"> 
          @forelse($Blogs as $blog)
               <div class="col-md-6 col-lg-4">
                    <div class="card h-100">
                         <div class="card-body">
                              @if($blog->category)
                                   <span class="badge bg-danger-subtle text-danger-emphasis align-self-start mb-2">
                                        {{ $blog->category->name }}
                                   </span>
                              @endif
                              <h5 class="card-title"> {{ $blog->title }}</h5>
                              <p class="card-text"> {{ $blog->description }}</p>
                              <h6 class="card-subtitle mb-2 text-body-secondary"> 
                                   {{ $blog->User?->name ?? 'Unknown User' }} · {{ $blog->created_at->format('M d') }}
                              </h6>
                              <div class="text-end">
                                   <a href="#" class="card-link">Edit</a>
                                   <button type="button" class="card-link btn btn-link text-danger" data-bs-toggle="modal" data-bs-target="#deleteBlog{{ $blog->id }}"> Delete</button>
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
@extends('template.main')

@section('title', "MyBlog: Blogs")

@section('content')
     <h1>Blogs </h1>

     <div class = "row"> 
          <div class = "col-md-12 col-lg-12 col-sm-12"> 
               <table class="table">
                    <thead>
                         <tr>
                              <th scope="col">Title</th>
                              <th scope="col">Description</th>
                              <th scope="col">Author</th>
                              <th scope="col">Created</th>
                         </tr>
                    </thead>
                    <tbody>
                         @forelse($Blogs as $blog)
                         <tr>
                              <th>
                                   <a href="{{route('blog.details.show', $blog->id)}}"> {{$blog->title}}  </a>
                              </th> 
                              <td>{{$blog->description}}</td>
                              <td>{{$blog->user->name}}</td>
                              <td>{{$blog->created_at->format('F jS')}}</td>
                         </tr>
                         @empty
                         @endforelse
                    </tbody>
               </table>
          </div>

          <!-- <div class = "bg-danger col-md-4 col-lg-6 col-sm-3"> div2</div>
          <div class = "bg-warning col-md-4 col-lg-6 col-sm-3"> div3</div> -->
     </div>
@endsection
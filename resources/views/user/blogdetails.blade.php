@extends('template.main')

@section('title', "MyBlog: " . $Blogs->title)

@section('content')
     <div class="col-12 col-md-8 col-lg-6 mb-2">
          <a href="{{ url()->previous() }}" class="d-inline-block mb-3 text-decoration-none">
               <i class="bi bi-chevron-left fs-2"></i>
          </a>
          
          <div style="width: 50rem; max-width: 200%;">
               <div class="card">
                    <div class="card-body">
                         <h1 class="card-title">{{$Blogs->title}}</h1>
                         <h6 class="card-subtitle mb-2 text-body-secondary">Card subtitle</h6>
                         <p class="card-text">heh</p>
                         <a href="#" class="card-link">Card link</a>
                         <a href="#" class="card-link">Another link</a>
                    </div>
               </div>
          </div>
     </div>
@endsection
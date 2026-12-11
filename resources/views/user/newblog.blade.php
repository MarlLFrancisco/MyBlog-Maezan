@extends('template.main')

@section('title', "MyBlog: New Blog")

@section('content')
     <h1>Create Blog </h1>

     <div class = "row"> 
          <div class = "col-md-12 col-lg-12 col-sm-12"> 
               <form method="POST" action="{{route('newblog.submit')}}">
                    @csrf
                    
                    <div class="form-group mt-3 mb-3">
                         <label for="lAuthor"> Author </label>
                         <select class="form-select border-dark border-3" name="input_author" aria-label="Default select example">
                              <option value="" disabled selected style="color:gray">Choose Author...</option>
                              @foreach($Users as $user)
                                   <option value="{{$user->id}}">
                                        {{$user->name}}
                                   </option>
                              @endforeach
                         </select>
                    </div>

                    <div class="form-group mt-3 mb-3">
                         <label for="lTitle"> Title </label>
                         <input type="text" name="input_title" class="form-control border-dark border-3" id="inputTitle">
                    </div>

                    <div class="form-group mt-3 mb-3">
                         <label for="lDescription"> Description </label>
                         <input type="text" name="input_description" class="form-control border-dark border-3" id="inputDescription">
                    </div>

                    <div class="form-group mt-3 mb-3">
                         <label for="lBody"> Body </label>
                         <textarea class="form-control border-dark border-3" name="input_body" id="inputBody" rows="5" placeholder="Type body here..."></textarea>
                    </div>
                    <div class="form-group mt-3 mb-3">
                         <button type="submit" class="btn btn-danger border-dark border-3"> Publish </button>
                    </div>
               </form>
          </div>

          <!-- <div class = "bg-danger col-md-4 col-lg-6 col-sm-3"> div2</div>
          <div class = "bg-warning col-md-4 col-lg-6 col-sm-3"> div3</div> -->
     </div>
@endsection
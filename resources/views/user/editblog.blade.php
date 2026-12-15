@extends('template.main')

@section('title', "MyBlog: Edit Blog")

@section('content')
<h1>Edit Blog</h1>

@if ($errors->any())
<div class="alert alert-danger">
     <ul class="mb-0">
          @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
          @endforeach
     </ul>
</div>
@endif

<div class="row">
     <div class="col-md-12 col-lg-12 col-sm-12">
          <form method="POST" action="{{ route('blog.update', ['id' => $blog->blogs_id]) }}">
               @csrf
               @method('PUT')

               <div class="form-group mt-3 mb-3">
                    <label for="lAuthor">Author</label><span class="text-danger">*</span>
                    <select id="lAuthor" class="form-select" name="input_author" aria-label="Default select example" required>
                         <option value="" disabled style="color:gray">Choose Author...</option>
                         @foreach($Users as $user)
                         <option value="{{ $user->id }}" @selected((string) old('input_author', $blog->user_id) === (string) $user->id)>
                              {{ $user->name }}
                         </option>
                         @endforeach
                    </select>
               </div>

               <div class="form-group mt-3 mb-3">
                    <label for="Category">Category</label>
                    <select id="Category" class="form-select" name="input_cat" aria-label="Default select example">
                         <option value="">No Category</option>
                         @foreach($Categories as $category)
                         <option value="{{ $category->id }}" @selected((string) old('input_cat', $blog->category_id) === (string) $category->id)>
                              {{ $category->display_name ?? $category->name }}
                         </option>
                         @endforeach
                    </select>
               </div>

               <div class="form-group mt-3 mb-3">
                    <label for="lTitle">Title</label><span class="text-danger">*</span>
                    <input type="text" name="input_title" value="{{ old('input_title', $blog->title) }}" class="form-control" id="inputTitle" required>
               </div>

               <div class="form-group mt-3 mb-3">
                    <label for="lDescription">Description</label>
                    <input type="text" name="input_description" value="{{ old('input_description', $blog->description) }}" class="form-control" id="inputDescription">
               </div>

               <div class="form-group mt-3 mb-3">
                    <label for="lBody">Body</label><span class="text-danger">*</span>
                    <textarea name="input_body" class="form-control" id="lBody" rows="6" required>{{ old('input_body', $blog->body) }}</textarea>
               </div>

               <div class="form-group mt-3 mb-3">
                    <button type="submit" class="btn btn-primary">Update</button>
                    <a href="{{ route('blog.details.show', ['id' => $blog->blogs_id]) }}" class="btn btn-secondary">Cancel</a>
               </div>
          </form>
     </div>
</div>
@endsection

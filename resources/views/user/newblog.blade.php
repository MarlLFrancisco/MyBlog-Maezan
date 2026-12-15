@extends('template.main')

@section('title', "MyBlog: New Blog")

@section('content')
<h1>Create Blog </h1>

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
          <form method="POST" action="{{route('newblog.submit')}}">
               @csrf

               <div class="mb-3">
                    <label for="input_author" class="form-label">Author</label>
                    <select name="input_author" id="input_author" class="form-select" required>
                         @foreach ($Users ?? [] as $user)
                         <option value="{{ $user->id }}"
                              @selected((string) old('input_author', $blog->user_id) === (string) $user->id)>
                              {{ $user->name }}
                         </option>
                         @endforeach
                    </select>
               </div>

               <div class="form-group mt-3 mb-3">
                    <div class="mb-3">
                         <label for="input_cat" class="form-label">Category</label>
                         <select name="input_cat" id="input_cat" class="form-select">
                              <option value="">No Category</option>
                              @foreach ($Categories ?? [] as $category)
                              <option value="{{ $category->id }}"
                                   @selected((string) old('input_cat', $blog->category_id) === (string) $category->id)>
                                   {{ $category->display_name ?? $category->name }}
                              </option>
                              @endforeach
                         </select>
                    </div>

                    <div class="form-group mt-3 mb-3">
                         <label for="lTitle">Title</label><span class="text-danger">*</span>
                         <input type="text" name="input_title" value="{{ old('input_title') }}" class="form-control" id="inputTitle" required>
                    </div>

                    <div class="form-group mt-3 mb-3">
                         <label for="lDescription">Description</label>
                         <input type="text" name="input_description" value="{{ old('input_description') }}" class="form-control" id="inputDescription">
                    </div>
                    <div class="mb-4 mt-3">
                         <label class="form-label d-block">Tags</label>
                         <div class="d-flex flex-wrap gap-3">
                              @foreach ($tags ?? [] as $tag)
                              @php $label = ltrim($tag->name, '#'); @endphp
                              <div class="form-check">
                                   <input class="form-check-input"
                                        type="checkbox"
                                        name="tags[]"
                                        id="tag_{{ $tag->id }}"
                                        value="{{ $tag->id }}"
                                        @checked(in_array((int) $tag->id, $selectedTagIds ?? [], true))>
                                   <label class="form-check-label" for="tag_{{ $tag->id }}">
                                        #{{ $label }}
                                   </label>
                              </div>
                              @endforeach
                         </div>
                         @error('tags.*')
                         <div class="text-danger small mt-1">{{ $message }}</div>
                         @enderror
                    </div>
                    <div class="form-group mt-3 mb-3">
                         <label for="lBody">Body</label><span class="text-danger">*</span>
                         <textarea name="input_body" id="inputBody" class="form-control" rows="5" required>{{ old('input_body') }}</textarea>
                    </div>
                    <div class="form-group mt-3 mb-3">
                         <button type="submit" class="btn btn-danger"> Publish </button>
                    </div>
          </form>
     </div>

     <!-- <div class = "bg-danger col-md-4 col-lg-6 col-sm-3"> div2</div>
          <div class = "bg-warning col-md-4 col-lg-6 col-sm-3"> div3</div> -->
</div>
@endsection
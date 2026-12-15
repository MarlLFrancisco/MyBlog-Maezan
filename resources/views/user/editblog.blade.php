@extends('template.main')

@section('title', 'Edit Blog')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">Edit Blog</h2>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('blog.update', $blog->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="input_author" class="form-label">Author</label>
            <select name="input_author" id="input_author" class="form-select" required>
                @foreach ($users ?? [] as $user)
                    <option value="{{ $user->id }}"
                        {{ (string) old('input_author', $blog->user_id) === (string) $user->id ? 'selected' : '' }}>
                        {{ $user->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="input_cat" class="form-label">Category</label>
            <select name="input_cat" id="input_cat" class="form-select">
                <option value="">-- Select Category --</option>
                @foreach ($categories ?? [] as $category)
                    <option value="{{ $category->id }}"
                        {{ (string) old('input_cat', $blog->category_id) === (string) $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="input_title" class="form-label">Title</label>
            <input type="text"
                   name="input_title"
                   id="input_title"
                   class="form-control"
                   value="{{ old('input_title', $blog->title) }}"
                   required>
        </div>

        <div class="mb-3">
            <label for="input_description" class="form-label">Description</label>
            <input type="text"
                   name="input_description"
                   id="input_description"
                   class="form-control"
                   value="{{ old('input_description', $blog->description) }}">
        </div>

        <div class="mb-3">
            <label for="input_body" class="form-label">Body</label>
            <textarea name="input_body"
                      id="input_body"
                      rows="6"
                      class="form-control"
                      required>{{ old('input_body', $blog->body) }}</textarea>
        </div>

        @php
            $selectedTagIds = collect(old('tags', $blog->tags->pluck('id')->all()))
                ->map(fn ($id) => (int) $id)
                ->all();
        @endphp

        <div class="mb-4">
            <label class="form-label d-block">Tags</label>
            <div class="d-flex flex-wrap gap-3">
                @foreach ($tags ?? [] as $tag)
                    <div class="form-check">
                        <input class="form-check-input"
                               type="checkbox"
                               name="tags[]"
                               id="tag_{{ $tag->id }}"
                               value="{{ $tag->id }}"
                               {{ in_array((int) $tag->id, $selectedTagIds, true) ? 'checked' : '' }}>
                        <label class="form-check-label" for="tag_{{ $tag->id }}">
                            {{ $tag->name }}
                        </label>
                    </div>
                @endforeach
            </div>
        </div>

        <button type="submit" class="btn btn-primary">Update Blog</button>
    </form>
</div>
@endsection

@extends('template.main')

@php
    $isEdit = isset($user);
@endphp

@section('title', $isEdit ? 'MyBlog: Edit user' : 'MyBlog: Add user')

@section('content')
<div class="container py-4">
    <div class="row">
          <div class="col-12 col-md-8 col-lg-6">
               <h1 class="h3 fw-bold mb-4">{{ $isEdit ? 'Edit user' : 'Add user' }}</h1>

               <form action="{{ $isEdit ? route('user.update', $user->id) : route('user.submit') }}" method="POST">
               @csrf
               
               @if ($isEdit)
                    @method('PUT')
               @endif

               <div class="mb-3">
                    <label for="name" class="form-label text-muted small">Name<span class="text-danger">*</span></label>
                    <input
                        type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror"
                        value="{{ old('name', $user->name ?? '') }}">

                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
               </div>

               <div class="mb-3">
                    <label for="email" class="form-label text-muted small">Email<span class="text-danger">*</span></label>
                    <input
                        type="email" id="email" name="email" class="form-control @error('email') is-invalid @enderror"
                        value="{{ old('email', $user->email ?? '') }}" >

                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
               </div>

 
               <div class="mb-4">
                    <label for="status_id" class="form-label text-muted small">Status</label>

                    <select id="status_id" name="status_id" class="form-select @error('status_id') is-invalid @enderror">
                         <option value="">No status</option>
                         
                         @foreach ($statuses as $status)
                              <option value="{{ $status->id }}" @selected(old('status_id', $user->status_id ?? '') == $status->id)>
                                   {{ $status->display_name }}
                              </option>
                         @endforeach
                    </select>

                    @error('status_id')
                         <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
               </div>

                <div class="d-flex align-items-center gap-3">
                    <button type="submit" class="btn btn-dark px-4">
                        {{ $isEdit ? 'Save changes' : 'Save user' }}
                    </button>
                    <a href="{{ route('users.show') }}" class="text-muted text-decoration-none">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
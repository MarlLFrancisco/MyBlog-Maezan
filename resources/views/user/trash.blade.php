@extends('template.main')

@section('title', "MyBlog: Trash")

@section('content')
     <div class="container">
          @if(session('success'))
               <div class="alert alert-success alert-dismissible fade show" role="alert">{{session('success') }}
                    <button type="button" data-bs-dismiss="alert" style="float: right; border: none; background: none; font-size: 20px;">X</button>
               </div>
          @endif

          <h2 class="mt-5">Trash</h2>

          <h5 class="mt-5">Users</h5>
          @forelse($deletedUsers as $deletedUser)
          <div class="border-bottom py-3 d-flex justify-content-between">
               <div>
                    {{$deletedUser->name}}
                    <small class="text-muted"> - deleted {{$deletedUser->deleted_at->diffForHumans()}}</small>
               </div>
               <div>
                    <a href="{{ route('trash.restoreUser', $deletedUser->id) }}" class="text-success me-3">Restore</a>
                    <button type="button" class="btn btn-link text-danger" data-bs-toggle="modal" data-bs-target="#deleteUserForeverModal{{$deletedUser->id}}">
                         Delete Forever
                    </button>
               </div>
          </div>
          <x-delete
               modalId="deleteUserForeverModal{{ $deletedUser->id }}"
               title="Delete permanently?"
               :message="'Si '.$deletedUser->name.' ay buburahin na permanently. Hindi na ito puwede pang i-restore.'"
               :action="route('trash.forceDeleteUser', $deletedUser->id)"
               buttonText="Delete Forever"/>
          @empty

          <p class="text-muted">No deleted users found.</p>
          @endforelse

          <h5 class="mt-5">Blogs</h5>
          @forelse($deletedBlogs as $deletedBlog)
          <div class="border-bottom py-3 d-flex justify-content-between">
               <div>
                    {{ $deletedBlog->title }}
                    <small class="text-muted"> - by {{$deletedBlog->User?->name??'Unknown User' }} - deleted {{ $deletedBlog->deleted_at->diffForHumans() }}</small>
               </div>
               <div>
                    <a href="{{ route('trash.restoreBlog', $deletedBlog->blogs_id) }}" class="text-success me-3">Restore</a>
                    <button type="button" class="btn btn-link text-danger" data-bs-toggle="modal" data-bs-target="#deleteBlogForeverModal{{ $deletedBlog->blogs_id }}">
                         Delete Forever
                    </button>
               </div>
          </div>
          <x-delete
               modalId="deleteBlogForeverModal{{ $deletedBlog->blogs_id }}"
               title="Delete permanently?"
               :message="'Ang blog na '.$deletedBlog->title.' ni '.($deletedBlog->User?->name ?? 'Unknown User').' ay buburahin na permanently. Hindi na ito puwede pang i-restore.'"
               :action="route('trash.forceDeleteBlog', $deletedBlog->blogs_id)"
               buttonText="Delete Forever"/>
          @empty

          <p class="text-muted">No deleted blogs found.</p>
          @endforelse
     </div>
@endsection

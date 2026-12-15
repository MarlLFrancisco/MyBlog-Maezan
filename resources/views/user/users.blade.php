@extends('template.main')
@section('title', "MyBlog: Users")

@section('content')
@if(session('success'))
     <div class="alert alert-success alert-dismissible fade show" role="alert"> {{session('success') }}
          <button type="button" data-bs-dismiss="alert" style="float:right; border: none; background: none; font-size: 20px;">X</button>
     </div>
@endif

<div class="row py-2 px-4">

     <div class="col-sm-11 col-md-11 col-lg-11 px-5">
          <h1>Users</h1>
     </div>

     <div class="col-sm-1 col-md-1 col-lg-1 px-1 py-2">
          <div class="d-flex justify-content-center align-items-center h-100">
               <a href="{{ route('user.create.show') }}" class="btn btn-danger form-button shadow-sm rounded-2"> Add User </a>
          </div>
     </div>
</div>


<div class="row py-2 px-4">
     <div class="col-sm-12 col-md-12 col-lg-12 px-5">
          @if (session('message'))
          <div class="alert alert-success">
               {{ session('message') }}
          </div>
          @endif
     </div>
</div>


     <form method="GET" action="{{route('users.show')}}">
          @csrf
          <div class="row py-3 px-4">
               <div class="col-sm-6 col-md-7 col-lg-7">
                    <div class="col-form-label d-flex justify-content-center">
                         <input class="form-control me-2" type="search" name="q" value="{{ request('q') }}" placeholder="Search name or email..." aria-label="Search" />
                    </div>
               </div>

               <div class="col-sm-12 col-md-3 col-lg-3 ">
                    <div class="col-form-label justify-content-center">
                         <select class="form-select" aria-label="Default select example" name="status">
                              <option value="" {{ request('status') === null || request('status') === '' ? 'selected' : '' }} disabled>--Select Status--</option>
                              @foreach($status as $statuses)
                              <option value="{{ $statuses->id }}" {{ (string) request('status') === (string) $statuses->id ? 'selected' : '' }}>{{ $statuses->name }}</option>
                              @endforeach
                         </select>
                    </div>
               </div>

               <div class="col-sm-6 col-md-1 col-lg-1 px-1 py-2">
                    <div class="d-flex justify-content-center align-items-center h-100">
                         <button type="Submit" class="btn btn-danger form-button shadow-sm rounded-2"> Filter </button>
                    </div>
               </div>

               <div class="col-sm-6 col-md-1 col-lg-1 px-1 py-2">
                    <div class="d-flex justify-content-center align-items-center h-100">
                         <a href="{{ route('users.show') }}" class="btn form-button shadow-sm rounded-2"> Reset </a>
                    </div>
               </div>
          </div>
     </form>

     <div class=" row py-3 px-4">
          <div class="col-sm-12 col-md-12 col-lg-12 py-3 px-3 shadow-sm rounded-2">

          <table class="table mt-3">
               <thead>
                    <tr>
                         <th scope="col">Name</th>
                         <th scope="col">Email</th>
                         <th scope="col">Status</th>
                         <th scope="col">Blogs</th>
                         <th scope="col"></th>
                    </tr>
               </thead>
               <tbody>
                    @forelse($Users as $user)
                    <tr>
                         <th>{{ $user->name }}</th>
                         <td>{{ $user->email }}</td>
                         <td>{{ $user->status?->display_name ?? $user->status?->name ?? 'No Status' }}</td>
                         <td>
                              <span class="badge rounded-pill bg-danger-subtle text-danger-emphasis px-3 py-2">
                                   {{ $user->blog_count }} {{ Str::plural('post', $user->blog_count) }}
                              </span>
                         </td>
                         <td class="text-end">
                              <a href="{{ route('user.edit.show', $user->id) }}" class="btn btn-link text-primary"> Edit </a>
                         </td>
                         <td class="text-end">
                              <button type="button" class="btn btn-link text-danger" data-bs-toggle="modal" data-bs-target="#deleteUser{{ $user->id }}"> Delete </button>

                                   <x-delete
                                        modalId="deleteUser{{ $user->id }}"
                                        title="Delete user?"
                                        :message="'Si '.$user->name.' ay ililipat na sa Trash. Puwede pa itong i-restore.'"
                                        :action="route('users.delete', $user->id)"
                                        buttonText="Delete" />
                              </td>
                         </tr>
                         @empty
                         <tr>
                              <td colspan="6" class="text-center">No users found.</td>
                         </tr>
                         @endforelse
                    </tbody>
               </table>
          </div>
     </div>
@endsection
@extends('template.main')

@section('title', "MyBlog: Users")

@section('content')
     <h1>Users </h1>

     <!-- per row -->
     <div class = "row"> 
          <!-- this gives margin space -->
          <div class = "col-md-12 col-lg-12 col-sm-12"> 

               @if (session('success'))
                    <div class="alert alert-success border-3" role="alert">
                         {{ session('success') }}
                    </div>
               @endif

               <form method="POST" action="{{route('users.submit')}}" class="row g-3 align-items-end">
                    @csrf

                    <div class="form-group col-sm-12 col-md-5 col-lg-5 col-form-label">
                         <label for="lName"> Name </label>
                         <input type="text" name="input_name" id="inputName" class="form-control border-dark border-3">
                    </div>

                    <div class="form-group col-sm-12 col-md-5 col-lg-5 col-form-label">
                         <label for="lEMail"> Email </label>
                         <input type="text" name="e_mail" id="inputEmail" class="form-control border-dark border-3">
                    </div>

                    <div class="form-group col-sm-12 col-md-2 col-lg-2 col-form-label d-flex justify-content-center">
                         <button type="submit" class="btn btn-danger border-dark border-3"> Save User </button>
                    </div>
               </form>

               <table class="table mt-3">
                    <thead>
                         <tr>
                              <th scope="col">Name</th>
                              <th scope="col">Email</th>
                              <th scope="col">Blogs</th>
                         </tr>
                    </thead>
                    <tbody>
                         @forelse($Users as $user)
                              <tr>
                                   <th>{{$user->name}}</th>
                                   <td>{{$user->email}}</td>
                                   <td>
                                        <span class="badge rounded-pill bg-danger-subtle text-danger-emphasis px-3 py-2">
                                             {{ $user->blog_count }} {{ Str::plural('post', $user->blog_count) }}
                                        </span>
                                   </td>
                                   <!-- PARA SA DELETE BUTTON TO TE, AYUSIN MO NALANG TO YOUR LIKING AND FORMATTING PERO ITO YUN
                                   <td class="text-end">
                                        <button type="button" class="btn btn-link text-danger" data-bs-toggle="modal" data-bs-target="#deleteUser{{ $user->id }}"> Delete </button>

                                        <x-delete
                                             modalId="deleteUser{{ $user->id }}"
                                             title="Delete user?"
                                             :message="'Si '.$user->name.' ay ililipat na sa Trash. Puwede pa itong i-restore.'"
                                             :action="route('users.delete', $user->id)"
                                             buttonText="Delete"/>
                                   </td>
                                   -->

                              </tr>
                         @empty
                              <tr>
                                   <td colspan="3">No users found.</td>
                              </tr>
                         @endforelse
                    </tbody>
               </table>
          </div>
     </div>
@endsection
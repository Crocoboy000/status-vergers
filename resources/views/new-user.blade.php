@extends('layouts.user_type.auth')

@section('content')

  <section class="min-vh-100 mb-8">
    <div class="page-header align-items-start min-vh-50 pt-5 pb-11 m-3 border-radius-lg" style="background-image: url('../assets/img/illustrations/bg.jpg');">
      <span class="mask bg-gradient-white opacity-6"></span>
      <div class="container">
        <div class="row justify-content-center">
          <div class="col-lg-5 text-center mx-auto">
            <h1 class="text-white mb-2 mt-5">Welcome</h1>
          </div>
        </div>
      </div>
    </div>
    <div class="container">
      <div class="row mt-lg-n10 mt-md-n11 mt-n10">
        <div class="col-xl-4 col-lg-5 col-md-7 mx-auto">
          <div class="card z-index-0">
            <div class="card-header text-center pt-4">
              <h5 class="text-warning text-gradient">Create New User</h5>
            </div>
            <div class="card-body">
<form role="form text-left" method="POST" action="/register">
    @csrf
    <div class="mb-3">
      Name
        <input type="text" name="name" class="form-control" placeholder="Name" required>
        @error('name') <p class="text-danger text-xs mt-2">{{ $message }}</p> @enderror
    </div>
    <div class="mb-3">
      Email
        <input type="email" name="email" class="form-control" placeholder="Email" required>
        @error('email') <p class="text-danger text-xs mt-2">{{ $message }}</p> @enderror
    </div>
    <div class="mb-3">
      Password
        <input type="password" name="password" class="form-control" placeholder="Password" required>
        @error('password') <p class="text-danger text-xs mt-2">{{ $message }}</p> @enderror
    </div>
    <div class="text-center">
        <button type="submit" class="btn bg-gradient-warning w-100 my-4 mb-2">Sign up</button>
    </div>
  </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

@endsection


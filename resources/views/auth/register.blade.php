
@extends('web.layouts.app')


@section('main-content')
<!-- ============ PAGE HEADER ============ -->
<section class="page-header py-4">
  <div class="container">
    <h1 class="h3 fw-bold mb-1">Create Account</h1>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0 small"><li class="breadcrumb-item"><a href="index.html">Home</a></li><li class="breadcrumb-item active">Register</li></ol>
    </nav>
  </div>
</section>

<section class="py-5">
  <div class="container">
    <div class="auth-card p-4 p-md-5">
      <h1 class="h4 fw-bold text-center mb-1">Create an account</h1>
      <p class="text-muted text-center small mb-4">It only takes a minute</p>


        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif


      <form class="row g-3" id="" method="POST" action="{{ route('register') }}" >
        @csrf
        <div class="col-md-12">
          <label class="form-label">Name</label>
          <input type="text" class="form-control" name="name" required>
          <div class="invalid-feedback">Required field.</div>
            @error('name')
                <strong>{{ $message }}</strong>
            @enderror

        </div>
        <div class="col-12">
          <label class="form-label">Email address</label>
          <input type="email" class="form-control" name="email" required>
          <div class="invalid-feedback">Please enter a valid email.</div>
          
            @error('email')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>
        <div class="col-12">
          <label class="form-label">Phone</label>
          <input type="tel" class="form-control" name="phone" required>
          <div class="invalid-feedback">Required field.</div>
            @error('phone')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>
        <div class="col-md-6">
          <label class="form-label">Password</label>
          <input type="password" name="password" class="form-control" id="regPass" minlength="8" required>
          <div class="invalid-feedback">At least 6 characters.</div>
            @error('password')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>
        <div class="col-md-6">
          <label class="form-label">Confirm Password</label>
          <input type="password" name="password_confirmation" class="form-control" id="regPass2" required>
          <div class="invalid-feedback">Passwords must match.</div>
        </div>
 
        <div class="col-12">
          <button class="btn btn-primary w-100 btn-lg" type="submit">Create Account</button>
        </div>
      </form>

      <p class="text-center small mt-4 mb-0">
        Already have an account? <a href="login.html">Login here</a>
      </p>
    </div>
  </div>
</section>
@endsection
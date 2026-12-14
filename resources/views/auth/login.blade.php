@extends('web.layouts.app')


@section('main-content')
<!-- ============ PAGE HEADER ============ -->
<section class="page-header py-4">
  <div class="container">
    <h1 class="h3 fw-bold mb-1">Login</h1>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0 small"><li class="breadcrumb-item"><a href="index.html">Home</a></li><li class="breadcrumb-item active">Login</li></ol>
    </nav>
  </div>
</section>

<section class="py-5">
  <div class="container">
    <div class="auth-card p-4 p-md-5">
      <h1 class="h4 fw-bold text-center mb-1">Welcome back</h1>
      <p class="text-muted text-center small mb-4">Login to your ShopMate account</p>

      <form class="row g-3" action="{{ route('login') }}" method="post">
        @csrf

        <div class="col-12">
          <label class="form-label">Email address</label>
          <div class="input-group">
            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
            <input type="email" name="email" class="form-control" placeholder="you@example.com" required>
          </div>
        </div>
        <div class="col-12">
          <label class="form-label">Password</label>
          <div class="input-group">
            <span class="input-group-text"><i class="bi bi-lock"></i></span>
            <input type="password" class="form-control" name="password" id="loginPass" placeholder="••••••••" required>
            <button class="btn btn-outline-secondary" type="button"
                    onclick="const p=document.getElementById('loginPass'); p.type = p.type==='password'?'text':'password';">
              <i class="bi bi-eye"></i>
            </button>
          </div>
        </div>
        <div class="col-12 d-flex justify-content-between align-items-center">
          <div class="form-check">
            <input class="form-check-input" type="checkbox" id="remember">
            <label class="form-check-label small" for="remember">Remember me</label>
          </div>
          <a href="#" class="small">Forgot password?</a>
        </div>
        <div class="col-12">
          <button class="btn btn-primary w-100 btn-lg">Login</button>
        </div>
      </form>

      <div class="text-center my-3 text-muted small">or continue with</div>
      <div class="d-grid gap-2">
        <button class="btn btn-outline-secondary"><i class="bi bi-google me-2"></i>Google</button>
        <button class="btn btn-outline-secondary"><i class="bi bi-facebook me-2"></i>Facebook</button>
      </div>

      <p class="text-center small mt-4 mb-0">
        Don't have an account? <a href="{{ route('register') }}">Create one</a>
      </p>
    </div>
  </div>
</section>
@endsection
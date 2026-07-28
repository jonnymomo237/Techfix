@extends('layouts.guest')
@section('title','Login')
@section('content')
<h4 class="fw-bold mb-1 text-center" style="color:#0E2A3B">Welcome Back</h4>
<p class="text-center text-muted small mb-4">Sign in to your TechFix account</p>

@if($errors->any())
<div class="alert alert-danger py-2">
  @foreach($errors->all() as $e)<div><i class="bi bi-exclamation-circle me-1"></i>{{ $e }}</div>@endforeach
</div>
@endif

<form action="{{ route('login') }}" method="POST">
  @csrf
  <div class="mb-3">
    <label class="form-label fw-semibold small">Email Address</label>
    <div class="input-group">
      <span class="input-group-text"><i class="bi bi-envelope-fill text-muted"></i></span>
      <input type="email" name="email" class="form-control" placeholder="you@example.com"
             value="{{ old('email') }}" required autofocus>
    </div>
  </div>
  <div class="mb-4">
    <label class="form-label fw-semibold small">Password</label>
    <div class="input-group">
      <span class="input-group-text"><i class="bi bi-lock-fill text-muted"></i></span>
      <input type="password" name="password" id="password" class="form-control" placeholder="••••••••" required>
      <button type="button" class="btn btn-outline-secondary pw-toggle-btn" onclick="togglePwd()" aria-label="Show password">
        <i class="bi bi-eye" id="eyeIcon"></i>
      </button>
    </div>
  </div>
  <div class="d-flex justify-content-between align-items-center mb-4">
    <div class="form-check">
      <input type="checkbox" name="remember" class="form-check-input" id="remember">
      <label class="form-check-label small" for="remember">Remember me</label>
    </div>
  </div>
  <button type="submit" class="btn btn-primary w-100 fw-semibold py-2">
    <i class="bi bi-box-arrow-in-right me-1"></i> Sign In
  </button>
</form>

<hr class="my-4">
<div class="text-center">
  <span class="text-muted small">Don't have an account? </span>
  <a href="{{ route('register') }}" class="fw-semibold" style="color:#06BBCC">Create one</a>
</div>

<script>
function togglePwd() {
  const p = document.getElementById('password');
  const e = document.getElementById('eyeIcon');
  if (p.type === 'password') { p.type = 'text'; e.className = 'bi bi-eye-slash'; }
  else { p.type = 'password'; e.className = 'bi bi-eye'; }
}
</script>
@endsection

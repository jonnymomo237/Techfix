@extends('layouts.guest')
@section('title','Register')
@section('content')
<h4 class="fw-bold mb-1 text-center" style="color:#0E2A3B">Create Your Account</h4>
<p class="text-center text-muted small mb-4">Join TechFix as a client or technician</p>

@if($errors->any())
<div class="alert alert-danger py-2">
  @foreach($errors->all() as $e)<div><i class="bi bi-exclamation-circle me-1"></i>{{ $e }}</div>@endforeach
</div>
@endif

<form action="{{ route('register') }}" method="POST">
  @csrf
  {{-- Role selector --}}
  <div class="mb-4">
    <label class="form-label fw-semibold small">I am a...</label>
    <div class="row g-2">
      <div class="col-6">
        <input type="radio" class="btn-check" name="role" id="roleClient" value="client"
               {{ old('role','client')==='client' ? 'checked' : '' }}>
        <label class="btn btn-outline-secondary w-100 text-start p-3" for="roleClient">
          <i class="bi bi-person-fill d-block fs-4 mb-1"></i>
          <span class="fw-semibold">Client</span><br>
          <small class="text-muted">I need services</small>
        </label>
      </div>
      <div class="col-6">
        <input type="radio" class="btn-check" name="role" id="roleTech" value="technician"
               {{ old('role')==='technician' ? 'checked' : '' }}>
        <label class="btn btn-outline-secondary w-100 text-start p-3" for="roleTech">
          <i class="bi bi-wrench-adjustable-fill d-block fs-4 mb-1"></i>
          <span class="fw-semibold">Technician</span><br>
          <small class="text-muted">I provide services</small>
        </label>
      </div>
    </div>
  </div>

  <div class="row g-3 mb-3">
    <div class="col-6">
      <label class="form-label fw-semibold small">First Name</label>
      <input type="text" name="first_name" class="form-control" placeholder="Jordan"
             value="{{ old('first_name') }}" required>
    </div>
    <div class="col-6">
      <label class="form-label fw-semibold small">Last Name</label>
      <input type="text" name="last_name" class="form-control" placeholder="Dongmo"
             value="{{ old('last_name') }}" required>
    </div>
  </div>
  <div class="mb-3">
    <label class="form-label fw-semibold small">Email Address</label>
    <input type="email" name="email" class="form-control" placeholder="you@example.com"
           value="{{ old('email') }}" required>
  </div>
  <div class="row g-3 mb-3">
    <div class="col-6">
      <label class="form-label fw-semibold small">Phone</label>
      <input type="text" name="phone" class="form-control" placeholder="+237 6XX XXX XXX"
             value="{{ old('phone') }}" required>
    </div>
    <div class="col-6">
      <label class="form-label fw-semibold small">City</label>
      <select name="city" class="form-select" required>
        <option value="">Select city</option>
        @foreach(['Bafoussam','Dschang','Foumban','Mbouda','Bandjoun','Bafang','Kekem','Tonga','Douala','Yaoundé','Baham','Banka'] as $c)
          <option value="{{ $c }}" {{ old('city')===$c?'selected':'' }}>{{ $c }}</option>
        @endforeach
      </select>
    </div>
  </div>
  <div class="mb-3">
    <label class="form-label fw-semibold small">Password</label>
    <div class="input-group">
      <input id="password" type="password" name="password" class="form-control" placeholder="Minimum 8 characters" required>
      <button type="button" class="btn btn-outline-secondary toggle-password" data-target="#password" aria-label="Show password"><i class="bi bi-eye"></i></button>
    </div>
  </div>
  <div class="mb-4">
    <label class="form-label fw-semibold small">Confirm Password</label>
    <div class="input-group">
      <input id="password_confirmation" type="password" name="password_confirmation" class="form-control" placeholder="Repeat your password" required>
      <button type="button" class="btn btn-outline-secondary toggle-password" data-target="#password_confirmation" aria-label="Show password"><i class="bi bi-eye"></i></button>
    </div>
  </div>
  <button type="submit" class="btn btn-primary w-100 fw-semibold py-2">
    <i class="bi bi-person-plus-fill me-1"></i> Create Account
  </button>
</form>

<hr class="my-4">
<div class="text-center">
  <span class="text-muted small">Already have an account? </span>
  <a href="{{ route('login') }}" class="fw-semibold" style="color:#06BBCC">Sign in</a>
</div>
@endsection

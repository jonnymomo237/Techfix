@extends('admin.layouts.master')
@section('title','Settings')
@section('page-title','Platform Settings')
@section('content')
<div class="row g-3">
  <div class="col-md-6">
    <div class="card">
      <div class="card-header bg-white py-3"><h6 class="mb-0 fw-bold">Admin Account</h6></div>
      <div class="card-body">
        <form method="POST" action="{{ route('admin.settings.update') }}">
          @csrf
          <div class="mb-3">
            <label class="form-label small fw-semibold">Full Name</label>
            <input type="text" class="form-control" value="{{ auth()->user()->name }}" name="name">
          </div>
          <div class="mb-3">
            <label class="form-label small fw-semibold">Email</label>
            <input type="email" class="form-control" value="{{ auth()->user()->email }}" name="email">
          </div>
          <div class="mb-3">
            <label class="form-label small fw-semibold">Phone</label>
            <input type="text" class="form-control" value="{{ auth()->user()->phone }}" name="phone">
          </div>
          <button class="btn btn-primary btn-sm">Save Changes</button>
        </form>
      </div>
    </div>
  </div>
  <div class="col-md-6">
    <div class="card mb-3">
      <div class="card-header bg-white py-3"><h6 class="mb-0 fw-bold">Change Password</h6></div>
      <div class="card-body">
        <form method="POST" action="{{ route('password.update') }}">
          @csrf @method('PUT')
          <div class="mb-3">
            <label class="form-label small fw-semibold">Current Password</label>
            <div class="input-group">
              <input id="current_password" type="password" class="form-control" name="current_password">
              <button type="button" class="btn btn-outline-secondary toggle-password" data-target="#current_password" aria-label="Show password"><i class="bi bi-eye"></i></button>
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label small fw-semibold">New Password</label>
            <div class="input-group">
              <input id="new_password" type="password" class="form-control" name="password">
              <button type="button" class="btn btn-outline-secondary toggle-password" data-target="#new_password" aria-label="Show password"><i class="bi bi-eye"></i></button>
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label small fw-semibold">Confirm New Password</label>
            <div class="input-group">
              <input id="confirm_new_password" type="password" class="form-control" name="password_confirmation">
              <button type="button" class="btn btn-outline-secondary toggle-password" data-target="#confirm_new_password" aria-label="Show password"><i class="bi bi-eye"></i></button>
            </div>
          </div>
          <button class="btn btn-warning btn-sm">Update Password</button>
        </form>
      </div>
    </div>

    <div class="card">
      <div class="card-header bg-white py-3"><h6 class="mb-0 fw-bold">Platform Info</h6></div>
      <div class="card-body">
        <div class="d-flex justify-content-between mb-2">
          <span class="text-muted small">Commission Rate</span>
          <span class="fw-semibold badge bg-success">10%</span>
        </div>
        <div class="d-flex justify-content-between mb-2">
          <span class="text-muted small">Admin Account</span>
          <span class="fw-semibold small text-danger"><i class="bi bi-shield-lock-fill"></i> Unique — Protected</span>
        </div>
        <div class="d-flex justify-content-between mb-2">
          <span class="text-muted small">Admin Email</span>
          <span class="fw-semibold small">{{ auth()->user()->email }}</span>
        </div>
        <div class="d-flex justify-content-between">
          <span class="text-muted small">Platform Version</span>
          <span class="fw-semibold small">TechFix v1.0</span>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

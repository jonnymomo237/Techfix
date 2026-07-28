@extends('layouts.app')
@section('title','Edit Profile')
@section('page-title','My Profile')
@section('content')
<div class="row justify-content-center">
<div class="col-md-8 col-lg-7">
  <div class="card">
    <div class="card-header bg-white py-3"><h6 class="mb-0 fw-bold">Update Profile</h6></div>
    <div class="card-body">
      @if($errors->any())
      <div class="alert alert-danger py-2">
        @foreach($errors->all() as $e)<div class="small">{{ $e }}</div>@endforeach
      </div>
      @endif

      <form action="{{ route('technician.profile.update') }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')

        <div class="text-center mb-4">
          <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold mx-auto mb-2"
               style="width:80px;height:80px;background:#06BBCC;font-size:2rem">
            {{ strtoupper(substr($user->name,0,1)) }}
          </div>
          <label class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-camera me-1"></i> Change Photo
            <input type="file" name="avatar" class="d-none" accept="image/*">
          </label>
        </div>

        <div class="row g-3 mb-3">
          <div class="col-6">
            <label class="form-label fw-semibold small">First Name</label>
            <input type="text" name="first_name" class="form-control" value="{{ $user->first_name ?? old('first_name') }}" required>
          </div>
          <div class="col-6">
            <label class="form-label fw-semibold small">Last Name</label>
            <input type="text" name="last_name" class="form-control" value="{{ $user->last_name ?? old('last_name') }}" required>
          </div>
        </div>

        <div class="row g-3 mb-3">
          <div class="col-6">
            <label class="form-label fw-semibold small">Phone</label>
            <input type="text" name="phone" class="form-control" value="{{ $user->phone }}" required>
          </div>
          <div class="col-6">
            <label class="form-label fw-semibold small">City</label>
            <select name="city" class="form-select" required>
              <option value="">Select city</option>
              @foreach(['Bafoussam','Dschang','Foumban','Mbouda','Bandjoun','Bafang','Kekem','Tonga','Douala','Yaoundé','Baham','Banka'] as $c)
              <option value="{{ $c }}" {{ $user->city===$c?'selected':'' }}>{{ $c }}</option>
              @endforeach
            </select>
          </div>
        </div>

        <div class="mb-3">
          <label class="form-label fw-semibold small">Bio</label>
          <textarea name="bio" class="form-control" rows="3"
                    placeholder="Tell clients about yourself and your experience...">{{ $user->bio }}</textarea>
        </div>

        <div class="row g-3 mb-3">
          <div class="col-8">
            <label class="form-label fw-semibold small">Skills / Specializations</label>
            <input type="text" name="skills" class="form-control"
                   placeholder="e.g. Electrical wiring, Generator repair, Solar panels"
                   value="{{ $user->skills }}">
          </div>
          <div class="col-4">
            <label class="form-label fw-semibold small">Years Experience</label>
            <input type="number" name="experience" class="form-control" min="0" max="50"
                   value="{{ $user->experience }}">
          </div>
        </div>

        <div class="alert alert-info py-2 small">
          <i class="bi bi-info-circle me-1"></i>
          A complete profile increases your chances of being approved and getting bookings.
        </div>

        <button type="submit" class="btn btn-primary w-100">
          <i class="bi bi-save me-1"></i> Save Profile
        </button>
      </form>
    </div>
  </div>
</div>
</div>
@endsection

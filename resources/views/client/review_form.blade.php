@extends('layouts.app')
@section('title','Rate Service')
@section('page-title','Rate Service')
@section('content')
<div class="row justify-content-center">
<div class="col-md-6">
  <div class="card mb-3">
    <div class="card-body d-flex align-items-center gap-3">
      <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold"
           style="width:50px;height:50px;background:#06BBCC;font-size:1.2rem">
        {{ strtoupper(substr($booking->technician?->name ?? 'T',0,1)) }}
      </div>
      <div>
        <div class="fw-bold">{{ $booking->technician?->name }}</div>
        <div class="text-muted small">{{ $booking->service }}</div>
        <div class="text-muted small">{{ $booking->scheduled_date?->format('d M Y') }}</div>
      </div>
    </div>
  </div>

  <div class="card">
    <div class="card-header bg-white py-3"><h6 class="mb-0 fw-bold">Rate Your Experience</h6></div>
    <div class="card-body">
      @if($errors->any())
      <div class="alert alert-danger py-2">
        @foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach
      </div>
      @endif

      <form action="{{ route('client.review.store', $booking) }}" method="POST">
        @csrf
        <div class="mb-4 text-center">
          <label class="form-label fw-semibold">Your Rating</label>
          <div class="d-flex justify-content-center gap-2 mt-2" id="starRating">
            @for($i=1;$i<=5;$i++)
            <label>
              <input type="radio" name="rating" value="{{ $i }}" class="d-none" required>
              <i class="bi bi-star" style="font-size:2rem;color:#ccc;cursor:pointer" data-val="{{ $i }}"></i>
            </label>
            @endfor
          </div>
        </div>
        <div class="mb-4">
          <label class="form-label fw-semibold small">Your Review <span class="text-muted small">(optional)</span></label>
          <textarea name="comment" class="form-control" rows="4"
                    placeholder="Describe your experience with this technician...">{{ old('comment') }}</textarea>
        </div>
        <div class="d-flex gap-3">
          <a href="{{ route('client.bookings') }}" class="btn btn-outline-secondary flex-1">Cancel</a>
          <button type="submit" class="btn btn-primary flex-1">
            <i class="bi bi-star-fill me-1"></i> Submit Review
          </button>
        </div>
      </form>
    </div>
  </div>
</div>
</div>
@push('scripts')
<script>
const stars = document.querySelectorAll('#starRating label i');
document.querySelectorAll('#starRating input').forEach((input, i) => {
  input.addEventListener('change', () => {
    stars.forEach((s, j) => {
      s.style.color = j <= i ? '#ffc107' : '#ccc';
      s.className = j <= i ? 'bi bi-star-fill' : 'bi bi-star';
    });
  });
});
stars.forEach((s,i) => {
  s.addEventListener('mouseover', () => stars.forEach((x,j) => { x.style.color = j<=i?'#ffc107':'#ccc'; }));
  s.addEventListener('mouseout', () => {
    const checked = document.querySelector('#starRating input:checked');
    const ci = checked ? parseInt(checked.value)-1 : -1;
    stars.forEach((x,j) => { x.style.color = j<=ci?'#ffc107':'#ccc'; });
  });
});
</script>
@endpush
@endsection

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>TechFix – Professional Home Services in Cameroon</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<style>
:root{--tf:#06BBCC;--dark:#0E2A3B}
body{font-family:'Segoe UI',sans-serif}
.navbar-brand span{color:var(--tf)}
.navbar{background:var(--dark)!important}
.hero{background:linear-gradient(135deg,var(--dark) 0%,#0a5a70 100%);color:#fff;padding:5rem 0}
.hero h1{font-size:clamp(2rem,5vw,3.5rem);font-weight:800;line-height:1.15}
.hero span{color:var(--tf)}
.btn-tf{background:var(--tf);color:#fff;border:none;border-radius:8px;padding:.7rem 1.8rem;font-weight:600}
.btn-tf:hover{background:#058f9e;color:#fff}
.section-title{font-weight:800;color:var(--dark);font-size:1.8rem}
.cat-card{border:none;border-radius:16px;text-align:center;padding:1.5rem 1rem;transition:.2s;cursor:pointer;background:#f8f9ff}
.cat-card:hover{transform:translateY(-4px);box-shadow:0 8px 30px rgba(6,187,204,.2)}
.cat-icon{width:60px;height:60px;background:rgba(6,187,204,.12);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:1.6rem;color:var(--tf);margin:0 auto 1rem}
.tech-card{border:none;border-radius:16px;box-shadow:0 2px 16px rgba(0,0,0,.07);transition:.2s}
.tech-card:hover{transform:translateY(-4px);box-shadow:0 8px 30px rgba(0,0,0,.12)}
.avatar-circle{width:64px;height:64px;border-radius:50%;background:var(--tf);color:#fff;display:flex;align-items:center;justify-content:center;font-size:1.5rem;font-weight:700;margin:0 auto 1rem}
.step-num{width:48px;height:48px;border-radius:50%;background:var(--tf);color:#fff;display:flex;align-items:center;justify-content:center;font-size:1.2rem;font-weight:700;margin:0 auto 1rem}
.footer{background:var(--dark);color:rgba(255,255,255,.7);padding:3rem 0 1.5rem}
.footer a{color:rgba(255,255,255,.7);text-decoration:none}
.footer a:hover{color:var(--tf)}
.star{color:#ffc107}
.stats-bar{background:rgba(6,187,204,.08);border-radius:16px;padding:2rem}
</style>
</head>
<body>

{{-- Navbar --}}
<nav class="navbar navbar-expand-lg navbar-dark sticky-top">
  <div class="container">
    <a class="navbar-brand fw-bold fs-4" href="/"><i class="bi bi-wrench-adjustable-circle-fill me-1"></i>Tech<span>Fix</span></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
        <li class="nav-item"><a class="nav-link text-white-50" href="#categories">Services</a></li>
        <li class="nav-item"><a class="nav-link text-white-50" href="#technicians">Technicians</a></li>
        <li class="nav-item"><a class="nav-link text-white-50" href="#how">How it works</a></li>
        @auth
          <li class="nav-item"><a href="{{ auth()->user()->getDashboardRoute() }}" class="btn btn-tf btn-sm ms-2">My Dashboard</a></li>
        @else
          <li class="nav-item"><a href="{{ route('login') }}" class="nav-link text-white-50">Login</a></li>
          <li class="nav-item"><a href="{{ route('register') }}" class="btn btn-tf btn-sm ms-2">Get Started</a></li>
        @endauth
      </ul>
    </div>
  </div>
</nav>

{{-- Hero --}}
<section class="hero">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-6">
        <div class="badge text-uppercase mb-3 px-3 py-2" style="background:rgba(6,187,204,.2);color:var(--tf);border-radius:30px;letter-spacing:.08em">
          <i class="bi bi-geo-alt-fill me-1"></i> West Region of Cameroon
        </div>
        <h1>Find <span>Verified</span> Technicians Near You</h1>
        <p class="text-white-50 fs-5 mt-3 mb-4">
          Connect with certified, background-checked professionals for all your home service needs. Fast, reliable, affordable.
        </p>
        <div class="d-flex flex-wrap gap-3">
          <a href="{{ route('register') }}" class="btn btn-tf btn-lg">
            <i class="bi bi-search me-2"></i>Find a Technician
          </a>
          <a href="{{ route('register') }}?role=technician" class="btn btn-outline-light btn-lg">
            <i class="bi bi-wrench me-2"></i>Become a Pro
          </a>
        </div>
        <div class="d-flex gap-4 mt-4">
          <div class="text-center">
            <div class="fs-4 fw-bold text-white">{{ $totalTechs }}+</div>
            <div class="small text-white-50">Verified Pros</div>
          </div>
          <div class="text-center">
            <div class="fs-4 fw-bold text-white">{{ $totalBookings }}+</div>
            <div class="small text-white-50">Jobs Completed</div>
          </div>
          <div class="text-center">
            <div class="fs-4 fw-bold text-white">4.8</div>
            <div class="small text-white-50">Avg. Rating</div>
          </div>
        </div>
      </div>
      <div class="col-lg-6 d-none d-lg-flex justify-content-center">
        <div class="p-4 rounded-4 text-center" style="background:rgba(255,255,255,.08);max-width:320px">
          <i class="bi bi-shield-fill-check" style="font-size:5rem;color:var(--tf)"></i>
          <p class="text-white mt-3 mb-0 fw-semibold">All technicians are verified,<br>insured & background-checked</p>
        </div>
      </div>
    </div>
  </div>
</section>

{{-- Stats --}}
<section class="py-5">
  <div class="container">
    <div class="stats-bar">
      <div class="row g-3 text-center">
        <div class="col-6 col-md-3">
          <div class="fs-2 fw-bold" style="color:var(--tf)">10+</div>
          <div class="text-muted">Service Categories</div>
        </div>
        <div class="col-6 col-md-3">
          <div class="fs-2 fw-bold" style="color:var(--tf)">{{ $totalTechs }}+</div>
          <div class="text-muted">Verified Technicians</div>
        </div>
        <div class="col-6 col-md-3">
          <div class="fs-2 fw-bold" style="color:var(--tf)">{{ $totalBookings }}+</div>
          <div class="text-muted">Completed Jobs</div>
        </div>
        <div class="col-6 col-md-3">
          <div class="fs-2 fw-bold" style="color:var(--tf)">12</div>
          <div class="text-muted">Cities Served</div>
        </div>
      </div>
    </div>
  </div>
</section>

{{-- Categories --}}
<section class="py-5 bg-light" id="categories">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="section-title">Browse by Service</h2>
      <p class="text-muted">Find experts in every home service category</p>
    </div>
    <div class="row g-3">
      @foreach($categories as $cat)
      <div class="col-6 col-md-4 col-lg-3">
        <a href="{{ route('register') }}" class="text-decoration-none">
          <div class="cat-card">
            <div class="cat-icon"><i class="bi {{ $cat->icon }}"></i></div>
            <div class="fw-semibold text-dark">{{ $cat->name }}</div>
            <div class="text-muted small mt-1">{{ $cat->services_count }} service{{ $cat->services_count!=1?'s':'' }}</div>
          </div>
        </a>
      </div>
      @endforeach
    </div>
  </div>
</section>

{{-- Featured Technicians --}}
@if($technicians->count())
<section class="py-5" id="technicians">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="section-title">Top Rated Technicians</h2>
      <p class="text-muted">Meet our best-rated professionals</p>
    </div>
    <div class="row g-4">
      @foreach($technicians as $t)
      <div class="col-md-6 col-lg-4">
        <div class="card tech-card p-4 h-100">
          <div class="text-center">
            <div class="avatar-circle">{{ strtoupper(substr($t->name,0,1)) }}</div>
            <h6 class="fw-bold mb-0">{{ $t->name }}</h6>
            <p class="text-muted small mb-2">{{ $t->city }}</p>
            <div class="star mb-2">
              @for($i=1;$i<=5;$i++)
                <i class="bi bi-star{{ $t->average_rating >= $i ? '-fill' : ($t->average_rating >= $i-0.5 ? '-half' : '') }}"></i>
              @endfor
              <span class="text-muted ms-1 small">({{ number_format($t->average_rating,1) }})</span>
            </div>
            @if($t->skills)
            <p class="text-muted small mb-2">{{ Str::limit($t->skills, 50) }}</p>
            @endif
            <span class="badge bg-success">{{ $t->bookings_as_technician_count }} jobs done</span>
          </div>
          <div class="mt-3 text-center">
            <a href="{{ route('register') }}" class="btn btn-tf btn-sm w-100">Book Now</a>
          </div>
        </div>
      </div>
      @endforeach
    </div>
    <div class="text-center mt-4">
      <a href="{{ route('register') }}" class="btn btn-outline-primary btn-lg" style="color:var(--tf);border-color:var(--tf)">
        View All Technicians <i class="bi bi-arrow-right ms-1"></i>
      </a>
    </div>
  </div>
</section>
@endif

{{-- How it works --}}
<section class="py-5 bg-light" id="how">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="section-title">How TechFix Works</h2>
      <p class="text-muted">Get service in 3 simple steps</p>
    </div>
    <div class="row g-4 text-center">
      <div class="col-md-4">
        <div class="step-num">1</div>
        <h5 class="fw-bold">Search & Compare</h5>
        <p class="text-muted">Browse verified technicians by category, location, and rating. Compare prices and reviews.</p>
      </div>
      <div class="col-md-4">
        <div class="step-num">2</div>
        <h5 class="fw-bold">Book & Pay</h5>
        <p class="text-muted">Choose your date and time. Pay securely online or on-site after the job is done.</p>
      </div>
      <div class="col-md-4">
        <div class="step-num">3</div>
        <h5 class="fw-bold">Get It Done</h5>
        <p class="text-muted">Your technician arrives on time. Rate them afterwards to help others make good choices.</p>
      </div>
    </div>
  </div>
</section>

{{-- CTA --}}
<section class="py-5" style="background:var(--dark);color:#fff">
  <div class="container text-center">
    <h2 class="fw-bold mb-3">Ready to get started?</h2>
    <p class="text-white-50 mb-4">Join thousands of happy customers in Cameroon</p>
    <a href="{{ route('register') }}" class="btn btn-tf btn-lg me-3">Book a Service</a>
    <a href="{{ route('register') }}?role=technician" class="btn btn-outline-light btn-lg">Join as Pro</a>
  </div>
</section>

{{-- Footer --}}
<footer class="footer">
  <div class="container">
    <div class="row g-4 mb-4">
      <div class="col-md-4">
        <h5 class="text-white fw-bold mb-3"><i class="bi bi-wrench-adjustable-circle-fill me-1" style="color:var(--tf)"></i> TechFix</h5>
        <p>Professional home services marketplace for Cameroon. Connecting clients with verified technicians.</p>
        <div class="d-flex gap-3 mt-3">
          <a href="#"><i class="bi bi-facebook fs-5"></i></a>
          <a href="#"><i class="bi bi-instagram fs-5"></i></a>
          <a href="#"><i class="bi bi-whatsapp fs-5"></i></a>
        </div>
      </div>
      <div class="col-md-2">
        <h6 class="text-white fw-semibold mb-3">Platform</h6>
        <div class="d-flex flex-column gap-1">
          <a href="#">How it works</a><a href="#">Safety</a><a href="#">Pricing</a>
        </div>
      </div>
      <div class="col-md-2">
        <h6 class="text-white fw-semibold mb-3">Support</h6>
        <div class="d-flex flex-column gap-1">
          <a href="#">Help Center</a><a href="#">Contact</a><a href="#">Terms</a>
        </div>
      </div>
      <div class="col-md-4">
        <h6 class="text-white fw-semibold mb-3">Contact</h6>
        <p class="mb-1"><i class="bi bi-envelope-fill me-2" style="color:var(--tf)"></i> jordandongmo93@gmail.com</p>
        <p class="mb-1"><i class="bi bi-telephone-fill me-2" style="color:var(--tf)"></i> +237 652 801 865</p>
        <p><i class="bi bi-geo-alt-fill me-2" style="color:var(--tf)"></i> Bafoussam, Cameroon</p>
      </div>
    </div>
    <hr style="border-color:rgba(255,255,255,.1)">
    <div class="text-center small">© {{ date('Y') }} TechFix Marketplace. All rights reserved.</div>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

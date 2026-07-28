<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $activeCategory ? $activeCategory->name . ' Technicians' : 'Find Technicians' }} – TechFix</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family:'Segoe UI',sans-serif; background:#f4f7fb; }
        .navbar-brand { font-weight:800; color:#1a1a2e; }
        .navbar-brand span { color:#06BBCC; }
        .btn-primary {
            background: linear-gradient(135deg, #06BBCC, #0891b2);
            border: 1px solid transparent;
            color: #fff;
            border-radius: 1rem;
            padding: 0.9rem 1.6rem;
            box-shadow: 0 14px 28px rgba(6, 187, 204, 0.18);
            transition: transform 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
        }
        .btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 18px 36px rgba(6, 187, 204, 0.22);
            background: linear-gradient(135deg, #05a5b7, #067a8d);
        }
        .page-hero { background:linear-gradient(135deg,#667eea 0%,#764ba2 100%); color:#fff; padding:2.5rem 0; }
        .card { border:none; border-radius:12px; box-shadow:0 2px 12px rgba(0,0,0,.06); }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg bg-white shadow-sm sticky-top">
    <div class="container">
        <a class="navbar-brand" href="{{ route('welcome') }}"><i class="fas fa-wrench me-2" style="color:#06BBCC"></i>Tech<span>Fix</span></a>
        <div class="d-flex gap-2">
            <a href="{{ route('welcome') }}" class="btn btn-outline-secondary btn-sm">Home</a>
            @auth
                <a href="{{ url('/dashboard') }}" class="btn btn-primary btn-sm">Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="btn btn-outline-primary btn-sm">Login</a>
                <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Sign Up</a>
            @endauth
        </div>
    </div>
</nav>

<section class="page-hero">
    <div class="container">
        @if($activeCategory)
            <a href="{{ route('technicians.browse') }}" class="text-white-50 small text-decoration-none"><i class="bi bi-arrow-left"></i> All services</a>
            <h1 class="fw-bold mt-2 mb-1">{{ $activeCategory->name }} Technicians</h1>
            <p class="mb-0 opacity-75">{{ $activeCategory->description }}</p>
        @else
            <h1 class="fw-bold mb-1">Find Verified Technicians</h1>
            <p class="mb-0 opacity-75">Home construction professionals across Cameroon</p>
        @endif
    </div>
</section>

<div class="container py-4">
    <div class="card mb-4">
        <div class="card-body">
            <form class="row g-2" method="GET" action="{{ route('technicians.browse') }}">
                <div class="col-md-4">
                    <input type="text" name="search" class="form-control" placeholder="Search name or skills..." value="{{ request('search') }}">
                </div>
                <div class="col-md-3">
                    <select name="category" class="form-select">
                        <option value="">All home services</option>
                        @foreach($categories as $cat)
                        <option value="{{ $cat->slug }}" {{ request('category')===$cat->slug?'selected':'' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <select name="city" class="form-select">
                        <option value="">All cities</option>
                        @foreach($cities as $city)
                        <option value="{{ $city }}" {{ request('city')===$city?'selected':'' }}>{{ $city }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <button class="btn btn-primary w-100"><i class="bi bi-search me-1"></i> Search</button>
                </div>
            </form>
        </div>
    </div>

    <p class="text-muted small mb-3"><strong>{{ $technicians->total() }}</strong> technician(s) found</p>

    @if($technicians->isEmpty())
    <div class="card p-5 text-center">
        <i class="bi bi-search" style="font-size:3rem;color:#06BBCC"></i>
        <h5 class="mt-3">No technicians found for this service</h5>
        <p class="text-muted">Try another category or <a href="{{ route('welcome') }}#services">browse all services</a>.</p>
    </div>
    @else
    <div class="row g-3">
        @foreach($technicians as $t)
        <div class="col-md-6 col-xl-4">
            <div class="card h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-start gap-3 mb-3">
                        <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold"
                             style="width:54px;height:54px;background:#06BBCC;font-size:1.2rem">
                            {{ strtoupper(substr($t->name,0,1)) }}
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="fw-bold mb-0">{{ $t->name }}</h6>
                            <div class="text-muted small"><i class="bi bi-geo-alt-fill"></i> {{ $t->city ?? 'Cameroon' }}</div>
                            @php $avg = round($t->reviewsReceived->avg('rating') ?? 0, 1); @endphp
                            <div class="mt-1 small text-warning">
                                @for($i=1;$i<=5;$i++)<i class="bi bi-star{{ $avg >= $i ? '-fill' : '' }}"></i>@endfor
                                <span class="text-muted">({{ $avg }})</span>
                            </div>
                        </div>
                        <span class="badge bg-success">Verified</span>
                    </div>
                    @if($t->services->isNotEmpty())
                    <div class="d-flex flex-wrap gap-1 mb-3">
                        @foreach($t->services->take(3) as $s)
                        <span class="badge bg-light text-dark">{{ $s->title }}</span>
                        @endforeach
                    </div>
                    <div class="small text-muted mb-3">From <strong>XAF {{ number_format($t->services->min('price')) }}</strong></div>
                    @endif
                    @guest
                    <a href="{{ route('register') }}" class="btn btn-primary btn-sm w-100">
                        <i class="bi bi-person-plus me-1"></i> Sign up to book
                    </a>
                    @else
                    <a href="{{ route('client.technicians.view', $t) }}" class="btn btn-primary btn-sm w-100">View & book</a>
                    @endguest
                </div>
            </div>
        </div>
        @endforeach
    </div>
    <div class="mt-4">{{ $technicians->links() }}</div>
    @endif
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

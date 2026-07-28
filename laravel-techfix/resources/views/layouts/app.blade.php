<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title','Dashboard') – TechFix</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<style>
:root { --tf-primary:#06BBCC; --tf-dark:#0E2A3B; --tf-sidebar:220px; }
body  { font-family:'Segoe UI',sans-serif; background:#f4f7fb; }

/* ── Sidebar ───────────────────────────────────── */
.sidebar {
  position:fixed; top:0; left:0; height:100vh; width:var(--tf-sidebar);
  background:var(--tf-dark); color:#fff; z-index:1000; overflow-y:auto;
  transition:transform .3s ease;
}
.sidebar-brand { padding:1.25rem 1rem; border-bottom:1px solid rgba(255,255,255,.1); }
.sidebar-brand a { color:#fff; text-decoration:none; font-size:1.3rem; font-weight:800; }
.sidebar-brand span { color:var(--tf-primary); }
.sidebar .nav-link {
  color:rgba(255,255,255,.7); padding:.6rem 1rem; border-radius:8px; margin:.15rem .5rem;
  font-size:.875rem; display:flex; align-items:center; gap:.5rem; transition:all .2s;
}
.sidebar .nav-link:hover,
.sidebar .nav-link.active { background:var(--tf-primary); color:#fff; }
.sidebar .nav-section { padding:.5rem 1rem .25rem; font-size:.7rem; text-transform:uppercase;
  letter-spacing:.1em; color:rgba(255,255,255,.35); margin-top:.5rem; }

/* ── Main Content ──────────────────────────────── */
.main-wrap { margin-left:var(--tf-sidebar); min-height:100vh; display:flex; flex-direction:column; }
.top-navbar { background:#fff; border-bottom:1px solid #e9ecef; padding:.75rem 1.5rem;
  display:flex; align-items:center; justify-content:space-between; position:sticky; top:0; z-index:900; }
.content-area { flex:1; padding:1.5rem; }
.page-title { font-size:1.4rem; font-weight:700; color:var(--tf-dark); }

/* ── Cards ─────────────────────────────────────── */
.stat-card { border:none; border-radius:12px; box-shadow:0 2px 12px rgba(0,0,0,.06); }
.stat-card .icon-box { width:52px; height:52px; border-radius:12px; display:flex; align-items:center; justify-content:center; font-size:1.4rem; }
.card { border:none; border-radius:12px; box-shadow:0 2px 12px rgba(0,0,0,.06); }
.btn-primary { background:var(--tf-primary); border-color:var(--tf-primary); }
.btn-primary:hover { background:#058f9e; border-color:#058f9e; }
.btn-outline-primary { color:var(--tf-primary); border-color:var(--tf-primary); }
.btn-outline-primary:hover { background:var(--tf-primary); }
.badge.bg-primary { background:var(--tf-primary)!important; }
.form-control:focus,.form-select:focus { border-color:var(--tf-primary); box-shadow:0 0 0 .2rem rgba(6,187,204,.25); }
.table { font-size:.875rem; }
.table thead th { background:#f8f9fa; font-weight:600; font-size:.75rem; text-transform:uppercase; letter-spacing:.05em; color:#6c757d; }
.sidebar-toggler { display:none; }

/* ── Mobile ────────────────────────────────────── */
@media(max-width:768px){
  .sidebar { transform:translateX(-100%); }
  .sidebar.open { transform:translateX(0); }
  .main-wrap { margin-left:0; }
  .sidebar-toggler { display:block; }
  .sidebar-overlay { display:none; position:fixed; inset:0; background:rgba(0,0,0,.4); z-index:999; }
  .sidebar-overlay.show { display:block; }
}
</style>
@stack('styles')
</head>
<body>

{{-- Sidebar --}}
<nav class="sidebar" id="sidebar">
  <div class="sidebar-brand">
    <a href="{{ route('home') }}">
      <i class="bi bi-wrench-adjustable-circle-fill"></i> Tech<span>Fix</span>
    </a>
  </div>
  <div class="p-2 pt-3">

    @if(auth()->user()->isAdmin())
      <div class="nav-section">Overview</div>
      <a href="{{ route('admin.dashboard') }}"      class="nav-link @active('admin/dashboard')"><i class="bi bi-speedometer2"></i> Dashboard</a>
      <div class="nav-section">Management</div>
      <a href="{{ route('admin.technicians') }}"    class="nav-link @active('admin/technicians')"><i class="bi bi-person-gear"></i> Technicians</a>
      <a href="{{ route('admin.technicians.pending') }}" class="nav-link @active('admin/technicians/pending')">
        <i class="bi bi-clock-history"></i> Pending
        @php $pending = \App\Models\User::where('role','technician')->where('is_verified',false)->count(); @endphp
        @if($pending)<span class="badge bg-danger ms-auto">{{$pending}}</span>@endif
      </a>
      <a href="{{ route('admin.clients') }}"        class="nav-link @active('admin/clients')"><i class="bi bi-people-fill"></i> Clients</a>
      <div class="nav-section">Operations</div>
      <a href="{{ route('admin.bookings') }}"       class="nav-link @active('admin/bookings')"><i class="bi bi-calendar-check-fill"></i> Bookings</a>
      <a href="{{ route('admin.payments') }}"       class="nav-link @active('admin/payments')"><i class="bi bi-credit-card-fill"></i> Payments</a>
      <a href="{{ route('admin.reviews') }}"        class="nav-link @active('admin/reviews')"><i class="bi bi-star-fill"></i> Reviews</a>
      <div class="nav-section">System</div>
      <a href="{{ route('admin.settings') }}"       class="nav-link @active('admin/settings')"><i class="bi bi-gear-fill"></i> Settings</a>

    @elseif(auth()->user()->isTechnician())
      <div class="nav-section">Overview</div>
      <a href="{{ route('technician.dashboard') }}" class="nav-link @active('technician/dashboard')"><i class="bi bi-speedometer2"></i> Dashboard</a>
      <div class="nav-section">My Work</div>
      <a href="{{ route('technician.bookings') }}"  class="nav-link @active('technician/bookings')"><i class="bi bi-calendar-check-fill"></i> Bookings</a>
      <a href="{{ route('technician.services') }}"  class="nav-link @active('technician/services')"><i class="bi bi-list-check"></i> My Services</a>
      <a href="{{ route('technician.earnings') }}"  class="nav-link @active('technician/earnings')"><i class="bi bi-cash-coin"></i> Earnings</a>
      <div class="nav-section">Account</div>
      <a href="{{ route('technician.profile.edit') }}" class="nav-link @active('technician/profile')"><i class="bi bi-person-circle"></i> My Profile</a>

    @else
      <div class="nav-section">Overview</div>
      <a href="{{ route('client.dashboard') }}"     class="nav-link @active('client/dashboard')"><i class="bi bi-speedometer2"></i> Dashboard</a>
      <div class="nav-section">Services</div>
      <a href="{{ route('client.technicians') }}"   class="nav-link @active('client/technicians')"><i class="bi bi-search"></i> Find Technicians</a>
      <a href="{{ route('client.bookings') }}"      class="nav-link @active('client/bookings')"><i class="bi bi-calendar-check-fill"></i> My Bookings</a>
    @endif

  </div>

  <div class="p-2 mt-auto border-top border-secondary mx-2 mb-3">
    <div class="d-flex align-items-center gap-2 p-2">
      <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center text-white fw-bold" style="width:36px;height:36px;font-size:.85rem;background:var(--tf-primary)!important;">
        {{ strtoupper(substr(auth()->user()->name,0,1)) }}
      </div>
      <div class="flex-1 overflow-hidden">
        <div class="text-white fw-semibold small text-truncate">{{ auth()->user()->name }}</div>
        <div style="color:rgba(255,255,255,.5);font-size:.72rem">{{ ucfirst(auth()->user()->role) }}</div>
      </div>
    </div>
    <form action="{{ route('logout') }}" method="POST" class="mt-1">
      @csrf
      <button class="nav-link w-100 text-start border-0 bg-transparent" style="color:rgba(255,255,255,.6)">
        <i class="bi bi-box-arrow-left"></i> Logout
      </button>
    </form>
  </div>
</nav>
<div class="sidebar-overlay" id="sidebarOverlay"></div>

{{-- Main --}}
<div class="main-wrap">
  <div class="top-navbar">
    <div class="d-flex align-items-center gap-3">
      <button class="btn btn-sm btn-outline-secondary sidebar-toggler" id="sidebarToggle">
        <i class="bi bi-list"></i>
      </button>
      <span class="page-title">@yield('page-title','Dashboard')</span>
    </div>
    <div class="d-flex align-items-center gap-2">
      @if(!auth()->user()->is_verified && auth()->user()->isTechnician())
        <span class="badge bg-warning text-dark"><i class="bi bi-clock"></i> Pending Verification</span>
      @endif
      <span class="d-none d-sm-block text-muted small">{{ auth()->user()->name }}</span>
    </div>
  </div>

  <div class="content-area">
    @if(session('success'))
      <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    @endif
    @if(session('warning'))
      <div class="alert alert-warning alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('warning') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    @endif
    @if(session('error'))
      <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bi bi-x-circle-fill me-2"></i>{{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    @endif

    @yield('content')
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
const sidebar  = document.getElementById('sidebar');
const overlay  = document.getElementById('sidebarOverlay');
const toggler  = document.getElementById('sidebarToggle');
if (toggler) {
  toggler.addEventListener('click', () => {
    sidebar.classList.toggle('open');
    overlay.classList.toggle('show');
  });
  overlay.addEventListener('click', () => {
    sidebar.classList.remove('open');
    overlay.classList.remove('show');
  });
}
</script>
@stack('scripts')
</body>
</html>

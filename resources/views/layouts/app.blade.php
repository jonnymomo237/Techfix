<!DOCTYPE html>
<html lang="en">
<head>

<!-- PWA Meta Tags -->
<link rel="manifest" href="/manifest.json">
<meta name="theme-color" content="#06BBCC">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
<meta name="apple-mobile-web-app-title" content="TechFix">
<link rel="apple-touch-icon" href="/images/icon-152x152.png">

<!-- Register Service Worker -->
<script>
if ('serviceWorker' in navigator) {
    window.addEventListener('load', function() {
        navigator.serviceWorker.register('/sw.js').then(function(reg) {
            console.log('Service Worker registered!', reg);
        }).catch(function(err) {
            console.log('Service Worker registration failed:', err);
        });
    });
}
</script>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title','Dashboard') – TechFix</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<style>
:root {
  --tf-primary: #06BBCC;
  --tf-primary-dark: #0891b2;
  --tf-dark: #0E2A3B;
  --tf-sidebar: 280px;
  --tf-sidebar-collapsed: 70px;
  --tf-bg: #f4f7fb;
  --tf-surface: #ffffff;
  --tf-surface-muted: #f8f9fa;
  --tf-text: #1a202c;
  --tf-text-muted: #718096;
  --tf-border: #e2e8f0;
}

body {
  font-family: 'Segoe UI', Segoe, sans-serif;
  background: var(--tf-bg);
  color: var(--tf-text);
}

/* ── Sidebar ───────────────────────────────────── */
.sidebar {
  position: fixed;
  top: 0;
  left: 0;
  height: 100vh;
  width: var(--tf-sidebar);
  background: var(--tf-dark);
  color: #fff;
  z-index: 1000;
  overflow-y: auto;
  overflow-x: hidden;
  transition: width 0.3s cubic-bezier(0.4, 0, 0.2, 1);
  box-shadow: 2px 0 8px rgba(0, 0, 0, 0.15);
}

.sidebar.collapsed {
  width: var(--tf-sidebar-collapsed);
}

.sidebar-brand {
  padding: 1.5rem 1rem;
  border-bottom: 1px solid rgba(255, 255, 255, 0.1);
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 1rem;
}

.sidebar-brand a {
  color: #fff;
  text-decoration: none;
  font-size: 1.3rem;
  font-weight: 800;
  white-space: nowrap;
  flex: 1;
  display: flex;
  align-items: center;
  gap: 0.5rem;
}

.sidebar-brand span {
  color: var(--tf-primary);
}

.sidebar.collapsed .brand-text {
  display: none;
}

.sidebar .nav-link {
  color: rgba(255, 255, 255, 0.75);
  padding: 0.75rem 1rem;
  border-radius: 8px;
  margin: 0.25rem 0.5rem;
  font-size: 0.875rem;
  display: flex;
  align-items: center;
  gap: 0.75rem;
  transition: all 0.2s ease;
  white-space: nowrap;
  position: relative;
}

.sidebar .nav-link i {
  min-width: 1.25rem;
  text-align: center;
  font-size: 1.1rem;
}

.sidebar .nav-link:hover,
.sidebar .nav-link.active {
  background: var(--tf-primary);
  color: #fff;
}

.sidebar.collapsed .nav-link {
  justify-content: center;
  padding: 0.75rem 0.5rem;
}

.sidebar.collapsed .nav-link span {
  display: none;
}

.sidebar.collapsed .nav-link .badge {
  position: absolute;
  top: -8px;
  right: -8px;
}

.sidebar .nav-section {
  padding: 0.75rem 1rem 0.25rem;
  font-size: 0.65rem;
  text-transform: uppercase;
  letter-spacing: 0.15em;
  color: rgba(255, 255, 255, 0.4);
  margin-top: 0.75rem;
  font-weight: 600;
}

.sidebar.collapsed .nav-section {
  display: none;
}

.sidebar .nav-link .badge {
  margin-left: auto;
  font-size: 0.6rem;
}

/* Sidebar Tooltip for Collapsed State */
.sidebar.collapsed .nav-link::after {
  content: attr(data-label);
  position: absolute;
  left: 100%;
  top: 50%;
  transform: translateY(-50%);
  background: rgba(0, 0, 0, 0.9);
  color: #fff;
  padding: 0.5rem 0.75rem;
  border-radius: 6px;
  font-size: 0.75rem;
  white-space: nowrap;
  margin-left: 0.5rem;
  opacity: 0;
  pointer-events: none;
  transition: opacity 0.2s ease;
  z-index: 1100;
}

.sidebar.collapsed .nav-link:hover::after {
  opacity: 1;
}

/* ── Main Content ──────────────────────────────── */
.main-wrap {
  margin-left: var(--tf-sidebar);
  min-height: 100vh;
  display: flex;
  flex-direction: column;
  transition: margin-left 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.main-wrap.sidebar-collapsed {
  margin-left: var(--tf-sidebar-collapsed);
}

.top-navbar {
  background: var(--tf-surface);
  border-bottom: 1px solid var(--tf-border);
  padding: 1rem 1.5rem;
  display: flex;
  align-items: center;
  justify-content: space-between;
  position: sticky;
  top: 0;
  z-index: 900;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
}

.content-area {
  flex: 1;
  padding: 1.5rem;
}

.page-title {
  font-size: 1.5rem;
  font-weight: 700;
  color: var(--tf-text);
}

/* ── Cards ─────────────────────────────────────── */
.card {
  border: none;
  border-radius: 12px;
  box-shadow: 0 2px 12px rgba(0, 0, 0, 0.06);
  background: var(--tf-surface);
  color: var(--tf-text);
}

.card-header,
.card-footer {
  background: var(--tf-surface-muted);
  border-color: var(--tf-border);
}

.stat-card {
  border: none;
  border-radius: 12px;
  box-shadow: 0 2px 12px rgba(0, 0, 0, 0.06);
}

.stat-card .icon-box {
  width: 52px;
  height: 52px;
  border-radius: 12px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 1.4rem;
}

.btn {
  border-radius: 0.9rem;
  font-weight: 600;
  transition: transform 0.2s ease, box-shadow 0.2s ease, background 0.2s ease, color 0.2s ease;
}

.btn:hover {
  transform: translateY(-1px);
}

.btn:focus-visible {
  outline: none;
  box-shadow: 0 0 0 0.2rem rgba(6, 187, 204, 0.25);
}

.btn-link {
  color: var(--tf-primary);
  text-decoration: none;
  border: none;
  background: transparent;
  padding: 0;
}

.btn-link:hover,
.btn-link:focus {
  color: var(--tf-primary-dark);
  text-decoration: underline;
}

/* View button variant: blue text, transparent background */
.btn-view {
  color: #0d6efd; /* Bootstrap primary blue */
  background: transparent;
  border: none;
  padding: 0.2rem 0.5rem;
  font-weight: 500;
}
.btn-view:hover,
.btn-view:focus {
  color: #084fbf;
  text-decoration: underline;
}

.btn-primary {
  color: #fff;
  background: linear-gradient(135deg, var(--tf-primary), var(--tf-primary-dark));
  border: 1px solid transparent;
  box-shadow: 0 12px 24px rgba(6, 187, 204, 0.16);
}

.btn-primary:hover {
  background: linear-gradient(135deg, #05a5b7, #067a8d);
  border-color: transparent;
}

.btn-outline-primary {
  color: var(--tf-primary);
  background: transparent;
  border: 1px solid var(--tf-primary);
}

.btn-outline-primary:hover {
  background: rgba(6, 187, 204, 0.1);
  color: var(--tf-primary-dark);
}

.btn-outline-secondary {
  color: #475569;
  background: transparent;
  border: 1px solid #cbd5e1;
}

.btn-outline-secondary:hover {
  background: rgba(148, 163, 184, 0.12);
  color: #1e293b;
}

.btn-success {
  color: #fff;
  background: linear-gradient(135deg, #16a34a, #15803d);
  border: 1px solid transparent;
}

.btn-success:hover {
  background: linear-gradient(135deg, #15803d, #166534);
}

.btn-danger {
  color: #fff;
  background: linear-gradient(135deg, #ef4444, #dc2626);
  border: 1px solid transparent;
}

.btn-danger:hover {
  background: linear-gradient(135deg, #dc2626, #b91c1c);
  text-transform: uppercase;
  letter-spacing: 0.05em;
  color: #fff;
  border-color: transparent;
}

.table td,
.table th {
  border-color: var(--tf-border);
}

.sidebar-toggler {
  display: none;
}

.sidebar-overlay {
  display: none;
}

/* ── Dark Theme ──────────────────────────────────── */
[data-theme='dark'] {
  --tf-bg: #0f172a;
  --tf-surface: #1a2642;
  --tf-surface-muted: #141d2f;
  --tf-text: #e2e8f0;
  --tf-text-muted: #cbd5e1;
  --tf-border: rgba(226, 232, 240, 0.1);
}
[data-theme='dark'], body.dark-mode {
  /* Ensure common text elements are clearly visible */
  color: var(--tf-text) !important;
}

[data-theme='dark'] h1,
[data-theme='dark'] h2,
[data-theme='dark'] h3,
[data-theme='dark'] h4,
[data-theme='dark'] h5,
[data-theme='dark'] h6,
[data-theme='dark'] .h1,
[data-theme='dark'] .h2,
[data-theme='dark'] .h3,
[data-theme='dark'] .h4,
[data-theme='dark'] .h5,
[data-theme='dark'] .h6,
[data-theme='dark'] p,
[data-theme='dark'] small,
[data-theme='dark'] label,
[data-theme='dark'] span,
[data-theme='dark'] li,
[data-theme='dark'] td,
[data-theme='dark'] th,
[data-theme='dark'] .text-muted,
[data-theme='dark'] .card,
[data-theme='dark'] .alert,
[data-theme='dark'] .modal,
[data-theme='dark'] .dropdown-menu {
  color: var(--tf-text) !important;
}

/* Slightly brighter muted text for readability */
[data-theme='dark'] .text-muted,
[data-theme='dark'] .small,
[data-theme='dark'] .muted {
  color: #cbd5e1 !important;
}

/* Form inputs and placeholders */
[data-theme='dark'] .form-control,
[data-theme='dark'] .form-select,
[data-theme='dark'] input,
[data-theme='dark'] textarea {
  background: var(--tf-surface-muted) !important;
  color: var(--tf-text) !important;
  border-color: var(--tf-border) !important;
}

[data-theme='dark'] ::placeholder,
[data-theme='dark'] ::-webkit-input-placeholder {
  color: rgba(226,232,240,0.6) !important;
}

/* Buttons: ensure contrast on secondary/outline buttons */
[data-theme='dark'] .btn {
  border-radius: 0.9rem;
  font-weight: 600;
  transition: transform 0.2s ease, box-shadow 0.2s ease, background 0.2s ease, color 0.2s ease;
}

[data-theme='dark'] .btn,
[data-theme='dark'] .btn-outline-secondary,
[data-theme='dark'] .btn-outline-primary {
  color: var(--tf-text) !important;
}

[data-theme='dark'] .btn-primary {
  color: #fff !important;
  background: linear-gradient(135deg, var(--tf-primary), var(--tf-primary-dark)) !important;
  border-color: transparent !important;
}

[data-theme='dark'] .btn-outline-primary {
  border-color: rgba(61, 209, 255, 0.75) !important;
}

[data-theme='dark'] .btn-outline-primary:hover {
  background: rgba(61, 209, 255, 0.14) !important;
  color: #fff !important;
}

[data-theme='dark'] .btn-outline-secondary {
  border-color: rgba(226, 232, 240, 0.2) !important;
  color: #cbd5e1 !important;
}

[data-theme='dark'] .btn-outline-secondary:hover {
  background: rgba(255, 255, 255, 0.08) !important;
}

/* Links and icons */
[data-theme='dark'] a,
[data-theme='dark'] a:hover,
[data-theme='dark'] .nav-link {
  color: var(--tf-text) !important;
}

[data-theme='dark'] .bi,
[data-theme='dark'] .fas,
[data-theme='dark'] svg {
  color: var(--tf-text) !important;
}

/* Borders and dividers */
[data-theme='dark'] .border,
[data-theme='dark'] hr,
[data-theme='dark'] .table td,
[data-theme='dark'] .table th {
  border-color: var(--tf-border) !important;
}

/* Badges and alerts */
[data-theme='dark'] .badge {
  color: #fff !important;
}

/* Dropdowns, menus */
[data-theme='dark'] .dropdown-menu {
  background: var(--tf-surface) !important;
  color: var(--tf-text) !important;
  border-color: var(--tf-border) !important;
}

/* Ensure contrast inside cards and list items */
[data-theme='dark'] .card .card-body,
[data-theme='dark'] .list-group-item {
  color: var(--tf-text) !important;
}

/* Also support body.dark-mode toggler */
body.dark-mode .form-control,
body.dark-mode .form-select { background: var(--tf-surface-muted); color: var(--tf-text); }

[data-theme='dark'] body {
  background: var(--tf-bg);
  color: var(--tf-text);
}

[data-theme='dark'] .sidebar {
  background: #0a1220;
  box-shadow: 2px 0 12px rgba(0, 0, 0, 0.4);
}

[data-theme='dark'] .sidebar-brand {
  border-bottom-color: rgba(226, 232, 240, 0.08);
}

[data-theme='dark'] .sidebar .nav-link {
  color: rgba(226, 232, 240, 0.8);
}

[data-theme='dark'] .sidebar .nav-link:hover,
[data-theme='dark'] .sidebar .nav-link.active {
  background: var(--tf-primary);
  color: #fff;
}

[data-theme='dark'] .sidebar .nav-section {
  color: rgba(226, 232, 240, 0.5);
}

[data-theme='dark'] .card {
  background: var(--tf-surface);
  border-color: var(--tf-border);
  color: var(--tf-text);
}

[data-theme='dark'] .card-header,
[data-theme='dark'] .card-footer {
  background: var(--tf-surface-muted);
  border-color: var(--tf-border);
}

[data-theme='dark'] .top-navbar {
  background: var(--tf-surface);
  border-color: var(--tf-border);
}

[data-theme='dark'] .table {
  color: var(--tf-text);
}

[data-theme='dark'] .table thead th {
  background: var(--tf-surface-muted);
  color: var(--tf-text-muted);
}

[data-theme='dark'] .form-control,
[data-theme='dark'] .form-select {
  background: var(--tf-surface-muted);
  color: var(--tf-text);
  border-color: var(--tf-border);
}

[data-theme='dark'] .form-control:focus,
[data-theme='dark'] .form-select:focus {
  background: var(--tf-surface-muted);
  color: var(--tf-text);
}

[data-theme='dark'] .btn-outline-secondary {
  color: var(--tf-text);
  border-color: rgba(226, 232, 240, 0.2);
}

[data-theme='dark'] .btn-outline-secondary:hover {
  background: rgba(226, 232, 240, 0.1);
  border-color: rgba(226, 232, 240, 0.3);
  color: var(--tf-text);
}

[data-theme='dark'] .alert {
  background: var(--tf-surface-muted);
  color: var(--tf-text);
  border-color: var(--tf-border);
}

[data-theme='dark'] .page-title {
  color: var(--tf-text);
}

/* ── Responsive Design ──────────────────────────── */
@media (max-width: 1200px) {
  :root {
    --tf-sidebar: 240px;
    --tf-sidebar-collapsed: 65px;
  }
}

@media (max-width: 992px) {
  :root {
    --tf-sidebar: 220px;
  }

  .sidebar {
    transform: translateX(-100%);
  }

  .sidebar.open {
    transform: translateX(0);
  }

  .main-wrap {
    margin-left: 0;
  }

  .sidebar-overlay {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(0, 0, 0, 0.5);
    z-index: 999;
  }

  .sidebar-overlay.show {
    display: block;
  }

  .sidebar-toggler {
    display: inline-flex;
  }

  .main-wrap.sidebar-collapsed {
    margin-left: 0;
  }
}

@media (max-width: 768px) {
  :root {
    --tf-sidebar: 100%;
    --tf-sidebar-collapsed: 0;
  }

  .sidebar {
    width: min(280px, 90vw);
  }

  .top-navbar {
    padding: 0.75rem 1rem;
  }

  .content-area {
    padding: 1rem;
  }

  .page-title {
    font-size: 1.2rem;
  }
}
  /* Password show/hide toggle styles */
  .pw-field-wrapper { position: relative; }
  .pw-toggle-btn {
    position: absolute;
    right: 10px;
    top: 50%;
    transform: translateY(-50%);
    background: transparent;
    border: none;
    color: var(--tf-text-muted);
    padding: 4px 6px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
  }
  .pw-toggle-btn:focus { outline: none; box-shadow: none; }

  .pw-field-wrapper { display: block; width: 100%; }
  .pw-field-wrapper input[type="password"], .pw-field-wrapper input[type="text"] {
    padding-right: 2.6rem !important;
  }
  .pw-toggle-btn { z-index: 20; color: var(--tf-text-muted); }

  /* Ensure toggle is visible in dark theme */
  [data-theme='dark'] .pw-toggle-btn { color: rgba(255,255,255,0.75); }

</style>
@stack('styles')
</head>
<body>


{{-- Sidebar --}}
<nav class="sidebar" id="sidebar">
  <div class="sidebar-brand">
    <a href="{{ route('home') }}">
      <i class="bi bi-wrench-adjustable-circle-fill"></i>
      <span class="brand-text">Tech<span>Fix</span></span>
    </a>
  </div>
  <div class="p-2 pt-3">

    @if(auth()->user()->isAdmin())
      <div class="nav-section">Overview</div>
      <a href="{{ route('admin.dashboard') }}" class="nav-link @active('admin/dashboard')" data-label="Dashboard">
        <i class="bi bi-speedometer2"></i> <span>Dashboard</span>
      </a>
      <div class="nav-section">Management</div>
      <a href="{{ route('admin.technicians') }}" class="nav-link @active('admin/technicians')" data-label="Technicians">
        <i class="bi bi-person-gear"></i> <span>Technicians</span>
      </a>
      <a href="{{ route('admin.technicians.pending') }}" class="nav-link @active('admin/technicians/pending')" data-label="Pending">
        <i class="bi bi-clock-history"></i> <span>Pending</span>
        @php $pending = \App\Models\User::where('role','technician')->where('is_verified',false)->count(); @endphp
        @if($pending)<span class="badge bg-danger ms-auto">{{$pending}}</span>@endif
      </a>
      <a href="{{ route('admin.clients') }}" class="nav-link @active('admin/clients')" data-label="Clients">
        <i class="bi bi-people-fill"></i> <span>Clients</span>
      </a>
      <div class="nav-section">Operations</div>
      <a href="{{ route('admin.bookings') }}" class="nav-link @active('admin/bookings')" data-label="Bookings">
        <i class="bi bi-calendar-check-fill"></i> <span>Bookings</span>
      </a>
      <a href="{{ route('admin.payments') }}" class="nav-link @active('admin/payments')" data-label="Payments">
        <i class="bi bi-credit-card-fill"></i> <span>Payments</span>
      </a>
      <a href="{{ route('admin.reviews') }}" class="nav-link @active('admin/reviews')" data-label="Reviews">
        <i class="bi bi-star-fill"></i> <span>Reviews</span>
      </a>
      <div class="nav-section">System</div>
      <a href="{{ route('admin.settings') }}" class="nav-link @active('admin/settings')" data-label="Settings">
        <i class="bi bi-gear-fill"></i> <span>Settings</span>
      </a>

    @elseif(auth()->user()->isTechnician())
      <div class="nav-section">Overview</div>
      <a href="{{ route('technician.dashboard') }}" class="nav-link @active('technician/dashboard')" data-label="Dashboard">
        <i class="bi bi-speedometer2"></i> <span>Dashboard</span>
      </a>
      <div class="nav-section">My Work</div>
      <a href="{{ route('technician.open.jobs') }}" class="nav-link @active('technician/open-jobs')" data-label="Open Jobs">
        <i class="bi bi-briefcase"></i> <span>Open Jobs</span>
      </a>
      <a href="{{ route('technician.bookings') }}" class="nav-link @active('technician/bookings')" data-label="My Bookings">
        <i class="bi bi-calendar-check-fill"></i> <span>My Bookings</span>
      </a>
      <a href="{{ route('technician.services') }}" class="nav-link @active('technician/services')" data-label="My Services">
        <i class="bi bi-list-check"></i> <span>My Services</span>
      </a>
      <a href="{{ route('technician.earnings') }}" class="nav-link @active('technician/earnings')" data-label="Earnings">
        <i class="bi bi-cash-coin"></i> <span>Earnings</span>
      </a>
      <div class="nav-section">Account</div>
      <a href="{{ route('technician.profile.edit') }}" class="nav-link @active('technician/profile')" data-label="My Profile">
        <i class="bi bi-person-circle"></i> <span>My Profile</span>
      </a>

    @else
      <div class="nav-section">Overview</div>
      <a href="{{ route('client.dashboard') }}" class="nav-link @active('client/dashboard')" data-label="Dashboard">
        <i class="bi bi-speedometer2"></i> <span>Dashboard</span>
      </a>
      <div class="nav-section">Services</div>
      <a href="{{ route('client.technicians') }}" class="nav-link @active('client/technicians')" data-label="Find Technicians">
        <i class="bi bi-search"></i> <span>Find Technicians</span>
      </a>
      <a href="{{ route('client.bookings') }}" class="nav-link @active('client/bookings')" data-label="My Bookings">
        <i class="bi bi-calendar-check-fill"></i> <span>My Bookings</span>
      </a>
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
      <button class="nav-link w-100 text-start border-0 bg-transparent" style="color:rgba(255,255,255,.6)" data-label="Logout">
        <i class="bi bi-box-arrow-left"></i> <span>Logout</span>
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
      <a href="{{ route('notifications.index') }}" class="btn btn-sm btn-outline-secondary position-relative" id="notificationBell" title="Notifications">
        <i class="bi bi-bell"></i>
        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" id="unreadBadge" style="display:none;font-size:.6rem;">0</span>
      </a>
      <button id="themeToggle" type="button" class="btn btn-sm btn-outline-secondary">Dark</button>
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
// Sidebar Collapse Management
(function() {
    const sidebar = document.getElementById('sidebar');
    const mainWrap = document.querySelector('.main-wrap');
    const overlay = document.getElementById('sidebarOverlay');
    const toggler = document.getElementById('sidebarToggle');
    const sidebarCollapsedKey = 'techfix-sidebar-collapsed';
    
    // Check screen size
    function isDesktop() {
        return window.innerWidth > 992;
    }
    
    // Restore collapse state from localStorage
    function restoreCollapseState() {
        if (isDesktop()) {
            const isCollapsed = localStorage.getItem(sidebarCollapsedKey) === 'true';
            if (isCollapsed) {
                sidebar.classList.add('collapsed');
                mainWrap.classList.add('sidebar-collapsed');
            }
        }
    }
    
    // Toggle sidebar collapse
    function toggleSidebarCollapse() {
        if (isDesktop()) {
            sidebar.classList.toggle('collapsed');
            mainWrap.classList.toggle('sidebar-collapsed');
            const isCollapsed = sidebar.classList.contains('collapsed');
            localStorage.setItem(sidebarCollapsedKey, isCollapsed);
        } else {
            // Mobile: toggle open/close
            sidebar.classList.toggle('open');
            overlay.classList.toggle('show');
        }
    }
    
    // Initialize
    restoreCollapseState();
    
    // Toggle button click
    if (toggler) {
        toggler.addEventListener('click', toggleSidebarCollapse);
    }
    
    // Close overlay
    if (overlay) {
        overlay.addEventListener('click', () => {
            sidebar.classList.remove('open');
            overlay.classList.remove('show');
        });
    }
    
    // Handle window resize
    window.addEventListener('resize', () => {
        if (isDesktop() && sidebar.classList.contains('open')) {
            sidebar.classList.remove('open');
            overlay.classList.remove('show');
        }
        if (!isDesktop() && sidebar.classList.contains('collapsed')) {
            sidebar.classList.remove('collapsed');
            mainWrap.classList.remove('sidebar-collapsed');
        }
    });
})();
</script>

<script>
// Generic toggle handler for buttons with .toggle-password
document.addEventListener('click', function(e){
  var btn = e.target.closest('.toggle-password');
  if (!btn) return;
  var selector = btn.getAttribute('data-target');
  var input = selector ? document.querySelector(selector) : btn.parentNode.querySelector('input[type="password"], input[type="text"]');
  if (!input) return;
  if (input.type === 'password') {
    input.type = 'text';
    var icon = btn.querySelector('i');
    if (icon) {
      if (icon.classList.contains('bi')) { icon.classList.remove('bi-eye'); icon.classList.add('bi-eye-slash'); }
      if (icon.classList.contains('fa')) { icon.classList.remove('fa-eye'); icon.classList.add('fa-eye-slash'); }
    }
  } else {
    input.type = 'password';
    var icon = btn.querySelector('i');
    if (icon) {
      if (icon.classList.contains('bi')) { icon.classList.remove('bi-eye-slash'); icon.classList.add('bi-eye'); }
      if (icon.classList.contains('fa')) { icon.classList.remove('fa-eye-slash'); icon.classList.add('fa-eye'); }
    }
  }
});
</script>

<script>
// Theme Management with System Preference Detection
(function() {
    const themeKey = 'techfix-theme';
    const toggle = document.getElementById('themeToggle');
    
    // Detect system preference
    function getSystemTheme() {
        if (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) {
            return 'dark';
        }
        return 'light';
    }
    
    // Set theme
    function setTheme(theme) {
        document.documentElement.dataset.theme = theme;
        localStorage.setItem(themeKey, theme);
        if (toggle) {
            toggle.textContent = theme === 'dark' ? 'Light' : 'Dark';
            toggle.setAttribute('title', theme === 'dark' ? 'Switch to light mode' : 'Switch to dark mode');
        }
    }
    
    // Get saved or system theme
    function getTheme() {
        const saved = localStorage.getItem(themeKey);
        if (saved) return saved;
        return getSystemTheme();
    }
    
    // Initialize
    const currentTheme = getTheme();
    setTheme(currentTheme);
    
    // Toggle button
    if (toggle) {
        toggle.addEventListener('click', () => {
            const newTheme = document.documentElement.dataset.theme === 'dark' ? 'light' : 'dark';
            setTheme(newTheme);
        });
    }
    
    // Listen for system theme change
    if (window.matchMedia) {
        window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', (e) => {
            // Only auto-switch if no user preference is saved
            if (!localStorage.getItem(themeKey)) {
                setTheme(e.matches ? 'dark' : 'light');
            }
        });
    }
})();
</script>

<script>
// Real-time notification badge polling
(function() {
    const badge = document.getElementById('unreadBadge');
    const bell = document.getElementById('notificationBell');
    
    function updateNotificationCount() {
        fetch('{{ route("notifications.index") }}?api=1', {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(r => r.json())
        .then(data => {
            const count = data.unread_count || 0;
            if (count > 0) {
                badge.textContent = count > 9 ? '9+' : count;
                badge.style.display = 'block';
            } else {
                badge.style.display = 'none';
            }
        })
        .catch(e => console.log('Notification polling failed', e));
    }
    
    // Check immediately and then every 5 seconds
    updateNotificationCount();
    setInterval(updateNotificationCount, 5000);
})();
</script>

@stack('scripts')


<script>
// Attach show/hide password toggles to all password inputs
(function(){
  function attachToggles(){
    document.querySelectorAll('input[type="password"]').forEach(function(input){
      if (input.dataset.pwToggleAttached) return;

      var parent = input.parentNode;
      var wrapper = null;

      // If input is already inside a common wrapper such as input-group, form-floating or a label,
      // reuse that parent rather than moving the input node.
      try{
        var tag = parent && parent.tagName ? parent.tagName.toUpperCase() : '';
        var parentClasses = parent && parent.classList ? parent.classList : [];
        if (parent && (parentClasses.contains('input-group') || parentClasses.contains('form-floating') || tag === 'LABEL' || parentClasses.contains('pw-field-wrapper'))) {
          wrapper = parent;
          wrapper.classList.add('pw-field-wrapper');
        }
      } catch(e){ /* ignore DOM quirks */ }

      // otherwise create a wrapper and move the input inside it
      if (!wrapper) {
        wrapper = document.createElement('div');
        wrapper.className = 'pw-field-wrapper';
        if (input.parentNode) {
          input.parentNode.insertBefore(wrapper, input);
          wrapper.appendChild(input);
        }
      }

      var btn = document.createElement('button');
      btn.type = 'button';
      btn.className = 'pw-toggle-btn';
      btn.setAttribute('aria-label','Show password');
      btn.innerHTML = '<i class="bi bi-eye"></i>';
      btn.addEventListener('click', function(e){
        e.preventDefault();
        if (input.type === 'password'){
          input.type = 'text';
          btn.innerHTML = '<i class="bi bi-eye-slash"></i>';
          btn.setAttribute('aria-label','Hide password');
        } else {
          input.type = 'password';
          btn.innerHTML = '<i class="bi bi-eye"></i>';
          btn.setAttribute('aria-label','Show password');
        }
        input.focus();
      });
      wrapper.appendChild(btn);
      input.dataset.pwToggleAttached = '1';
    });
  }

  // run on DOM ready
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', attachToggles);
  else attachToggles();

  // In case inputs are added dynamically later, observe the body
  var observer = new MutationObserver(function(){ attachToggles(); });
  observer.observe(document.body, { childList: true, subtree: true });
})();
</script>


<script>
let deferredPrompt;
window.addEventListener('beforeinstallprompt', (e) => {
    e.preventDefault();
    deferredPrompt = e;
    setTimeout(() => {
        const banner = document.getElementById('installBanner');
        if (banner) banner.style.display = 'block';
    }, 3000);
});

function installApp() {
    if (deferredPrompt) {
        deferredPrompt.prompt();
        deferredPrompt.userChoice.then((choice) => {
            if (choice.outcome === 'accepted') {
                console.log('User accepted install');
            }
            deferredPrompt = null;
            document.getElementById('installBanner').style.display = 'none';
        });
    }
}
</script>

<style>
#installBanner {
    position: fixed;
    bottom: 0;
    left: 0;
    right: 0;
    background: #06BBCC;
    color: white;
    padding: 15px;
    text-align: center;
    display: none;
    z-index: 9999;
}
#installBanner button {
    background: white;
    color: #06BBCC;
    border: none;
    padding: 8px 20px;
    margin-left: 10px;
    border-radius: 5px;
    cursor: pointer;
}
</style>

<div id="installBanner">
    <span>📱 Install TechFix App</span>
    <button onclick="installApp()">Install</button>
</div>

</body>
</html>

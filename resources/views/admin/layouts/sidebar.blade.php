<nav class="sidebar" id="adminSidebar">
  <div class="sidebar-brand">
    <a href="{{ route('home') }}">
      <i class="bi bi-wrench-adjustable-circle-fill"></i>
      <span class="brand-text">Tech<span>Fix</span></span>
    </a>
  </div>
  <div class="p-2 pt-3">
    <div class="nav-section">Overview</div>
    <a href="{{ route('admin.dashboard') }}" class="nav-link @active('admin/dashboard')" data-label="Dashboard">
      <i class="bi bi-speedometer2"></i> <span>Dashboard</span>
    </a>

    <div class="nav-section">Management</div>
    <a href="{{ route('admin.technicians') }}" class="nav-link @active('admin/technicians')" data-label="Technicians">
      <i class="bi bi-person-gear"></i> <span>Technicians</span>
    </a>
    <a href="{{ route('admin.technicians.pending') }}" class="nav-link @active('admin/technicians/pending')" data-label="Pending Technicians">
      <i class="bi bi-clock-history"></i> <span>Pending Technicians</span>
      @php $pending_techs = \App\Models\User::where('role','technician')->where('is_verified',false)->count(); @endphp
      @if($pending_techs)<span class="badge bg-danger ms-auto">{{$pending_techs}}</span>@endif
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

    <div class="nav-section">Financial</div>
    <a href="{{ route('admin.subscriptions') }}" class="nav-link @active('admin/subscriptions')" data-label="Subscriptions">
      <i class="bi bi-credit-card"></i> <span>Subscriptions</span>
      @php $pending_subs = \App\Models\Subscription::where('status','pending')->count(); @endphp
      @if($pending_subs)<span class="badge bg-warning ms-auto">{{$pending_subs}}</span>@endif
    </a>
    <a href="{{ route('admin.refunds') }}" class="nav-link @active('admin/refunds')" data-label="Refunds">
      <i class="bi bi-arrow-counterclockwise"></i> <span>Refunds</span>
      @php $pending_refunds = \App\Models\Refund::where('status','pending')->count(); @endphp
      @if($pending_refunds)<span class="badge bg-warning ms-auto">{{$pending_refunds}}</span>@endif
    </a>
    <a href="{{ route('admin.commissions') }}" class="nav-link @active('admin/commissions')" data-label="Commissions">
      <i class="bi bi-percent"></i> <span>Commissions</span>
    </a>

    <div class="nav-section">Analytics</div>
    <a href="{{ route('admin.statistics') }}" class="nav-link @active('admin/statistics')" data-label="Statistics">
      <i class="bi bi-graph-up-arrow"></i> <span>Statistics</span>
    </a>
    <a href="{{ route('admin.export') }}" class="nav-link @active('admin/export')" data-label="Reports">
      <i class="bi bi-download"></i> <span>Export Report</span>
    </a>

    <div class="nav-section">System</div>
    <a href="{{ route('admin.settings') }}" class="nav-link @active('admin/settings')" data-label="Settings">
      <i class="bi bi-gear-fill"></i> <span>Settings</span>
    </a>
  </div>

  <div class="p-2 mt-auto border-top border-secondary mx-2 mb-3">
    <div class="d-flex align-items-center gap-2 p-2">
      <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center text-white fw-bold" style="width:36px;height:36px;font-size:.85rem;background:var(--tf-primary)!important;">
        {{ strtoupper(substr(auth()->user()->name,0,1)) }}
      </div>
      <div class="flex-1 overflow-hidden">
        <div class="text-white fw-semibold small text-truncate">{{ auth()->user()->name }}</div>
        <div style="color:rgba(255,255,255,.5);font-size:.72rem">Administrator</div>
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
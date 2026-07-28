<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') – TechFix</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
          --tf-primary: #06BBCC;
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

        .sidebar.collapsed { width: var(--tf-sidebar-collapsed); }

        .sidebar-brand { padding: 1.5rem 1rem; border-bottom: 1px solid rgba(255,255,255,.06); display:flex; align-items:center; gap:1rem; }
        .sidebar-brand a { color:#fff; text-decoration:none; font-size:1.2rem; font-weight:800; display:flex; gap:.5rem; align-items:center; }
        .sidebar-brand span { color: var(--tf-primary); }

        .main-wrap { margin-left: var(--tf-sidebar); min-height:100vh; display:flex; flex-direction:column; transition: margin-left .3s; }
        .main-wrap.sidebar-collapsed { margin-left: var(--tf-sidebar-collapsed); }

        .top-navbar { background: var(--tf-surface); border-bottom:1px solid var(--tf-border); padding:1rem 1.25rem; display:flex; align-items:center; justify-content:space-between; position:sticky; top:0; z-index:900; }
        .content-area { padding:1.25rem; }

        .card { border:none; border-radius:12px; box-shadow:0 6px 18px rgba(15,23,42,.06); background:var(--tf-surface); }
        .page-title { font-size:1.25rem; font-weight:700; color:var(--tf-text); }

        .nav-section { padding:.75rem 1rem .25rem; font-size:.65rem; text-transform:uppercase; color:rgba(255,255,255,.4); font-weight:600; }
        .nav-link { color:rgba(255,255,255,.85); padding:.65rem 1rem; border-radius:8px; margin:.25rem .5rem; display:flex; gap:.75rem; align-items:center; }
        .nav-link i { min-width:1.1rem; }
        .nav-link:hover, .nav-link.active { background:var(--tf-primary); color:#fff; }

        .notification-bell { position:relative; cursor:pointer; }
        .notification-badge { position:absolute; top:-6px; right:-6px; background:#dc3545; color:#fff; font-size:.6rem; padding:.2rem .4rem; border-radius:50%; min-width:18px; text-align:center; }
        .notification-dropdown { position:absolute; right:0; top:100%; background:var(--tf-surface); border:1px solid var(--tf-border); border-radius:8px; width:320px; max-height:400px; overflow-y:auto; box-shadow:0 4px 12px rgba(0,0,0,.12); z-index:1000; margin-top:8px; }
        .notification-item { padding:12px 15px; border-bottom:1px solid var(--tf-border); cursor:pointer; transition:.2s; }
        .notification-item:hover { background:var(--tf-surface-muted); }
        .notification-item.unread { background:rgba(6,187,204,.08); }
        .notification-item-title { font-size:.85rem; font-weight:600; color:var(--tf-text); }
        .notification-item-time { font-size:.75rem; color:var(--tf-text-muted); margin-top:4px; }
        .notification-empty { padding:20px; text-align:center; color:var(--tf-text-muted); }

        .sidebar-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.45);
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.3s ease, visibility 0.3s ease;
            z-index: 999;
        }
        .sidebar-overlay.open {
            opacity: 1;
            visibility: visible;
        }

        [data-theme='dark'] { --tf-bg:#0f172a; --tf-surface:#1a2642; --tf-surface-muted:#141d2f; --tf-text:#e2e8f0; --tf-text-muted:#cbd5e1; --tf-border:rgba(226,232,240,.1); }
        [data-theme='dark'] body { background:var(--tf-bg); color:var(--tf-text); }
        [data-theme='dark'] .sidebar { background:#0a1220; }
        [data-theme='dark'] .card { background:var(--tf-surface); }
        [data-theme='dark'] .top-navbar { background:var(--tf-surface); }
        [data-theme='dark'] .card-header { background:var(--tf-surface-muted); }
        [data-theme='dark'] .form-control, [data-theme='dark'] .form-select { background:var(--tf-surface-muted); color:var(--tf-text); border-color:var(--tf-border); }
        [data-theme='dark'] .table { color:var(--tf-text); }
        [data-theme='dark'] .table thead th { background:var(--tf-surface-muted); color:var(--tf-text-muted); }

        @media (max-width: 992px) {
            .main-wrap { margin-left:0; }
            .sidebar { transform:translateX(-100%); }
            .sidebar.open { transform:translateX(0); }
            .sidebar-toggler { display:inline-flex; }
        }
    </style>
    @stack('styles')
</head>
<body>
    @include('admin.layouts.sidebar')
    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>

    <div class="main-wrap" id="mainWrap">
        <div class="top-navbar">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-sm btn-outline-secondary sidebar-toggler" id="sidebarToggle">
                    <i class="bi bi-list"></i>
                </button>
                <h4 class="mb-0 page-title">@yield('page-title','Dashboard')</h4>
            </div>
            <div class="d-flex align-items-center gap-3">
                <div class="position-relative language-switcher" id="adminLanguageSwitcher">
                    <button class="btn btn-sm btn-outline-secondary border-0" id="adminLanguageSwitcherBtn" title="Language">
                        <i class="bi bi-globe"></i>
                    </button>
                    <div class="language-switcher-menu" id="adminLanguageSwitcherMenu" style="display:none;">
                        <div style="padding:8px 12px; font-weight:600; font-size:.9rem; border-bottom:1px solid var(--tf-border);">Language</div>
                        <a href="{{ route('locale.set', 'en') }}" class="language-switcher-item {{ app()->getLocale() === 'en' ? 'active' : '' }}">
                            <span>🇬🇧</span> {{ __('messages.english') }}
                        </a>
                        <a href="{{ route('locale.set', 'fr') }}" class="language-switcher-item {{ app()->getLocale() === 'fr' ? 'active' : '' }}">
                            <span>🇫🇷</span> {{ __('messages.french') }}
                        </a>
                    </div>
                </div>
                <div class="position-relative notification-bell" id="notificationBell">
                    <button class="btn btn-sm btn-outline-secondary border-0" title="Notifications">
                        <i class="bi bi-bell-fill"></i>
                    </button>
                    <span class="notification-badge" id="notificationCount" style="display:none;">0</span>
                    <div class="notification-dropdown" id="notificationDropdown" style="display:none;">
                        <div style="padding:10px 15px; border-bottom:1px solid var(--tf-border); font-weight:600; font-size:.9rem;">{{ __('messages.notifications') }}</div>
                        <div id="notificationList">
                            <div class="notification-empty">{{ __('messages.no_notifications') }}</div>
                        </div>
                        <div style="padding:10px 15px; border-top:1px solid var(--tf-border); text-align:center;">
                            <a href="#" class="text-decoration-none small">{{ __('messages.view_all') }}</a>
                        </div>
                    </div>
                </div>
                <button class="btn btn-sm btn-outline-secondary border-0" id="themeToggle" title="Toggle Theme">
                    <i class="bi bi-moon-fill"></i>
                </button>
                <span class="badge bg-dark">{{ auth()->user()->name }}</span>
            </div>
        </div>

        <div class="content-area">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('warning'))
                <div class="alert alert-warning alert-dismissible fade show">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('warning') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    <i class="bi bi-x-circle-fill me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')

    <script>
    // ─── Theme Toggle ───────────────────────────────
    const themeToggle = document.getElementById('themeToggle');
    const html = document.documentElement;
    
    function setTheme(theme) {
        if (theme === 'dark') {
            html.setAttribute('data-theme', 'dark');
            themeToggle.querySelector('i').classList.remove('bi-moon-fill');
            themeToggle.querySelector('i').classList.add('bi-sun-fill');
        } else {
            html.removeAttribute('data-theme');
            themeToggle.querySelector('i').classList.remove('bi-sun-fill');
            themeToggle.querySelector('i').classList.add('bi-moon-fill');
        }
        localStorage.setItem('theme', theme);
    }
    
    const savedTheme = localStorage.getItem('theme') || 'light';
    setTheme(savedTheme);
    
    themeToggle?.addEventListener('click', function(e) {
        e.preventDefault();
        const currentTheme = html.getAttribute('data-theme') || 'light';
        setTheme(currentTheme === 'dark' ? 'light' : 'dark');
    });

    // ─── Language Switcher ──────────────────────────
    document.getElementById('adminLanguageSwitcherBtn')?.addEventListener('click', function(e) {
        e.preventDefault();
        e.stopPropagation();
        const menu = document.getElementById('adminLanguageSwitcherMenu');
        menu.style.display = menu.style.display === 'none' ? 'block' : 'none';
    });

    document.addEventListener('click', function(e) {
        const switcher = document.getElementById('adminLanguageSwitcher');
        if (!switcher?.contains(e.target)) {
            const menu = document.getElementById('adminLanguageSwitcherMenu');
            if (menu) menu.style.display = 'none';
        }
    });

    // ─── Notifications ──────────────────────────────
    const notificationBell = document.getElementById('notificationBell');
    const notificationDropdown = document.getElementById('notificationDropdown');
    const notificationList = document.getElementById('notificationList');
    const notificationCount = document.getElementById('notificationCount');
    
    // Mock notifications data (replace with real data from backend)
    const mockNotifications = [
        { id: 1, title: 'New booking pending approval', time: '5 minutes ago', unread: true },
        { id: 2, title: '2 new technician registrations', time: '15 minutes ago', unread: true },
        { id: 3, title: 'Payment processed successfully', time: '1 hour ago', unread: false },
    ];
    
    function renderNotifications() {
        const unreadCount = mockNotifications.filter(n => n.unread).length;
        
        if (unreadCount > 0) {
            notificationCount.textContent = unreadCount;
            notificationCount.style.display = 'block';
        } else {
            notificationCount.style.display = 'none';
        }
        
        if (mockNotifications.length === 0) {
            notificationList.innerHTML = '<div class="notification-empty">No notifications</div>';
        } else {
            notificationList.innerHTML = mockNotifications.map(n => `
                <div class="notification-item ${n.unread ? 'unread' : ''}">
                    <div class="notification-item-title">${n.title}</div>
                    <div class="notification-item-time">${n.time}</div>
                </div>
            `).join('');
        }
    }
    
    notificationBell?.addEventListener('click', function(e) {
        e.stopPropagation();
        notificationDropdown.style.display = notificationDropdown.style.display === 'none' ? 'block' : 'none';
    });
    
    document.addEventListener('click', function(e) {
        if (!notificationBell?.contains(e.target)) {
            notificationDropdown.style.display = 'none';
        }
    });
    
    // Initialize notifications on page load
    renderNotifications();

    // ─── Sidebar Toggle ─────────────────────────────
    const sidebarToggleBtn = document.getElementById('sidebarToggle');
    const sidebar = document.getElementById('adminSidebar') || document.getElementById('sidebar');
    const mainWrap = document.getElementById('mainWrap') || document.querySelector('.main-wrap');
    const sidebarOverlay = document.getElementById('sidebarOverlay');

    function closeMobileSidebar() {
        sidebar?.classList.remove('open');
        sidebarOverlay?.classList.remove('open');
    }

    function toggleSidebar() {
        if (window.innerWidth <= 992) {
            sidebar?.classList.toggle('open');
            sidebarOverlay?.classList.toggle('open');
            return;
        }

        if (sidebar) { sidebar.classList.toggle('collapsed'); }
        if (mainWrap) { mainWrap.classList.toggle('sidebar-collapsed'); }
        localStorage.setItem('sidebarCollapsed', sidebar && sidebar.classList.contains('collapsed'));
    }

    sidebarToggleBtn?.addEventListener('click', function() {
        toggleSidebar();
    });

    sidebarOverlay?.addEventListener('click', function() {
        closeMobileSidebar();
    });

    if (window.innerWidth > 992 && localStorage.getItem('sidebarCollapsed') === 'true') {
        if (sidebar) sidebar.classList.add('collapsed');
        if (mainWrap) mainWrap.classList.add('sidebar-collapsed');
    }
    </script>
</body>
</html>

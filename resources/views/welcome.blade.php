<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechFix - {{ __('messages.welcome_subtitle') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        :root {
            --tf-bg: #f8fbff;
            --tf-text: #152238;
            --tf-muted: #5a6e8a;
            --tf-surface: #ffffff;
            --tf-surface-alt: #f5f8ff;
            --tf-border: rgba(15,23,42,.08);
            --tf-primary: #06BBCC;
            --tf-primary-dark: #0891b2;
            --tf-dark: #0e1726;
            --tf-black: #111827;
        }
        body {
            font-family: 'Inter', sans-serif;
            overflow-x: hidden;
            background: var(--tf-bg);
            color: var(--tf-text);
        }
        
        /* Top Bar */
        .top-bar {
            background: var(--tf-dark);
            color: white;
            padding: 8px 0;
            font-size: 13px;
        }
        .top-bar a {
            color: var(--tf-primary);
            text-decoration: none;
        }
        .top-bar a:hover {
            text-decoration: underline;
        }
        
        /* Navbar */
        .navbar {
            background: var(--tf-surface);
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            padding: 15px 0;
        }
        .navbar-brand {
            font-weight: 800;
            font-size: 28px;
            color: var(--tf-black);
        }
        .navbar-brand span {
            color: var(--tf-primary);
        }
        .nav-link {
            font-weight: 500;
            color: var(--tf-text);
            margin: 0 10px;
        }
        .nav-link:hover {
            color: var(--tf-primary);
        }
        .btn-outline-primary {
            border-radius: 1rem;
            padding: 0.85rem 2rem;
            border: 1px solid var(--tf-primary);
            color: var(--tf-primary);
            font-weight: 700;
            background: transparent;
            transition: background 0.2s ease, color 0.2s ease, transform 0.2s ease;
        }
        .btn-outline-primary:hover {
            background: rgba(6, 187, 204, 0.12);
            color: var(--tf-black);
            transform: translateY(-1px);
        }
        .btn-primary {
            background: linear-gradient(135deg, var(--tf-primary), var(--tf-primary-dark));
            border: 1px solid transparent;
            border-radius: 1rem;
            padding: 0.95rem 2.4rem;
            font-weight: 700;
            color: white;
            box-shadow: 0 18px 35px rgba(6, 187, 204, 0.18);
            transition: transform 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
        }
        .btn-primary:hover {
            background: linear-gradient(135deg, #05a5b7, #067a8d);
            transform: translateY(-1px);
            box-shadow: 0 20px 40px rgba(6, 187, 204, 0.22);
        }

        [data-theme='dark'] {
            --tf-bg: #060a17;
            --tf-text: #f3f5ff;
            --tf-muted: #a8b5d2;
            --tf-surface: #0f172a;
            --tf-surface-alt: #111b38;
            --tf-border: rgba(255,255,255,.08);
            --tf-primary: #3dd1ff;
            --tf-primary-dark: #0fb7d9;
            --tf-dark: #020617;
            --tf-black: #eef2ff;
        }
        [data-theme='dark'] body {
            background: var(--tf-bg);
            color: var(--tf-text);
        }
        [data-theme='dark'] .top-bar {
            background: #050816;
        }
        [data-theme='dark'] .navbar {
            background: #0d172b;
            box-shadow: 0 2px 15px rgba(0,0,0,0.3);
        }
        [data-theme='dark'] .navbar-brand {
            color: #eef2ff;
        }
        [data-theme='dark'] .nav-link {
            color: #cbd5e1;
        }
        [data-theme='dark'] .nav-link:hover {
            color: var(--tf-primary);
        }
        [data-theme='dark'] .btn-outline-primary {
            border-radius: 1rem;
            padding: 0.85rem 2rem;
            border: 1px solid rgba(61, 209, 255, 0.9);
            color: #cbd5e1;
            background: rgba(255, 255, 255, 0.04);
            transition: background 0.2s ease, color 0.2s ease, transform 0.2s ease;
        }
        [data-theme='dark'] .btn-outline-primary:hover {
            background: rgba(61, 209, 255, 0.18);
            color: #fff;
            transform: translateY(-1px);
        }
        [data-theme='dark'] .btn-primary {
            background: linear-gradient(135deg, var(--tf-primary), var(--tf-primary-dark));
            border: 1px solid transparent;
            border-radius: 1rem;
            color: #fff;
            box-shadow: 0 18px 35px rgba(61, 209, 255, 0.22);
        }
        [data-theme='dark'] .search-box,
        [data-theme='dark'] .category-card,
        [data-theme='dark'] .step-card,
        [data-theme='dark'] .stats-section,
        [data-theme='dark'] footer {
            background: #0b1125;
        }
        [data-theme='dark'] .hero {
            background: linear-gradient(135deg, #091124 0%, #020617 100%);
        }
        [data-theme='dark'] .hero h1,
        [data-theme='dark'] .hero p,
        [data-theme='dark'] .hero .highlight,
        [data-theme='dark'] .hero .highlight i {
            color: #eef2ff;
        }
        [data-theme='dark'] .hero .highlight {
            background: rgba(61,209,255,.15);
        }
        [data-theme='dark'] .search-box {
            background: #0e172a;
            box-shadow: 0 10px 30px rgba(0,0,0,0.4);
        }
        [data-theme='dark'] .search-box input {
            background: #091126;
            color: #eef2ff;
            border-color: #1b2a4c;
        }
        [data-theme='dark'] .search-box input::placeholder {
            color: rgba(255,255,255,.55);
        }
        [data-theme='dark'] .search-box button {
            background: linear-gradient(135deg, var(--tf-primary), var(--tf-primary-dark));
            color: #fff;
        }
        [data-theme='dark'] .stats-section {
            background: #0c172a;
            box-shadow: 0 5px 20px rgba(0,0,0,0.35);
        }
        [data-theme='dark'] .stat-item {
            color: #eef2ff;
        }
        [data-theme='dark'] .stat-number {
            color: var(--tf-primary);
        }
        [data-theme='dark'] .section-title,
        [data-theme='dark'] .text-muted,
        [data-theme='dark'] .footer-links a,
        [data-theme='dark'] footer h4,
        [data-theme='dark'] .footer-links li,
        [data-theme='dark'] .category-card,
        [data-theme='dark'] .step-card {
            color: #eef2ff;
        }
        [data-theme='dark'] .section-title {
            color: #eef2ff;
        }
        [data-theme='dark'] .text-muted {
            color: var(--tf-muted) !important;
        }
        [data-theme='dark'] .category-card {
            background: #0d1730;
            box-shadow: 0 10px 30px rgba(0,0,0,0.35);
        }
        [data-theme='dark'] .category-card i {
            color: var(--tf-primary);
        }
        [data-theme='dark'] a.category-card-link:hover .category-card {
            background: linear-gradient(135deg, var(--tf-primary), var(--tf-primary-dark));
            color: white;
        }
        [data-theme='dark'] .step-card {
            background: #0d1730;
            box-shadow: 0 10px 30px rgba(0,0,0,0.35);
        }
        [data-theme='dark'] .step-icon {
            background: linear-gradient(135deg, var(--tf-primary), var(--tf-primary-dark));
        }
        [data-theme='dark'] footer {
            background: #040816;
            color: #cbd5e1;
        }
        [data-theme='dark'] .footer-links a {
            color: #a8b5d2;
        }
        [data-theme='dark'] .footer-links a:hover {
            color: var(--tf-primary);
        }
        [data-theme='dark'] .social-icons a {
            background: rgba(255,255,255,0.08);
            color: #eef2ff;
        }
        [data-theme='dark'] .language-switcher-btn {
            background: #0f172a;
            border-color: rgba(255,255,255,.12);
            color: #eef2ff;
        }
        [data-theme='dark'] .language-switcher-menu {
            background: #0b1125;
            border-color: rgba(255,255,255,.12);
        }
        [data-theme='dark'] .language-switcher-item:hover {
            background: rgba(61,209,255,.1);
        }
        [data-theme='dark'] .language-switcher-item.active {
            background: rgba(61,209,255,.16);
            color: var(--tf-primary);
        }
        [data-theme='dark'] .top-bar {
            background: #050816;
            color: #cbd5e1;
        }
        [data-theme='dark'] .top-bar a {
            color: #cbd5e1;
        }
        [data-theme='dark'] .navbar {
            background: #050816;
            border-bottom: 1px solid rgba(255,255,255,.08);
        }
        [data-theme='dark'] .navbar .nav-link,
        [data-theme='dark'] .navbar .navbar-brand {
            color: #eef2ff;
        }
        [data-theme='dark'] .navbar .nav-link:hover,
        [data-theme='dark'] .navbar .nav-link.active {
            color: var(--tf-primary);
        }
        [data-theme='dark'] .btn-outline-primary {
            border-radius: 1rem;
            padding: 0.85rem 2rem;
            border: 1px solid rgba(255, 255, 255, 0.25);
            color: #eef2ff;
            background: rgba(255, 255, 255, 0.04);
        }
        [data-theme='dark'] .btn-outline-primary:hover {
            background: rgba(61, 209, 255, 0.18);
            border-color: rgba(61, 209, 255, 0.3);
            color: #fff;
            transform: translateY(-1px);
        }

        /* Language Switcher */
        .language-switcher { position: relative; }
        .language-switcher .dropdown-toggle::after { display: none; }
        .language-switcher-btn { background: white; border: 1px solid #ddd; border-radius: 6px; padding: 6px 12px; font-size: 13px; cursor: pointer; display: flex; align-items: center; gap: 6px; }
        .language-switcher-btn:hover { border-color: #06BBCC; }
        .language-switcher-menu { position: absolute; top: 100%; right: 0; background: white; border: 1px solid #ddd; border-radius: 6px; box-shadow: 0 4px 12px rgba(0,0,0,.1); min-width: 120px; z-index: 1000; margin-top: 4px; display: none; }
        .language-switcher-menu.show { display: block; }
        .language-switcher-item { padding: 8px 16px; cursor: pointer; display: flex; align-items: center; gap: 8px; font-size: 13px; }
        .language-switcher-item:hover { background: #f5f5f5; }
        .language-switcher-item.active { background: rgba(6,187,204,.1); color: #06BBCC; font-weight: 600; }
        
        /* Hero Section */
        .hero {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 80px 0;
            position: relative;
            overflow: hidden;
        }
        .hero h1 {
            font-size: 48px;
            font-weight: 800;
            margin-bottom: 20px;
        }
        .highlight {
            background: rgba(255,255,255,0.2);
            padding: 5px 15px;
            border-radius: 50px;
            display: inline-block;
            font-size: 14px;
            margin-bottom: 20px;
        }
        .search-box {
            background: white;
            border-radius: 60px;
            padding: 8px;
            margin-top: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        .search-box input {
            border: none;
            padding: 15px 20px;
            border-radius: 60px;
            width: 100%;
        }
        .search-box input:focus {
            outline: none;
        }
        .search-box button {
            background: #06BBCC;
            border: none;
            border-radius: 50px;
            padding: 12px 30px;
            font-weight: 600;
            width: 100%;
        }
        
        /* Stats Section */
        .stats-section {
            background: white;
            padding: 40px 0;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }
        .stat-item {
            text-align: center;
        }
        .stat-number {
            font-size: 32px;
            font-weight: 800;
            color: #06BBCC;
        }
        
        /* Service Categories */
        .section-title {
            font-size: 32px;
            font-weight: 800;
            margin-bottom: 15px;
        }
        a.category-card-link {
            text-decoration: none;
            color: inherit;
            display: block;
        }
        .category-card {
            background: white;
            border-radius: 15px;
            padding: 20px;
            text-align: center;
            transition: all 0.3s;
            cursor: pointer;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            margin-bottom: 20px;
            height: 100%;
        }
        a.category-card-link:hover .category-card {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            background: linear-gradient(135deg, #06BBCC, #0891b2);
            color: white;
        }
        .category-card i {
            font-size: 40px;
            margin-bottom: 15px;
            color: #06BBCC;
        }
        a.category-card-link:hover .category-card i {
            color: white;
        }
        a.step-card-link {
            text-decoration: none;
            color: inherit;
            display: block;
            height: 100%;
        }
        a.step-card-link:hover .step-card {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(6,187,204,0.15);
        }
        
        /* How It Works */
        .step-card {
            text-align: center;
            padding: 30px;
            background: white;
            border-radius: 20px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            transition: transform 0.3s;
        }
        .step-card:hover {
            transform: translateY(-5px);
        }
        .step-icon {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, #06BBCC, #0891b2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
        }
        .step-icon i {
            font-size: 30px;
            color: white;
        }
        
        /* Footer */
        footer {
            background: #0a0e27;
            color: white;
            padding: 50px 0 20px;
            margin-top: 50px;
        }
        .footer-links {
            list-style: none;
            padding: 0;
        }
        .footer-links li {
            margin-bottom: 10px;
        }
        .footer-links a {
            color: #aaa;
            text-decoration: none;
        }
        .footer-links a:hover {
            color: #06BBCC;
        }
        .social-icons a {
            color: white;
            background: rgba(255,255,255,0.1);
            width: 35px;
            height: 35px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            margin-right: 10px;
            transition: all 0.3s;
        }
        .social-icons a:hover {
            background: #06BBCC;
            transform: translateY(-3px);
        }
        
        @media (max-width: 768px) {
            .hero h1 {
                font-size: 32px;
            }
            .search-box {
                border-radius: 20px;
            }
        }
    </style>
</head>
<body>

<!-- Top Bar -->
<div class="top-bar">
    <div class="container">
        <div class="row">
            <div class="col-md-6 text-center text-md-start">
                <span><i class="fas fa-phone-alt me-2"></i> +237 652 801 865</span>
                <span class="ms-3"><i class="fas fa-envelope me-2"></i> jordandongmo93@gmail.com</span>
            </div>
            <div class="col-md-6 text-center text-md-end">
                <a href="#" class="me-3"><i class="fab fa-facebook-f"></i></a>
                <a href="#" class="me-3"><i class="fab fa-twitter"></i></a>
                <a href="#" class="me-3"><i class="fab fa-linkedin-in"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
            </div>
        </div>
    </div>
</div>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
        <a class="navbar-brand" href="{{ route('welcome') }}">
            <i class="fas fa-wrench me-2" style="color: #06BBCC;"></i>
            Tech<span style="color: #06BBCC;">Fix</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item"><a class="nav-link" href="{{ route('welcome') }}">{{ __('messages.home') }}</a></li>
                <li class="nav-item"><a class="nav-link" href="#services">{{ __('messages.services') }}</a></li>
                <li class="nav-item"><a class="nav-link" href="#how-it-works">{{ __('messages.how_it_works') }}</a></li>
                <li class="nav-item"><a class="nav-link" href="#contact">{{ __('messages.contact') }}</a></li>
            </ul>
            <div class="d-flex gap-2 align-items-center">
                <!-- Language Switcher -->
                <div class="language-switcher">
                    <button class="language-switcher-btn" id="languageSwitcherBtn">
                        <i class="bi bi-globe"></i> 
                        <span id="currentLang">{{ app()->getLocale() === 'fr' ? '🇫🇷 FR' : '🇬🇧 EN' }}</span>
                    </button>
                    <div class="language-switcher-menu" id="languageSwitcherMenu">
                        <a href="{{ route('locale.set', 'en') }}" class="language-switcher-item {{ app()->getLocale() === 'en' ? 'active' : '' }}">
                            <span>🇬🇧</span> {{ __('messages.english') }}
                        </a>
                        <a href="{{ route('locale.set', 'fr') }}" class="language-switcher-item {{ app()->getLocale() === 'fr' ? 'active' : '' }}">
                            <span>🇫🇷</span> {{ __('messages.french') }}
                        </a>
                    </div>
                </div>
                <button class="btn btn-outline-primary" id="themeToggle" title="{{ __('messages.toggle_theme') }}">
                    <i class="bi bi-moon-fill"></i>
                </button>
                
                @auth
                    <a href="{{ url('/dashboard') }}" class="btn btn-outline-primary">{{ __('messages.login') }}</a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline-primary">{{ __('messages.login') }}</a>
                    <a href="{{ route('register') }}" class="btn btn-primary">{{ __('messages.get_started') }}</a>
                @endauth
            </div>
        </div>
    </div>
</nav>

<!-- Hero Section -->
<section class="hero">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <div class="highlight">
                    <i class="fas fa-check-circle me-1"></i> {{ __('messages.trusted_platform') }}
                </div>
                <h1>{{ __('messages.hero_title') }} <span style="color: #FFD700;">{{ __('messages.hero_title_suffix') }}</span></h1>
                <p class="lead mb-4">{{ __('messages.hero_subtitle') }}</p>
                
                <!-- Search Box -->
                <form class="search-box" action="{{ route('technicians.browse') }}" method="GET">
                    <div class="row g-0">
                        <div class="col-md-8">
                            <input type="text" name="search" class="form-control border-0" placeholder="{{ __('messages.search_placeholder') }}" value="{{ request('search') }}">
                        </div>
                        <div class="col-md-4">
                            <button type="submit" class="btn btn-primary w-100"><i class="fas fa-search me-2"></i> {{ __('messages.search') }}</button>
                        </div>
                    </div>
                </form>
                
                <!-- Popular home construction services -->
                <div class="mt-4">
                    <small class="opacity-75">{{ __('messages.popular') }}</small>
                    @php $popular = $topServices ?? $homeCategories ?? collect(); @endphp
                    @if($popular->isNotEmpty())
                        @foreach($popular->take(12) as $cat)
                            <a href="{{ route('technicians.browse', ['category' => $cat->slug]) }}" class="badge bg-white text-dark me-2 mb-2 p-2 text-decoration-none">{{ $cat->name }}</a>
                        @endforeach
                    @else
                        <a href="{{ route('technicians.browse', ['category' => 'plumbing']) }}" class="badge bg-white text-dark me-2 p-2 text-decoration-none">{{ __('messages.plumbing') }}</a>
                        <a href="{{ route('technicians.browse', ['category' => 'electrical']) }}" class="badge bg-white text-dark me-2 p-2 text-decoration-none">{{ __('messages.electrical') }}</a>
                        <a href="{{ route('technicians.browse', ['category' => 'carpentry']) }}" class="badge bg-white text-dark me-2 p-2 text-decoration-none">{{ __('messages.carpentry') }}</a>
                    @endif
                </div>
            </div>
            <div class="col-lg-5 text-center d-none d-lg-block">
                <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" alt="Hero Image" style="width: 80%; opacity: 0.9;">
            </div>
        </div>
    </div>
</section>

<!-- Statistics Section -->
<section class="stats-section">
    <div class="container">
        <div class="row">
            <div class="col-md-3 col-6 mb-3">
                <div class="stat-item">
                    <div class="stat-number">500+</div>
                    <div>{{ __('messages.verified_technicians') }}</div>
                </div>
            </div>
            <div class="col-md-3 col-6 mb-3">
                <div class="stat-item">
                    <div class="stat-number">10k+</div>
                    <div>{{ __('messages.happy_customers') }}</div>
                </div>
            </div>
            <div class="col-md-3 col-6 mb-3">
                <div class="stat-item">
                    <div class="stat-number">200+</div>
                    <div>{{ __('messages.services_offered') }}</div>
                </div>
            </div>
            <div class="col-md-3 col-6 mb-3">
                <div class="stat-item">
                    <div class="stat-number">24/7</div>
                    <div>{{ __('messages.support_available') }}</div>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- Services Section -->
<section id="services" class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">{{ __('messages.find_top_services') }}</h2>
            <p class="text-muted">{{ __('messages.services_intro') }}</p>
            <a href="{{ route('technicians.browse') }}" class="btn btn-primary mt-3">
                <i class="fas fa-search me-2"></i> {{ __('messages.browse_all_technicians') }}
            </a>
        </div>
        <div class="row g-4">
            @php $servicesToShow = $topServices ?? $homeCategories; @endphp
            @if($servicesToShow && $servicesToShow->isNotEmpty())
                @foreach($servicesToShow->take(10) as $category)
                <div class="col-6 col-md-3">
                    <a href="{{ route('technicians.browse', ['category' => $category->slug]) }}" class="category-card-link" title="View {{ $category->name }} technicians">
                        <div class="category-card">
                            <i class="{{ $category->iconClass() }}"></i>
                            <h6 class="mb-0">{{ $category->name }}</h6>
                            @if($category->description)
                            <p class="text-muted small mt-2">{{ Str::limit($category->description, 80) }}</p>
                            @endif
                        </div>
                    </a>
                </div>
                @endforeach
            @else
                <div class="col-12 text-center text-muted py-4">
                    <p>{{ __('messages.services_intro') }} <a href="{{ route('technicians.browse') }}">{{ __('messages.browse_all_technicians') }}</a></p>
                </div>
            @endif
        </div>
    </div>
</section>

<!-- How It Works -->
<section id="how-it-works" class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">{{ __('messages.how_it_works_title') }}</h2>
            <p class="text-muted">{{ __('messages.how_it_works_subtitle') }}</p>
        </div>
        <div class="row g-4">
            <div class="col-md-3">
                <a href="{{ route('register') }}" class="step-card-link">
                    <div class="step-card h-100">
                        <div class="step-icon mx-auto">
                            <i class="fas fa-user-plus"></i>
                        </div>
                        <h5>1. {{ __('messages.create_account') }}</h5>
                        <p class="text-muted">{{ __('messages.create_account_desc') }}</p>
                    </div>
                </a>
            </div>
            <div class="col-md-3">
                <a href="{{ route('technicians.browse') }}" class="step-card-link">
                    <div class="step-card h-100">
                        <div class="step-icon mx-auto">
                            <i class="fas fa-search"></i>
                        </div>
                        <h5>2. {{ __('messages.find_expert') }}</h5>
                        <p class="text-muted">{{ __('messages.find_expert_desc') }}</p>
                    </div>
                </a>
            </div>
            <div class="col-md-3">
                <a href="{{ auth()->check() && auth()->user()->isClient() ? route('client.technicians') : route('register') }}" class="step-card-link">
                    <div class="step-card h-100">
                        <div class="step-icon mx-auto">
                            <i class="fas fa-calendar-check"></i>
                        </div>
                        <h5>3. {{ __('messages.book_service') }}</h5>
                        <p class="text-muted">{{ __('messages.book_service_desc') }}</p>
                    </div>
                </a>
            </div>
            <div class="col-md-3">
                <a href="{{ auth()->check() ? (auth()->user()->isClient() ? route('client.bookings') : url('/dashboard')) : route('login') }}" class="step-card-link">
                    <div class="step-card h-100">
                        <div class="step-icon mx-auto">
                            <i class="fas fa-smile"></i>
                        </div>
                        <h5>4. {{ __('messages.enjoy_service') }}</h5>
                        <p class="text-muted">{{ __('messages.enjoy_service_desc') }}</p>
                    </div>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-5" style="background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);">
    <div class="container text-center">
        <h2 class="display-5 text-white mb-4">{{ __('messages.ready_to_get_started') }}</h2>
        <p class="lead text-white mb-4">{{ __('messages.cta_subtitle') }}</p>
        <a href="{{ route('register') }}" class="btn btn-primary btn-lg">{{ __('messages.create_free_account') }}</a>
    </div>
</section>

<!-- Footer -->
<footer id="contact">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4">
                <h4><i class="fas fa-wrench me-2" style="color: #06BBCC;"></i> Tech<span style="color: #06BBCC;">Fix</span></h4>
                <p class="text-muted mt-3">{{ __('messages.footer_intro') }}</p>
                <div class="social-icons">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-whatsapp"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                </div>
            </div>
            <div class="col-md-4">
                <h5>{{ __('messages.quick_links') }}</h5>
                <ul class="footer-links">
                    <li><a href="{{ route('welcome') }}">{{ __('messages.home') }}</a></li>
                    <li><a href="{{ route('welcome') }}#services">{{ __('messages.services') }}</a></li>
                    <li><a href="{{ route('welcome') }}#how-it-works">{{ __('messages.how_it_works') }}</a></li>
                    <li><a href="{{ route('register') }}?role=technician">{{ __('messages.become_technician') }}</a></li>
                    <li><a href="{{ route('technicians.browse') }}">{{ __('messages.find_technicians') }}</a></li>
                    <li><a href="#">{{ __('messages.terms_of_service') }}</a></li>
                    <li><a href="#">{{ __('messages.privacy_policy') }}</a></li>
                </ul>
            </div>
            <div class="col-md-4">
                <h5>{{ __('messages.contact_info') }}</h5>
                <ul class="footer-links">
                    <li><i class="fas fa-map-marker-alt me-2" style="color: #06BBCC;"></i> {{ __('messages.location') }}</li>
                    <li><i class="fas fa-phone-alt me-2" style="color: #06BBCC;"></i> +237 652 801 865</li>
                    <li><i class="fas fa-envelope me-2" style="color: #06BBCC;"></i> jordandongmo93@gmail.com</li>
                    <li><i class="fas fa-clock me-2" style="color: #06BBCC;"></i> {{ __('messages.customer_support') }}</li>
                </ul>
            </div>
        </div>
        <hr class="mt-4" style="background-color: #333;">
        <div class="text-center">
            <p class="text-muted mb-0">&copy; 2025 TechFix. {{ __('messages.all_rights_reserved') }}</p>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
const languageToggle = document.getElementById('languageSwitcherBtn');
languageToggle?.addEventListener('click', function(e) {
    e.preventDefault();
    const menu = document.getElementById('languageSwitcherMenu');
    menu.classList.toggle('show');
});

document.addEventListener('click', function(e) {
    const switcher = document.querySelector('.language-switcher');
    if (!switcher?.contains(e.target)) {
        document.getElementById('languageSwitcherMenu')?.classList.remove('show');
    }
});

const themeBtn = document.getElementById('themeToggle');
const html = document.documentElement;
function setTheme(theme) {
    if (theme === 'dark') {
        html.setAttribute('data-theme', 'dark');
        themeBtn.querySelector('i').classList.remove('bi-moon-fill');
        themeBtn.querySelector('i').classList.add('bi-sun-fill');
    } else {
        html.removeAttribute('data-theme');
        themeBtn.querySelector('i').classList.remove('bi-sun-fill');
        themeBtn.querySelector('i').classList.add('bi-moon-fill');
    }
    localStorage.setItem('theme', theme);
}
const savedTheme = localStorage.getItem('theme') || 'light';
setTheme(savedTheme);
themeBtn?.addEventListener('click', function(e) {
    e.preventDefault();
    const current = html.getAttribute('data-theme') === 'dark' ? 'dark' : 'light';
    setTheme(current === 'dark' ? 'light' : 'dark');
});
</script>
</body>
</html>
@php
    $headerCategories = [
        ['Best Chinese Food', 'dim-sum.jpg'],
        ['Lawyers', 'tax.jpg'],
        ['Doctors', 'agent.png'],
        ['Accountants / CPA', 'tax.jpg'],
        ['Businesses / Professional Services', 'logo.jpeg'],
        ['Real Estate', 'hero-la.jpg'],
        ['Jobs Board', 'auto-repair.jpg'],
        ['Fitness and Sports', 'solar.jpg'],
        ['Senior Care Services', 'banquet.jpg'],
        ['Services for Kids', 'agent.png'],
        ['Government Services', 'tax.jpg'],
        ['New to SoCal Resources', 'hero-la.jpg'],
        ['Events', 'banquet.jpg'],
    ];
@endphp

<style>
    .site-header { z-index: 1030; border-bottom: 1px solid #dce2ea; box-shadow: 0 2px 10px rgb(15 23 42 / 0.06); }
    .utility-bar { min-height: 30px; background: #f1f3f6; color: #152238; font-size: .7rem; font-weight: 700; }
    .utility-bar a { color: inherit; text-decoration: none; }
    .utility-bar a:hover { color: var(--site-red); }
    .site-navbar { min-height: 76px; background: #fff; }
    .site-logo { width: 250px; height: auto; }
    .site-navbar .nav-link { color: #111b2e; font-size: .875rem; font-weight: 800; }
    .site-navbar .nav-link:hover, .site-navbar .nav-link:focus, .site-navbar .nav-link.active { color: var(--site-red); }
    .site-navbar .nav-link.active { position: relative; }
    .site-navbar .nav-link.active::after { position: absolute; right: .5rem; bottom: -.3rem; left: .5rem; height: 3px; background: var(--site-red); content: ""; }
    .navbar-toggler { width: 44px; height: 42px; padding: 0; border: 0; color: #fff; background: var(--site-red); box-shadow: none !important; }
    .navbar-toggler-icon { filter: brightness(0) invert(1); }
    .header-search { width: min(470px, 36vw); }
    .header-search .form-control { min-width: 0; border-color: #c9d3e2; font-size: .8rem; font-weight: 600; }
    .btn-site-primary { border-color: var(--site-red); color: #fff; background: var(--site-red); font-weight: 800; }
    .btn-site-primary:hover, .btn-site-primary:focus { border-color: var(--site-red-dark); color: #fff; background: var(--site-red-dark); }
    .btn-site-outline { border-color: var(--site-red); color: var(--site-red); font-weight: 800; }
    .btn-site-outline:hover, .btn-site-outline:focus { border-color: var(--site-red); color: #fff; background: var(--site-red); }
    .mega-menu { width: min(900px, calc(100vw - 2rem)); padding: .75rem; border-color: #d7dfeb; box-shadow: 0 16px 34px rgb(15 23 42 / 0.16); }
    .mega-category { min-height: 72px; border-color: #d5dfed !important; color: #111b2e; font-size: .8rem; font-weight: 800; line-height: 1.35; transition: border-color 150ms ease, box-shadow 150ms ease, transform 150ms ease; }
    .mega-category:hover, .mega-category:focus { border-color: var(--site-red) !important; color: var(--site-red); box-shadow: 0 5px 14px rgb(15 23 42 / 0.10); transform: translateY(-1px); }
    .mega-category img { width: 66px; height: 52px; object-fit: cover; }
    .mega-category.btn-site-primary, .mega-category.btn-site-primary:hover { color: #fff; }

    @media (min-width: 992px) {
        .nav-category { position: relative; }
        .nav-category .mega-menu { left: -110px; margin-top: 0; }
        .nav-category:hover > .mega-menu { display: block; }
    }

    @media (max-width: 991.98px) {
        .site-navbar { min-height: 64px; }
        .site-logo { width: 200px; }
        .site-navbar .navbar-collapse { margin-top: .75rem; padding: .75rem 0 1rem; border-top: 1px solid #e8ecf1; }
        .site-navbar .nav-link { min-height: 46px; display: flex; align-items: center; justify-content: space-between; padding-inline: .25rem; border-bottom: 1px solid #eef1f5; }
        .site-navbar .nav-link.active::after { display: none; }
        .mega-menu { width: 100%; max-height: 48vh; margin: 0; padding: 0; overflow-y: auto; border: 0; border-radius: 0; box-shadow: none; }
        .mega-menu .row { display: block; margin: 0; }
        .mega-menu .col { padding: 0; }
        .mega-category { min-height: 42px; padding: 0 .9rem !important; border: 0 !important; border-bottom: 1px solid #eef1f5 !important; border-radius: 0 !important; background: #fafbfc; box-shadow: none !important; transform: none !important; }
        .mega-category img { display: none; }
        .mobile-auth { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .mobile-auth .btn { min-height: 42px; }
    }

    @media (max-width: 360px) {
        .site-logo { width: 180px; }
    }
</style>

<header class="site-header sticky-top bg-white">
    <div class="utility-bar d-none d-lg-block">
        <div class="app-container d-flex align-items-center justify-content-between" style="min-height: 30px">
            <a href="{{ route('home') }}">Welcome to SoCalChinese.com <i class="bi bi-chevron-down ms-1"></i></a>
            <nav class="d-flex align-items-center gap-4" aria-label="Utility navigation">
                <a href="#">English <i class="bi bi-chevron-down ms-1"></i></a>
                <a href="#">Southern California</a>
                <a href="#">Business Assistance</a>
                <a href="#">Chat with us</a>
                <a class="badge text-bg-success px-3 py-2" href="#">Contact Us</a>
            </nav>
        </div>
    </div>

    <nav class="navbar navbar-expand-lg site-navbar py-2" aria-label="Primary navigation">
        <div class="container-fluid app-container">
            <a class="navbar-brand me-3" href="{{ route('home') }}" aria-label="SoCalChinese.com home">
                <img class="site-logo d-block" src="{{ asset('images/socal/logo-header.png') }}" width="330" height="72" alt="SoCalChinese.com">
            </a>

            <button class="navbar-toggler ms-auto" type="button" data-bs-toggle="collapse" data-bs-target="#primaryNavigation" aria-controls="primaryNavigation" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="primaryNavigation">
                <ul class="navbar-nav align-items-lg-center gap-lg-2 me-lg-3">
                    <li class="nav-item"><a class="nav-link active px-lg-2" href="{{ route('home') }}">Home</a></li>
                    <li class="nav-item dropdown nav-category">
                        <button class="nav-link dropdown-toggle border-0 bg-transparent px-lg-2 w-100" type="button" data-bs-toggle="dropdown" aria-expanded="false">Categories</button>
                        <div class="dropdown-menu mega-menu">
                            <div class="row row-cols-lg-3 g-lg-2">
                                @foreach ($headerCategories as [$label, $image])
                                    <div class="col">
                                        <a class="mega-category d-flex align-items-center gap-3 p-2 border rounded text-decoration-none" href="#categories">
                                            <img class="rounded" src="{{ asset('images/socal/' . $image) }}" alt="">
                                            <span>{{ $label }}</span>
                                        </a>
                                    </div>
                                @endforeach
                                <div class="col">
                                    <a class="mega-category d-flex align-items-center justify-content-between gap-3 p-3 border rounded text-decoration-none btn-site-primary" href="#categories">
                                        <span>View all categories</span><i class="bi bi-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </li>
                </ul>

                <form class="header-search input-group ms-lg-auto me-lg-3 d-none d-lg-flex" role="search">
                    <input class="form-control" type="search" name="q" placeholder="Search businesses, services, or resources" aria-label="Search">
                    <button class="btn btn-site-primary px-3" type="submit">Search <i class="bi bi-search ms-1"></i></button>
                </form>

                <div class="mobile-auth d-grid d-lg-flex grid-template-columns-2 gap-2 mt-3 mt-lg-0">
                    <a class="btn btn-site-outline btn-sm d-flex align-items-center justify-content-center px-lg-3" href="#">Login</a>
                    <a class="btn btn-site-primary btn-sm d-flex align-items-center justify-content-center px-lg-3" href="#">Sign Up</a>
                </div>
            </div>
        </div>
    </nav>
</header>

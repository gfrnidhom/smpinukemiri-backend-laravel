@php
    $isHomeHero = request()->routeIs('home-dashboard');
@endphp
<!--==============================
    Floating Apple Liquid Glass Capsule Navigation Header (WCAG 2.1 AA)
==============================-->
<header class="th-header header-layout4 {{ $isHomeHero ? 'is-hero-overlay' : '' }}" role="banner">
    <div class="sticky-wrapper">
        <div class="menu-area">
            <div class="container">
                <div class="ed-glass-nav-bar">
                    <div class="row align-items-center justify-content-between flex-nowrap g-2">
                        <!-- Brand Logo -->
                        <div class="col-auto">
                            <div class="header-logo">
                                <a href="{{ route('home-dashboard') }}" aria-label="{{ $settings['site_name'] ?? 'SMP Islam Nurul Ulum' }} - Beranda">
                                    @if($isHomeHero)
                                        <img src="{{ $settings['second_logo'] ?: $settings['first_logo'] }}" width="190" height="40" alt="{{ $settings['site_name'] ?? 'SMP Islam Nurul Ulum' }}" class="ed-logo-light">
                                        <img src="{{ $settings['first_logo'] }}" width="190" height="40" alt="{{ $settings['site_name'] ?? 'SMP Islam Nurul Ulum' }}" class="ed-logo-dark">
                                    @else
                                        <img src="{{ $settings['first_logo'] }}" width="190" height="40" alt="{{ $settings['site_name'] ?? 'SMP Islam Nurul Ulum' }}">
                                    @endif
                                </a>
                            </div>
                        </div>

                        <!-- Center Apple Segmented Pill Navigation -->
                        <div class="col-auto">
                            <nav class="main-menu d-none d-lg-inline-block ed-nav-pill-shell" aria-label="Navigasi Utama">
                                <ul>
                                    <li class="{{ request()->routeIs('home-dashboard') ? 'active' : '' }}">
                                        <a href="{{ route('home-dashboard') }}" class="{{ request()->routeIs('home-dashboard') ? 'active' : '' }}" @if(request()->routeIs('home-dashboard')) aria-current="page" @endif>Beranda</a>
                                    </li>
                                    <li class="menu-item-has-children {{ request()->routeIs('about-us', 'visionMission', 'profileSchool', 'headmaster', 'teacherandstaff') ? 'active' : '' }}">
                                        <a href="{{ route('about-us') }}" aria-haspopup="true">Profil Kami</a>
                                        <ul class="sub-menu" aria-label="Submenu Profil Kami">
                                            <li><a href="{{ route('about-us') }}">Tentang Sekolah</a></li>
                                            <li><a href="{{ route('visionMission') }}">Visi dan Misi</a></li>
                                            <li><a href="{{ route('profileSchool') }}">Profil Sekolah</a></li>
                                            <li><a href="{{ route('headmaster', optional($headmaster)->name ?? 'Kepala Sekolah') }}">Kepala Sekolah</a></li>
                                            <li><a href="{{ route('teacherandstaff') }}">Guru &amp; Staf</a></li>
                                        </ul>
                                    </li>
                                    <li class="{{ request()->routeIs('events*') ? 'active' : '' }}">
                                        <a href="{{ route('events') }}" class="{{ request()->routeIs('events*') ? 'active' : '' }}" @if(request()->routeIs('events*')) aria-current="page" @endif>Event</a>
                                    </li>
                                    <li class="{{ request()->routeIs('blogs*') ? 'active' : '' }}">
                                        <a href="{{ route('blogs') }}" class="{{ request()->routeIs('blogs*') ? 'active' : '' }}" @if(request()->routeIs('blogs*')) aria-current="page" @endif>Berita</a>
                                    </li>
                                    <li class="{{ request()->routeIs('ppdb*') ? 'active' : '' }}">
                                        <a href="{{ route('ppdb') }}" class="{{ request()->routeIs('ppdb*') ? 'active' : '' }}" @if(request()->routeIs('ppdb*')) aria-current="page" @endif>PPDB {{ date('Y') }}</a>
                                    </li>
                                </ul>
                            </nav>
                            <button type="button" class="th-menu-toggle d-inline-flex d-lg-none align-items-center justify-content-center" aria-label="Buka menu navigasi">
                                <i class="far fa-bars" aria-hidden="true"></i>
                            </button>
                        </div>

                        <!-- Right Liquid Pill Action Controls -->
                        <div class="col-auto d-none d-lg-block">
                            <div class="d-flex align-items-center gap-2">
                                @guest
                                    <a href="{{ route('login') }}" class="ed-nav-btn-outline">
                                        Masuk
                                    </a>
                                    <a href="{{ route('contact-us') }}" class="ed-nav-btn-dark">
                                        <span>Kontak Kami</span>
                                        <span class="ed-arrow-circle" aria-hidden="true"><i class="far fa-arrow-right"></i></span>
                                    </a>
                                @endguest

                                @auth
                                    <a href="{{ route('ppdb.showRegistrationResult') }}" class="ed-nav-btn-outline">
                                        Riwayat PPDB
                                    </a>
                                    <a href="{{ route('logout') }}" class="ed-nav-btn-dark" aria-label="Keluar dari akun {{ Auth::user()->name }}">
                                        <span>{{ Str::limit(Auth::user()->name, 14) }}</span>
                                        <span class="ed-arrow-circle" aria-hidden="true"><i class="far fa-sign-out-alt"></i></span>
                                    </a>
                                @endauth
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>

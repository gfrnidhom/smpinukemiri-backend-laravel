@extends('frontend._partials.main')

@section('main-content')
    <div class="breadcumb-wrapper">
        <div class="container">
            <div class="breadcumb-content text-center">
                <span class="ed-section-pill">Profil Institusi</span>
                <h1 class="breadcumb-title">Tentang {{ $settings['site_name'] ?? 'SMP Islam Nurul Ulum' }}</h1>
                <p class="ed-page-hero-sub">
                    Mengenal lebih dekat visi, program unggulan, dan budaya pendidikan di sekolah kami.
                </p>
                <nav aria-label="Breadcrumb">
                    <ol class="breadcumb-menu">
                        <li><a href="{{ route('home-dashboard') }}">Beranda</a></li>
                        <li aria-current="page">Tentang Kami</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <!--==============================
        About Overview
    ==============================-->
    <section class="ed-section" id="about-sec" aria-labelledby="about-intro-title">
        <div class="container">
            <div class="row align-items-center gy-4">
                <div class="col-lg-5">
                    <div class="ed-media-frame">
                        <img src="{{ $settings['school_image'] }}" alt="Gedung {{ $settings['site_name'] }}">
                    </div>
                </div>
                <div class="col-lg-7 ps-lg-5">
                    <span class="ed-section-pill">Tentang Sekolah Kami</span>
                    <h2 id="about-intro-title" class="sec-title">{{ strip_tags($settings['vision']) }}</h2>
                    <p class="mb-4">
                        {{ strip_tags($settings['description_sort']) }}
                    </p>
                    <div class="row g-3 mb-4">
                        <div class="col-sm-6">
                            <div class="ed-info-tile">
                                <span class="ed-info-label">Kurikulum</span>
                                <span class="ed-info-value">Pendidikan Terpadu &amp; Islami</span>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="ed-info-tile">
                                <span class="ed-info-label">Lingkungan</span>
                                <span class="ed-info-value">Aman, Kondusif &amp; Inklusif</span>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="{{ route('profileSchool') }}" class="th-btn">
                            Lihat Profil Sekolah <i class="far fa-arrow-right" aria-hidden="true"></i>
                        </a>
                        <a href="{{ route('visionMission') }}" class="ed-nav-btn-outline">
                            Visi &amp; Misi
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!--==============================
        Program & Ekstrakurikuler
    ==============================-->
    @if($programs->count() > 0)
        <section class="ed-solutions-sec" aria-labelledby="programs-title">
            <div class="container">
                <div class="text-center mb-5">
                    <span class="ed-section-pill">Pengembangan Bakat</span>
                    <h2 id="programs-title" class="sec-title">Program &amp; Ekstrakurikuler</h2>
                    <p class="mx-auto mb-0 text-sm">
                        Wadah pembentukan karakter, kepemimpinan, serta eksplorasi potensi akademik dan non-akademik siswa.
                    </p>
                </div>
                <div class="row g-4 justify-content-center">
                    @foreach($programs as $index => $program)
                        <div class="col-md-6 col-lg-4">
                            <div class="ed-solution-item">
                                <div class="ed-solution-top">
                                    <div class="ed-solution-icon {{ $index % 2 == 1 ? 'accent' : '' }}" aria-hidden="true">
                                        <i class="fal fa-medal"></i>
                                    </div>
                                    <span class="ed-solution-num">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                                </div>
                                <h3 class="ed-solution-title">{{ $program->name ?? $program->program_name }}</h3>
                                <p class="ed-solution-desc">{{ strip_tags($program->description) }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!--==============================
        Video & Values Section
    ==============================-->
    <section class="ed-section" aria-labelledby="values-title">
        <div class="container">
            <div class="row align-items-center gy-4">
                <div class="col-lg-6">
                    <span class="ed-section-pill">Nilai Utama</span>
                    <h2 id="values-title" class="sec-title">{{ strip_tags($settings['site_tagline']) }}</h2>
                    <p class="mb-4">
                        Kami berkomitmen memberikan layanan pendidikan terbaik melalui kolaborasi pendidik, orang tua, dan masyarakat sekitar.
                    </p>
                    <div class="row g-3">
                        <div class="col-6">
                            <div class="ed-info-tile d-flex align-items-center gap-2">
                                <i class="fas fa-check-circle text-success" aria-hidden="true"></i>
                                <span class="ed-info-value">Inovatif</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="ed-info-tile d-flex align-items-center gap-2">
                                <i class="fas fa-check-circle text-warning" aria-hidden="true"></i>
                                <span class="ed-info-value">Kolaboratif</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="ed-info-tile d-flex align-items-center gap-2">
                                <i class="fas fa-check-circle text-success" aria-hidden="true"></i>
                                <span class="ed-info-value">Berdampak</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="ed-info-tile d-flex align-items-center gap-2">
                                <i class="fas fa-check-circle text-warning" aria-hidden="true"></i>
                                <span class="ed-info-value">Berkelanjutan</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="ed-video-card">
                        <img src="{{ $settings['school_image2'] ?: $settings['school_image'] }}" alt="Video profil sekolah">
                        @if(!empty($settings['video_youtube1']))
                            <a href="{{ $settings['video_youtube1'] }}" class="ed-video-play-btn popup-video" aria-label="Putar video profil sekolah">
                                <i class="fas fa-play" aria-hidden="true"></i>
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!--==============================
        CTA Banner
    ==============================-->
    <section class="ed-cta-banner" aria-labelledby="about-cta-title">
        <div class="container">
            <h2 id="about-cta-title" class="ed-cta-title">Mari Bergabung Bersama {{ $settings['site_name'] }}</h2>
            <p class="ed-cta-subtitle">
                Pendaftaran Peserta Didik Baru (PPDB) {{ date('Y') }} telah dibuka. Daftarkan putra/putri Anda secara daring.
            </p>
            <div class="d-flex flex-wrap justify-content-center gap-3 position-relative z-2">
                <a href="{{ route('ppdb') }}" class="th-btn style3">
                    Daftar PPDB {{ date('Y') }}
                </a>
                <a href="{{ route('visionMission') }}" class="ed-btn-glass">
                    Pelajari Visi &amp; Misi
                </a>
            </div>
        </div>
    </section>
@endsection

@extends('frontend._partials.main')

@section('main-content')
    <!--==============================
        1. Editorial Institutional Split Hero (with Campus Image Gradient Backdrop)
    ==============================-->
    <section class="ed-split-hero ed-split-hero-gradient" aria-labelledby="hero-heading">
        <img
            src="{{ $settings['hero_bg_image'] ?? asset('frontend/img/hero-campus-apple.jpg') }}"
            alt=""
            aria-hidden="true"
            class="ed-split-hero-bg"
        >
        <div class="ed-split-hero-scrim" aria-hidden="true"></div>

        <div class="container position-relative" style="z-index: 2;">
            <div class="row align-items-center">
                <!-- Clean Editorial Typography, Direct Actions & Stats -->
                <div class="col-lg-8 col-xl-7">
                    <p class="ed-hero-eyebrow">
                        {{ $settings['site_name'] ?? 'SMP Islam Nurul Ulum Kemiri' }}
                    </p>

                    <h1 id="hero-heading" class="ed-hero-title">
                        Membentuk Generasi Berilmu, Berakhlak, dan Siap Masa Depan.
                    </h1>

                    <p class="ed-hero-lead">
                        {{ strip_tags($settings['description_sort']) ?: 'Memadukan kurikulum nasional dan pembinaan akhlakul karimah dalam lingkungan belajar yang tertib, aman, dan ramah bagi setiap siswa.' }}
                    </p>

                    <div class="d-flex flex-wrap align-items-center gap-3 mb-5">
                        <a href="{{ route('ppdb') }}" class="th-btn style3">
                            Daftar PPDB {{ date('Y') }} <i class="far fa-arrow-right" aria-hidden="true"></i>
                        </a>
                        <a href="{{ route('profileSchool') }}" class="ed-btn-glass">
                            Profil Sekolah
                        </a>
                        @if(!empty($settings['video_youtube1']))
                            <a href="{{ $settings['video_youtube1'] }}" class="ed-btn-glass popup-video" aria-label="Tonton video profil sekolah">
                                <i class="fas fa-play" aria-hidden="true"></i> Video Profil
                            </a>
                        @endif
                    </div>

                    <!-- Clean Typographic Stats Strip -->
                    <div class="ed-hero-stats" role="region" aria-label="Statistik Utama Sekolah">
                        <div class="ed-hero-stat-item">
                            <span class="ed-hero-stat-num"><span class="counter-number">{{ $totalStudents }}</span>+</span>
                            <span class="ed-hero-stat-label">Siswa Aktif</span>
                        </div>
                        <div class="ed-hero-stat-item">
                            <span class="ed-hero-stat-num"><span class="counter-number">{{ $totalTeachers }}</span>+</span>
                            <span class="ed-hero-stat-label">Guru &amp; Staf</span>
                        </div>
                        <div class="ed-hero-stat-item">
                            <span class="ed-hero-stat-num"><span class="counter-number">{{ $totalClasses }}</span></span>
                            <span class="ed-hero-stat-label">Ruang Kelas</span>
                        </div>
                        <div class="ed-hero-stat-item">
                            <span class="ed-hero-stat-num"><span class="counter-number">{{ $totalExtra }}</span>+</span>
                            <span class="ed-hero-stat-label">Ekstrakurikuler</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!--==============================
        2. Core Educational Pillars (Numbered Architectural Cards)
    ==============================-->
    <section class="ed-solutions-sec" aria-labelledby="pillars-heading">
        <div class="container">
            <div class="row align-items-end justify-content-between mb-5 gy-3">
                <div class="col-lg-7">
                    <span class="ed-section-pill">Pilar Pendidikan</span>
                    <h2 id="pillars-heading" class="sec-title mb-0">Fondasi Akademik &amp; Karakter Unggul</h2>
                </div>
                <div class="col-lg-5">
                    <p class="mb-0 text-sm">
                        Empat pilar utama yang dirancang untuk memastikan setiap siswa berkembang secara intelektual, spiritual, dan sosial.
                    </p>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-md-6 col-lg-3">
                    <div class="ed-solution-item">
                        <div class="ed-solution-top">
                            <div class="ed-solution-icon" aria-hidden="true">
                                <i class="fal fa-book-open"></i>
                            </div>
                            <span class="ed-solution-num">01</span>
                        </div>
                        <h3 class="ed-solution-title">
                            <a href="{{ route('profileSchool') }}">Pendidikan Berkualitas</a>
                        </h3>
                        <p class="ed-solution-desc">
                            Kurikulum inovatif dan tenaga pendidik profesional untuk mendukung prestasi akademik dan karakter siswa.
                        </p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="ed-solution-item">
                        <div class="ed-solution-top">
                            <div class="ed-solution-icon accent" aria-hidden="true">
                                <i class="fal fa-user-graduate"></i>
                            </div>
                            <span class="ed-solution-num">02</span>
                        </div>
                        <h3 class="ed-solution-title">
                            <a href="{{ route('profileSchool') }}">Berdampak Positif</a>
                        </h3>
                        <p class="ed-solution-desc">
                            Program pembinaan karakter dan kegiatan komunitas yang membentuk generasi berdaya guna.
                        </p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="ed-solution-item">
                        <div class="ed-solution-top">
                            <div class="ed-solution-icon" aria-hidden="true">
                                <i class="fal fa-school"></i>
                            </div>
                            <span class="ed-solution-num">03</span>
                        </div>
                        <h3 class="ed-solution-title">
                            <a href="{{ route('profileSchool') }}">Fasilitas Nyaman</a>
                        </h3>
                        <p class="ed-solution-desc">
                            Sarana dan prasarana belajar yang representatif untuk menunjang eksplorasi minat dan bakat.
                        </p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="ed-solution-item">
                        <div class="ed-solution-top">
                            <div class="ed-solution-icon accent" aria-hidden="true">
                                <i class="fal fa-users-class"></i>
                            </div>
                            <span class="ed-solution-num">04</span>
                        </div>
                        <h3 class="ed-solution-title">
                            <a href="{{ route('profileSchool') }}">Pendekatan Inklusif</a>
                        </h3>
                        <p class="ed-solution-desc">
                            Pendampingan personal bagi setiap siswa agar tumbuh optimal sesuai potensi terbaiknya.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!--==============================
        3. About & Video Showcase
    ==============================-->
    <section class="ed-section" id="about-sec" aria-labelledby="about-heading">
        <div class="container">
            <div class="row align-items-center gy-5">
                <div class="col-lg-6">
                    <span class="ed-section-pill">Tentang Sekolah</span>
                    <h2 id="about-heading" class="sec-title">{{ strip_tags($settings['vision']) ?: $settings['site_name'] }}</h2>
                    <p class="mb-4">
                        {{ strip_tags($settings['description_sort']) }}
                    </p>
                    <div class="row g-3 mb-4">
                        <div class="col-12 col-sm-6">
                            <div class="ed-info-tile d-flex align-items-center gap-3">
                                <i class="fas fa-check-circle text-success flex-shrink-0" aria-hidden="true"></i>
                                <span class="ed-info-value">Kurikulum Nasional &amp; Keislaman</span>
                            </div>
                        </div>
                        <div class="col-12 col-sm-6">
                            <div class="ed-info-tile d-flex align-items-center gap-3">
                                <i class="fas fa-check-circle text-warning flex-shrink-0" aria-hidden="true"></i>
                                <span class="ed-info-value">Pembinaan Akhlak &amp; Tahfidz</span>
                            </div>
                        </div>
                        <div class="col-12 col-sm-6">
                            <div class="ed-info-tile d-flex align-items-center gap-3">
                                <i class="fas fa-check-circle text-success flex-shrink-0" aria-hidden="true"></i>
                                <span class="ed-info-value">Absensi Digital &amp; Kartu QR</span>
                            </div>
                        </div>
                        <div class="col-12 col-sm-6">
                            <div class="ed-info-tile d-flex align-items-center gap-3">
                                <i class="fas fa-check-circle text-warning flex-shrink-0" aria-hidden="true"></i>
                                <span class="ed-info-value">PPDB Online Transparan</span>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="{{ route('profileSchool') }}" class="th-btn">
                            Profil Lengkap <i class="far fa-arrow-right" aria-hidden="true"></i>
                        </a>
                        <a href="{{ route('visionMission') }}" class="ed-nav-btn-outline">
                            Visi &amp; Misi
                        </a>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="ed-video-card">
                        <img src="{{ $settings['school_image2'] ?: $settings['school_image'] }}" alt="Gedung dan aktivitas {{ $settings['site_name'] }}">
                        @if(!empty($settings['video_youtube1']))
                            <a href="{{ $settings['video_youtube1'] }}" class="ed-video-play-btn popup-video" aria-label="Putar video profil sekolah">
                                <i class="fas fa-play" aria-hidden="true"></i>
                            </a>
                        @endif
                        <div class="ed-video-caption">
                            <i class="far fa-building me-1" aria-hidden="true"></i> Kampus {{ $settings['site_name'] }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!--==============================
        4. Meet Our Educators
    ==============================-->
    @if(isset($teachers) && $teachers->count() > 0)
        <section class="ed-section-surface" aria-labelledby="educators-heading">
            <div class="container">
                <div class="d-flex flex-column flex-md-row align-items-md-end justify-content-between mb-5 gap-3">
                    <div>
                        <span class="ed-section-pill">Dewan Guru</span>
                        <h2 id="educators-heading" class="sec-title mb-0">Kenali Tenaga Pendidik Kami</h2>
                    </div>
                    <a href="{{ route('teacherandstaff') }}" class="ed-nav-btn-outline">
                        Lihat Semua Guru &amp; Staf <i class="far fa-arrow-right" aria-hidden="true"></i>
                    </a>
                </div>

                <div class="row g-4">
                    @foreach($teachers->take(4) as $t)
                        @php
                            $teacherName = trim($t->first_name . ' ' . $t->last_name);
                            $teacherInitials = strtoupper(substr((string) $t->first_name, 0, 1) . substr((string) $t->last_name, 0, 1));
                            $hasPhoto = ! empty($t->image) && is_file(storage_path('app/public/' . $t->image));
                        @endphp
                        <div class="col-sm-6 col-lg-3">
                            <article class="ed-educator-card">
                                <div class="ed-educator-thumb">
                                    @if($hasPhoto)
                                        <img src="{{ asset('storage/' . $t->image) }}" alt="{{ $teacherName }}">
                                    @else
                                        <div class="ed-educator-fallback" aria-hidden="true">{{ $teacherInitials }}</div>
                                    @endif
                                </div>
                                <div class="ed-educator-body">
                                    <h3 class="ed-educator-name">
                                        {{ $teacherName }}{{ !empty($t->title) ? ', ' . $t->title : '' }}
                                    </h3>
                                    <p class="ed-educator-role">
                                        {{ $t->specialization ?: 'Tenaga Pendidik' }}
                                    </p>
                                    @if(!empty($t->qualification))
                                        <span class="ed-educator-pill">
                                            {{ $t->qualification }}
                                        </span>
                                    @endif
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!--==============================
        5. Architectural Call to Action Banner
    ==============================-->
    <section class="ed-cta-banner" aria-labelledby="cta-heading">
        <div class="container">
            <h2 id="cta-heading" class="ed-cta-title">
                {{ strip_tags($settings['site_tagline']) ?: 'Siap Bergabung Bersama Keluarga Besar SMP Islam Nurul Ulum?' }}
            </h2>
            <p class="ed-cta-subtitle">
                Pendaftaran Peserta Didik Baru (PPDB) {{ date('Y') }} dibuka secara daring. Daftarkan putra-putri Anda dan pantau status seleksi dengan mudah.
            </p>
            <div class="d-flex flex-wrap justify-content-center gap-3 position-relative z-2">
                <a href="{{ route('ppdb') }}" class="th-btn style3">
                    Daftar PPDB Sekarang <i class="far fa-arrow-right" aria-hidden="true"></i>
                </a>
                <a href="{{ route('contact-us') }}" class="ed-btn-glass">
                    Hubungi Panitia
                </a>
            </div>
        </div>
    </section>

    <!--==============================
        6. Student Testimonials
    ==============================-->
    @if($testimonials->count() > 0)
        <section class="ed-section" aria-labelledby="testi-heading">
            <div class="container">
                <div class="text-center mb-5">
                    <span class="ed-section-pill">Suara Siswa &amp; Alumni</span>
                    <h2 id="testi-heading" class="sec-title">Pengalaman Belajar di Sekolah Kami</h2>
                </div>
                <div class="row justify-content-center">
                    <div class="col-lg-9">
                        <div class="testi-block-slide th-carousel" data-slide-show="1" data-fade="true">
                            @foreach ($testimonials as $item)
                                <div>
                                    <blockquote class="ed-testimonial-box mb-0">
                                        @if(!empty($item->image) && is_file(storage_path('app/public/' . $item->image)))
                                            <div class="ed-testimonial-avatar">
                                                <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->name }}">
                                            </div>
                                        @endif
                                        <p class="ed-testimonial-quote">
                                            "{{ strip_tags($item->content) }}"
                                        </p>
                                        <footer>
                                            <div class="ed-testimonial-author">{{ $item->name }}</div>
                                            <div class="ed-testimonial-desig">{{ $item->status_position }}</div>
                                        </footer>
                                    </blockquote>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif

    <!--==============================
        7. Latest News & Articles
    ==============================-->
    <section class="ed-section-surface" id="blog-sec" aria-labelledby="news-heading">
        <div class="container">
            <div class="d-flex flex-column flex-md-row align-items-md-end justify-content-between mb-5 gap-3">
                <div>
                    <span class="ed-section-pill">Kabar Sekolah</span>
                    <h2 id="news-heading" class="sec-title mb-0">Berita &amp; Artikel Terbaru</h2>
                </div>
                <a href="{{ route('blogs') }}" class="ed-nav-btn-outline">
                    Lihat Semua Berita <i class="far fa-arrow-right" aria-hidden="true"></i>
                </a>
            </div>

            <div class="row g-4">
                @forelse ($blogs->take(3) as $blog)
                    <div class="col-md-6 col-lg-4">
                        <article class="nu-post-card">
                            <div class="nu-post-thumb">
                                <a href="{{ route('blogs-detail', $blog->slug) }}" tabindex="-1" aria-hidden="true">
                                    <img src="{{ asset('storage/' . $blog->image) }}" alt="{{ $blog->title }}">
                                </a>
                            </div>
                            <div class="nu-post-body">
                                <div class="nu-post-meta">
                                    <span><i class="far fa-user" aria-hidden="true"></i> {{ optional($blog->author)->name ?? 'Admin' }}</span>
                                    <span><i class="far fa-calendar" aria-hidden="true"></i> {{ \Carbon\Carbon::parse($blog->created_at)->locale('id')->translatedFormat('d F Y') }}</span>
                                </div>
                                <h3 class="nu-post-title">
                                    <a href="{{ route('blogs-detail', $blog->slug) }}">{{ $blog->title }}</a>
                                </h3>
                                <p class="nu-post-excerpt">
                                    {{ Str::limit(strip_tags($blog->description), 115) }}
                                </p>
                                <div class="nu-post-footer">
                                    <a href="{{ route('blogs-detail', $blog->slug) }}" class="nu-link-btn">
                                        Baca Selengkapnya <i class="far fa-arrow-right" aria-hidden="true"></i>
                                    </a>
                                </div>
                            </div>
                        </article>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="ed-empty-state" role="status">
                            <h3 class="h5">Belum Ada Berita</h3>
                            <p class="text-sm mb-0">Artikel terbaru akan segera ditampilkan di sini.</p>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>
@endsection

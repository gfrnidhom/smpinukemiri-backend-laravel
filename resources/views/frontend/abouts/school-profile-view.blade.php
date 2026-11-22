@extends('frontend._partials.main')

@section('main-content')
    <div class="breadcumb-wrapper">
        <div class="container">
            <div class="breadcumb-content text-center">
                <span class="ed-section-pill">Identitas &amp; Sejarah</span>
                <h1 class="breadcumb-title">Profil Sekolah</h1>
                <p class="ed-page-hero-sub">
                    Perjalanan sejarah, identitas lembaga, serta komitmen layanan pendidikan {{ $settings['site_name'] ?? 'SMP Islam Nurul Ulum' }}.
                </p>
                <nav aria-label="Breadcrumb">
                    <ol class="breadcumb-menu">
                        <li><a href="{{ route('home-dashboard') }}">Beranda</a></li>
                        <li aria-current="page">Profil Sekolah</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <section class="ed-section" aria-labelledby="history-heading">
        <div class="container">
            <div class="row g-4">
                <!-- Left Column: Main Profile & History -->
                <div class="col-lg-8">
                    <article class="nu-card">
                        <div class="ed-media-frame ed-media-hero mb-4">
                            <img src="{{ $settings['school_image4'] ?: $settings['school_image'] }}" alt="Gedung {{ $settings['site_name'] }}">
                        </div>

                        <span class="ed-section-pill">Sejarah &amp; Profil</span>
                        <h2 id="history-heading" class="h3 mb-3">Mengenal {{ $settings['site_name'] ?? 'SMP Islam Nurul Ulum Kemiri' }}</h2>

                        <div class="ed-prose">
                            {!! $settings['school_history'] ?: '<p>' . e(strip_tags($settings['school_history'])) . '</p>' !!}
                        </div>
                    </article>
                </div>

                <!-- Right Column: School Identity Sidebar -->
                <div class="col-lg-4">
                    <aside class="sidebar-area" aria-label="Identitas Sekolah">
                        <div class="widget">
                            <h2 class="widget_title">Identitas Sekolah</h2>
                            <div class="d-flex flex-column gap-3">
                                <div class="ed-info-tile">
                                    <span class="ed-info-label">Nama Instansi</span>
                                    <span class="ed-info-value">{{ $settings['site_name'] ?? 'SMP Islam Nurul Ulum' }}</span>
                                </div>
                                <div class="ed-info-tile">
                                    <span class="ed-info-label">Kepala Sekolah</span>
                                    <span class="ed-info-value">{{ optional($headmaster)->name ?? '-' }}</span>
                                </div>
                                <div class="ed-info-tile">
                                    <span class="ed-info-label">Telepon / WhatsApp</span>
                                    <span class="ed-info-value">{{ $settings['phone'] }}</span>
                                </div>
                                <div class="ed-info-tile">
                                    <span class="ed-info-label">Email Resmi</span>
                                    <span class="ed-info-value text-break">{{ $settings['email'] }}</span>
                                </div>
                                <div class="ed-info-tile">
                                    <span class="ed-info-label">Alamat Lengkap</span>
                                    <span class="ed-info-value">{{ strip_tags($settings['address']) }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="ed-sidebar-promo">
                            <span class="ed-section-pill">PPDB {{ date('Y') }}</span>
                            <h3 class="h4 text-white mb-2">Pendaftaran Siswa Baru</h3>
                            <p class="text-white text-sm mb-4">
                                Daftarkan putra-putri Anda secara daring melalui portal resmi PPDB kami.
                            </p>
                            <a href="{{ route('ppdb') }}" class="th-btn style3 w-100">
                                Daftar Sekarang
                            </a>
                        </div>
                    </aside>
                </div>
            </div>
        </div>
    </section>
@endsection

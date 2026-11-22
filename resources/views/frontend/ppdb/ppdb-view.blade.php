@extends('frontend._partials.main')

@section('main-content')
    <!--==============================
        Editorial Page Hero Card
    ============================== -->
    <div class="breadcumb-wrapper">
        <div class="container">
            <div class="breadcumb-content text-center">
                <div class="ed-compound-badge mb-3">
                    <span class="ed-badge-tag">PPDB {{ date('Y') }}</span>
                    <span class="ed-badge-text">Penerimaan Peserta Didik Baru Online</span>
                </div>
                <h1 class="breadcumb-title">Portal PPDB {{ $settings['site_name'] ?? 'SMP Islam Nurul Ulum' }}</h1>
                <p class="ed-page-hero-sub">
                    Pendaftaran calon siswa baru dilakukan secara mudah, cepat, dan transparan dari rumah melalui portal resmi kami.
                </p>
                <ul class="breadcumb-menu">
                    <li><a href="{{ route('home-dashboard') }}">Beranda</a></li>
                    <li>PPDB {{ date('Y') }}</li>
                </ul>
            </div>
        </div>
    </div>

    <!--==============================
        4 Langkah Alur Pendaftaran Online
    ============================== -->
    <section class="ed-solutions-sec pt-3 pb-4 ed-reveal">
        <div class="container">
            <div class="text-center mb-5">
                <span class="ed-section-pill"><i class="fas fa-route text-success"></i> Panduan Pendaftaran</span>
                <h2 class="sec-title">4 Langkah Mudah Mendaftar PPDB</h2>
            </div>

            <div class="row g-4 justify-content-center">
                <div class="col-md-6 col-lg-3">
                    <div class="ed-solution-item">
                        <div class="ed-solution-icon fw-bold">01</div>
                        <h3 class="ed-solution-title">Buat Akun &amp; Masuk</h3>
                        <p class="ed-solution-desc">
                            Registrasi akun calon siswa di portal lalu masuk menggunakan email dan kata sandi.
                        </p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="ed-solution-item">
                        <div class="ed-solution-icon fw-bold">02</div>
                        <h3 class="ed-solution-title">Isi Formulir Biodata</h3>
                        <p class="ed-solution-desc">
                            Pilih gelombang PPDB yang dibuka, lalu lengkapi biodata siswa, alamat, dan orang tua.
                        </p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="ed-solution-item">
                        <div class="ed-solution-icon fw-bold">03</div>
                        <h3 class="ed-solution-title">Unggah Persyaratan</h3>
                        <p class="ed-solution-desc">
                            Unggah dokumen Pas Foto, KK, KTP Orang Tua, Akta Kelahiran, Rapor, dan Ijazah/SKL.
                        </p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="ed-solution-item">
                        <div class="ed-solution-icon fw-bold">04</div>
                        <h3 class="ed-solution-title">Verifikasi &amp; Cetak Bukti</h3>
                        <p class="ed-solution-desc">
                            Pantau status verifikasi panitia dan cetak formulir bukti pendaftaran resmi (PDF).
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!--==============================
        Gelombang Pendaftaran & Syarat Berkas
    ============================== -->
    <section class="ed-section border-top ed-reveal">
        <div class="container">
            <div class="row g-4 align-items-start">
                <!-- Left: Active Enrollment Periods -->
                <div class="col-lg-8">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
                        <div>
                            <span class="ed-section-pill"><i class="far fa-calendar-check text-success"></i> Jadwal &amp; Kuota</span>
                            <h2 class="h3 fw-bold mb-0">Gelombang Pendaftaran Tersedia</h2>
                        </div>
                        @auth
                            <a href="{{ route('ppdb.showRegistrationResult') }}" class="ed-nav-btn-outline">
                                <i class="far fa-clipboard-list"></i> Riwayat Pendaftaran Saya
                            </a>
                        @endauth
                    </div>

                    @if ($ppdb->isNotEmpty())
                        <div class="d-flex flex-column gap-4">
                            @foreach ($ppdb as $item)
                                <div class="nu-card p-4">
                                    <div class="row align-items-center gy-4">
                                        <div class="col-md-4">
                                            <div class="rounded-4 overflow-hidden border position-relative" style="height: 175px;">
                                                <img src="{{ $settings['school_image2'] }}" alt="PPDB {{ $item->period_name }}" class="w-100 h-100 object-fit-cover">
                                                <span class="nu-post-category-badge">
                                                    <i class="fas fa-circle me-1" style="font-size: 6px;"></i> Dibuka
                                                </span>
                                            </div>
                                        </div>

                                        <div class="col-md-8">
                                            <h3 class="h4 fw-bold text-dark mb-2">PPDB {{ $item->period_name }}</h3>
                                            <p class="small text-muted mb-3">
                                                Pendaftaran peserta didik baru tahun ajaran aktif untuk gelombang {{ $item->period_name }}.
                                            </p>

                                            <div class="row g-2 mb-3">
                                                <div class="col-sm-7">
                                                    <div class="ed-info-tile py-2 px-3">
                                                        <span class="ed-info-label">Periode Pendaftaran</span>
                                                        <span class="ed-info-value small">
                                                            {{ \Carbon\Carbon::parse($item->start_date)->format('d M Y') }} – {{ \Carbon\Carbon::parse($item->end_date)->format('d M Y') }}
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="col-sm-5">
                                                    <div class="ed-info-tile py-2 px-3">
                                                        <span class="ed-info-label">Kuota Penerimaan</span>
                                                        <span class="ed-info-value small text-success">{{ $item->quota }} Siswa</span>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="d-flex flex-wrap align-items-center gap-3">
                                                @guest
                                                    <a class="th-btn" href="{{ route('login') }}">
                                                        Masuk untuk Mendaftar <i class="far fa-arrow-right ms-1"></i>
                                                    </a>
                                                    <a class="ed-nav-btn-outline" href="{{ route('register') }}">
                                                        Buat Akun Baru
                                                    </a>
                                                @endguest

                                                @auth
                                                    @if ($registrationStudent->where('enrollment_period_id', $item->id)->where('user_id', Auth::user()->id)->isEmpty())
                                                        <a class="th-btn" href="{{ route('ppdb.registration', $item->id) }}">
                                                            Isi Formulir Pendaftaran <i class="far fa-arrow-right ms-1"></i>
                                                        </a>
                                                    @else
                                                        <a class="th-btn style3" href="{{ route('ppdb.showRegistrationResult') }}">
                                                            Lihat Riwayat Pendaftaran <i class="far fa-arrow-right ms-1"></i>
                                                        </a>
                                                    @endif
                                                @endauth
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="ed-empty-state">
                            <div class="ed-solution-icon mb-3">
                                <i class="fal fa-calendar-times"></i>
                            </div>
                            <h3 class="h5 fw-bold mb-2">Penerimaan Peserta Didik Baru Belum Dibuka</h3>
                            <p class="text-muted mx-auto mb-4" style="max-width: 480px;">
                                Saat ini belum ada gelombang pendaftaran PPDB yang aktif. Silakan hubungi panitia sekolah untuk informasi jadwal pembukaan PPDB berikutnya.
                            </p>
                            <a href="{{ route('contact-us') }}" class="ed-nav-btn-outline">
                                Hubungi Panitia Sekolah
                            </a>
                        </div>
                    @endif
                </div>

                <!-- Right: Document Requirements Checklist Card -->
                <div class="col-lg-4">
                    <div class="nu-card p-4">
                        <span class="ed-section-pill"><i class="far fa-file-check text-warning"></i> Persyaratan</span>
                        <h3 class="h5 fw-bold mb-2">Berkas yang Perlu Disiapkan</h3>
                        <p class="small text-muted mb-3">
                            Siapkan dokumen digital berikut (Maks. 2MB per file) sebelum mengisi formulir:
                        </p>

                        <div class="d-flex flex-column gap-2 mb-4">
                            <div class="ed-info-tile py-2 px-3 d-flex align-items-center justify-content-between">
                                <span class="small fw-semibold text-dark"><i class="fas fa-check-circle text-success me-2"></i> Pas Foto Resmi</span>
                                <span class="badge bg-white text-muted border">JPG/PNG</span>
                            </div>
                            <div class="ed-info-tile py-2 px-3 d-flex align-items-center justify-content-between">
                                <span class="small fw-semibold text-dark"><i class="fas fa-check-circle text-success me-2"></i> Kartu Keluarga (KK)</span>
                                <span class="badge bg-white text-muted border">PDF</span>
                            </div>
                            <div class="ed-info-tile py-2 px-3 d-flex align-items-center justify-content-between">
                                <span class="small fw-semibold text-dark"><i class="fas fa-check-circle text-success me-2"></i> KTP Orang Tua</span>
                                <span class="badge bg-white text-muted border">JPG/PDF</span>
                            </div>
                            <div class="ed-info-tile py-2 px-3 d-flex align-items-center justify-content-between">
                                <span class="small fw-semibold text-dark"><i class="fas fa-check-circle text-success me-2"></i> Akta Kelahiran</span>
                                <span class="badge bg-white text-muted border">PDF</span>
                            </div>
                            <div class="ed-info-tile py-2 px-3 d-flex align-items-center justify-content-between">
                                <span class="small fw-semibold text-dark"><i class="fas fa-check-circle text-success me-2"></i> Rapor Sekolah Asal</span>
                                <span class="badge bg-white text-muted border">PDF</span>
                            </div>
                            <div class="ed-info-tile py-2 px-3 d-flex align-items-center justify-content-between">
                                <span class="small fw-semibold text-dark"><i class="fas fa-check-circle text-success me-2"></i> Ijazah / SKL</span>
                                <span class="badge bg-white text-muted border">PDF</span>
                            </div>
                            <div class="ed-info-tile py-2 px-3 d-flex align-items-center justify-content-between">
                                <span class="small fw-semibold text-dark"><i class="fas fa-info-circle text-warning me-2"></i> Kartu PIP (Opsional)</span>
                                <span class="badge bg-white text-muted border">PDF</span>
                            </div>
                        </div>

                        <a href="{{ route('contact-us') }}" class="ed-nav-btn-outline w-100 justify-content-center">
                            Butuh Bantuan Panitia?
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

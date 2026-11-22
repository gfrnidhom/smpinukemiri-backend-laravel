@extends('frontend._partials.main')

@section('main-content')
    <div class="breadcumb-wrapper">
        <div class="container">
            <div class="breadcumb-content text-center">
                <span class="ed-section-pill">Arah &amp; Tujuan</span>
                <h1 class="breadcumb-title">Visi dan Misi</h1>
                <p class="ed-page-hero-sub">
                    Pedoman utama {{ $settings['site_name'] ?? 'SMP Islam Nurul Ulum' }} dalam membentuk generasi berilmu dan berakhlak mulia.
                </p>
                <nav aria-label="Breadcrumb">
                    <ol class="breadcumb-menu">
                        <li><a href="{{ route('home-dashboard') }}">Beranda</a></li>
                        <li aria-current="page">Visi dan Misi</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <section class="ed-section" aria-labelledby="vm-heading">
        <div class="container">
            <div class="row g-4 align-items-stretch mb-4">
                <!-- Vision Card -->
                <div class="col-lg-5">
                    <div class="ed-vision-card">
                        <div>
                            <span class="ed-section-pill">Visi Sekolah</span>
                            <h2 id="vm-heading" class="h3 text-white mb-3">Cita-Cita Utama Kami</h2>
                            <p class="mb-0">
                                "{{ strip_tags($settings['vision']) }}"
                            </p>
                        </div>
                        <div class="pt-4 mt-4 border-top border-light border-opacity-25">
                            <span class="text-xs text-white">{{ $settings['site_name'] ?? 'SMP Islam Nurul Ulum Kemiri' }}</span>
                        </div>
                    </div>
                </div>

                <!-- Mission Card -->
                <div class="col-lg-7">
                    <div class="nu-card">
                        <span class="ed-section-pill">Misi Sekolah</span>
                        <h2 class="h3 mb-3">Langkah Strategis Pendidikan</h2>
                        <div class="ed-prose">
                            {!! $settings['mission'] ?: '<p>' . e(strip_tags($settings['mission'])) . '</p>' !!}
                        </div>
                    </div>
                </div>
            </div>

            <!-- Featured School Image Card -->
            <div class="nu-card">
                <div class="row align-items-center gy-4">
                    <div class="col-lg-6">
                        <div class="ed-media-frame">
                            <img src="{{ $settings['school_image3'] ?: $settings['school_image'] }}" alt="Kegiatan siswa di {{ $settings['site_name'] }}">
                        </div>
                    </div>
                    <div class="col-lg-6 ps-lg-4">
                        <span class="ed-section-pill">Komitmen Mutu</span>
                        <h2 class="h3 mb-3">Mewujudkan Lingkungan Belajar yang Positif</h2>
                        <p class="mb-4">
                            Seluruh program akademik dan pembinaan kesiswaan diselaraskan dengan visi serta misi sekolah agar lulusan memiliki daya saing dan keteladanan akhlak.
                        </p>
                        <div class="d-flex flex-wrap gap-3">
                            <a href="{{ route('profileSchool') }}" class="th-btn">
                                Lihat Profil Sekolah
                            </a>
                            <a href="{{ route('ppdb') }}" class="ed-nav-btn-outline">
                                Informasi PPDB {{ date('Y') }}
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

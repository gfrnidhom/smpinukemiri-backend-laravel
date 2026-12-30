@extends('frontend._partials.main')

@section('main-content')
    <div class="breadcumb-wrapper">
        <div class="container">
            <div class="breadcumb-content text-center">
                <span class="ed-section-pill">Pimpinan Sekolah</span>
                <h1 class="breadcumb-title">Profil Kepala Sekolah</h1>
                <p class="ed-page-hero-sub">
                    Mengenal pimpinan {{ $settings['site_name'] ?? 'SMP Islam Nurul Ulum' }} beserta riwayat pendidikan dan biografi beliau.
                </p>
                <nav aria-label="Breadcrumb">
                    <ol class="breadcumb-menu">
                        <li><a href="{{ route('home-dashboard') }}">Beranda</a></li>
                        <li aria-current="page">Kepala Sekolah</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <section class="ed-section" aria-labelledby="headmaster-name">
        <div class="container">
            @if($headmaster)
                <div class="nu-card mb-4">
                    <div class="row g-4 align-items-center">
                        <!-- Portrait -->
                        <div class="col-lg-4">
                            <div class="ed-media-frame ed-media-tall">
                                <img src="{{ asset('storage/' . $headmaster->image) }}" alt="{{ $headmaster->name }}">
                            </div>
                        </div>

                        <!-- Biodata Grid -->
                        <div class="col-lg-8 ps-lg-4">
                            <span class="ed-section-pill">Kepala Sekolah</span>
                            <h2 id="headmaster-name" class="sec-title mb-1">{{ $headmaster->name }}</h2>
                            <p class="text-sm fw-semibold mb-4">
                                Nomor Induk Pegawai (NIP): {{ $headmaster->nip ?: '-' }}
                            </p>

                            <div class="row g-3">
                                <div class="col-sm-6">
                                    <div class="ed-info-tile">
                                        <span class="ed-info-label">Tempat, Tanggal Lahir</span>
                                        <span class="ed-info-value">
                                            {{ $headmaster->birthplace }}, {{ \Carbon\Carbon::parse($headmaster->birthdate)->locale('id')->translatedFormat('d F Y') }}
                                        </span>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="ed-info-tile">
                                        <span class="ed-info-label">Jenis Kelamin</span>
                                        <span class="ed-info-value">
                                            @if ($headmaster->gender == 'male') Laki-laki
                                            @elseif ($headmaster->gender == 'female') Perempuan
                                            @else Lainnya @endif
                                        </span>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="ed-info-tile">
                                        <span class="ed-info-label">Agama</span>
                                        <span class="ed-info-value text-capitalize">{{ $headmaster->religion }}</span>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="ed-info-tile">
                                        <span class="ed-info-label">Kualifikasi Pendidikan</span>
                                        <span class="ed-info-value">
                                            {{ $headmaster->qualification }}{{ $headmaster->specialization ? ' — ' . $headmaster->specialization : '' }}
                                        </span>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="ed-info-tile">
                                        <span class="ed-info-label">Alamat Domisili</span>
                                        <span class="ed-info-value">{{ $headmaster->address }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Biography Section -->
                <div class="nu-card">
                    <span class="ed-section-pill">Sambutan &amp; Biografi</span>
                    <h3 class="h3 mb-3">Profil &amp; Riwayat Singkat</h3>
                    <div class="ed-prose">
                        {!! $headmaster->remarks ?: '<p>' . e(strip_tags($headmaster->remarks)) . '</p>' !!}
                    </div>
                </div>
            @else
                <div class="ed-empty-state" role="status">
                    <h2 class="h4">Data Kepala Sekolah Belum Tersedia</h2>
                    <p class="text-sm mb-4">Informasi kepala sekolah sedang dalam pembaruan.</p>
                    <a href="{{ route('home-dashboard') }}" class="th-btn">Kembali ke Beranda</a>
                </div>
            @endif
        </div>
    </section>
@endsection

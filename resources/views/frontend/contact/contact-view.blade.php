@extends('frontend._partials.main')

@section('main-content')
    <!--==============================
        Editorial Page Hero Card
    ============================== -->
    <div class="breadcumb-wrapper">
        <div class="container">
            <div class="breadcumb-content text-center">
                <div class="ed-compound-badge mb-3">
                    <span class="ed-badge-tag">Kontak</span>
                    <span class="ed-badge-text">Layanan Informasi &amp; Bantuan</span>
                </div>
                <h1 class="breadcumb-title">Hubungi Tim Kami</h1>
                <p class="ed-page-hero-sub">
                    Punya pertanyaan seputar pendaftaran siswa baru (PPDB), kurikulum, atau informasi sekolah? Kami siap membantu Anda.
                </p>
                <ul class="breadcumb-menu">
                    <li><a href="{{ route('home-dashboard') }}">Beranda</a></li>
                    <li>Kontak Kami</li>
                </ul>
            </div>
        </div>
    </div>

    <!--==============================
        Split Contact Hub + Maps
    ============================== -->
    <section class="ed-section pt-3 ed-reveal" id="contact-sec">
        <div class="container">
            <div class="row g-4 align-items-stretch mb-4">
                <!-- Left Column: Direct Contact Channels -->
                <div class="col-lg-5">
                    <div class="nu-card p-4 p-md-5 h-100 justify-content-between">
                        <div>
                            <span class="ed-section-pill"><i class="fas fa-headset text-success"></i> Saluran Resmi</span>
                            <h2 class="h4 fw-bold mb-2">Informasi Kontak Sekolah</h2>
                            <p class="text-muted small mb-4">
                                Silakan hubungi kami melalui telepon, WhatsApp, email, atau kunjungi langsung kampus {{ $settings['site_name'] }}.
                            </p>

                            <div class="d-flex flex-column gap-3">
                                <div class="ed-info-tile d-flex align-items-start gap-3">
                                    <div class="ed-solution-icon mb-0 flex-shrink-0" style="width: 44px; height: 44px; font-size: 1rem;">
                                        <i class="fal fa-map-marker-alt"></i>
                                    </div>
                                    <div>
                                        <span class="ed-info-label">Alamat Kampus</span>
                                        <span class="ed-info-value">{{ strip_tags($settings['address']) ?: 'Kemiri, Kec. Malo, Kab. Bojonegoro' }}</span>
                                    </div>
                                </div>

                                <div class="ed-info-tile d-flex align-items-start gap-3">
                                    <div class="ed-solution-icon mb-0 flex-shrink-0" style="width: 44px; height: 44px; font-size: 1rem; background: var(--ed-orange-soft); color: var(--ed-orange-dark);">
                                        <i class="fal fa-phone-alt"></i>
                                    </div>
                                    <div>
                                        <span class="ed-info-label">Telepon / WhatsApp</span>
                                        <a href="tel:{{ $settings['phone'] }}" class="ed-info-value text-success text-decoration-none">
                                            {{ $settings['phone'] ?: '-' }}
                                        </a>
                                    </div>
                                </div>

                                <div class="ed-info-tile d-flex align-items-start gap-3">
                                    <div class="ed-solution-icon mb-0 flex-shrink-0" style="width: 44px; height: 44px; font-size: 1rem;">
                                        <i class="fal fa-envelope"></i>
                                    </div>
                                    <div>
                                        <span class="ed-info-label">Email Resmi</span>
                                        <a href="mailto:{{ $settings['email'] }}" class="ed-info-value text-decoration-none small">
                                            {{ $settings['email'] ?: '-' }}
                                        </a>
                                    </div>
                                </div>

                                <div class="ed-info-tile d-flex align-items-start gap-3">
                                    <div class="ed-solution-icon mb-0 flex-shrink-0" style="width: 44px; height: 44px; font-size: 1rem; background: var(--ed-orange-soft); color: var(--ed-orange-dark);">
                                        <i class="fal fa-clock"></i>
                                    </div>
                                    <div>
                                        <span class="ed-info-label">Jam Operasional Pelayanan</span>
                                        <span class="ed-info-value">Senin – Sabtu: 07.00 – 15.00 WIB</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="pt-4 mt-4 border-top d-flex flex-wrap align-items-center justify-content-between gap-3">
                            <span class="small fw-semibold text-muted">Media Sosial Resmi:</span>
                            <div class="d-flex gap-2">
                                @if(!empty($settings['facebook']))
                                    <a href="{{ $settings['facebook'] }}" target="_blank" class="ed-share-pill"><i class="fab fa-facebook-f text-primary"></i></a>
                                @endif
                                @if(!empty($settings['instagram']))
                                    <a href="{{ $settings['instagram'] }}" target="_blank" class="ed-share-pill"><i class="fab fa-instagram text-danger"></i></a>
                                @endif
                                @if(!empty($settings['youtube']))
                                    <a href="{{ $settings['youtube'] }}" target="_blank" class="ed-share-pill"><i class="fab fa-youtube text-danger"></i></a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Message Form -->
                <div class="col-lg-7">
                    <div class="nu-form-card h-100 mb-0">
                        <span class="ed-section-pill"><i class="far fa-paper-plane text-warning"></i> Kirim Pesan Langsung</span>
                        <h2 class="h4 fw-bold mb-2">Formulir Pertanyaan &amp; Masukan</h2>
                        <p class="text-muted small mb-4">
                            Isi formulir di bawah ini dengan lengkap. Tim administrasi kami akan segera menghubungi Anda kembali.
                        </p>

                        <form action="{{ route('contact-us.sendMessage') }}" method="POST">
                            @csrf
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="nu-form-label" for="name">Nama Lengkap <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" name="name" id="name" placeholder="Masukkan nama lengkap" value="{{ old('name') }}" required>
                                    @error('name')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="nu-form-label" for="email">Alamat Email <span class="text-danger">*</span></label>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror" name="email" id="email" placeholder="nama@email.com" value="{{ old('email') }}" required>
                                    @error('email')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-12">
                                    <label class="nu-form-label" for="no_telp">Nomor Telepon / WhatsApp <span class="text-danger">*</span></label>
                                    <input type="tel" class="form-control @error('no_telp') is-invalid @enderror" name="no_telp" id="no_telp" placeholder="Contoh: 081234567890" value="{{ old('no_telp') }}" required>
                                    @error('no_telp')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-12">
                                    <label class="nu-form-label" for="message">Isi Pesan / Pertanyaan <span class="text-danger">*</span></label>
                                    <textarea name="message" id="message" rows="5" class="form-control @error('message') is-invalid @enderror" placeholder="Tuliskan pertanyaan atau pesan Anda secara detail..." required>{{ old('message') }}</textarea>
                                    @error('message')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-12 mt-3">
                                    <button type="submit" class="th-btn w-100 justify-content-center">
                                        Kirim Pesan Sekarang <i class="far fa-arrow-right ms-1"></i>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Full-Width Framed Map Card -->
            @if(!empty($settings['google_maps']))
                <div class="nu-card p-3">
                    <div class="rounded-4 overflow-hidden ed-map-frame">
                        <iframe src="{{ $settings['google_maps'] }}" class="w-100 h-100 border-0" allowfullscreen="" loading="lazy"></iframe>
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection

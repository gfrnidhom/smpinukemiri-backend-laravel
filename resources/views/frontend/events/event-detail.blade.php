@extends('frontend._partials.main')

@section('seo')
    <meta name="description" content="{{ Str::limit(strip_tags($event->description), 160) }}">
    <meta name="keywords" content="smp islam nurul ulum, {{ $event->event_name }}">
    <meta name="author" content="SMP Islam Nurul Ulum">

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="article">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="{{ $event->event_name }}">
    <meta property="og:description" content="{{ Str::limit(strip_tags($event->description), 160) }}">
    <meta property="og:image" content="{{ asset('storage/' . $event->image) }}">

    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="{{ url()->current() }}">
    <meta property="twitter:title" content="{{ $event->event_name }}">
    <meta property="twitter:description" content="{{ Str::limit(strip_tags($event->description), 160) }}">
    <meta property="twitter:image" content="{{ asset('storage/' . $event->image) }}">
@endsection

@section('main-content')
    <!--==============================
        Editorial Event Header Card
    ============================== -->
    <div class="breadcumb-wrapper">
        <div class="container">
            <div class="breadcumb-content text-center">
                <div class="ed-compound-badge mb-3">
                    <span class="ed-badge-tag">Event</span>
                    <span class="ed-badge-text">{{ \Carbon\Carbon::parse($event->event_date ?? $event->start_date)->format('d M Y') }}</span>
                </div>
                <h1 class="breadcumb-title fs-2 mx-auto" style="max-width: 820px;">{{ $event->event_name }}</h1>
                <ul class="breadcumb-menu">
                    <li><a href="{{ route('home-dashboard') }}">Beranda</a></li>
                    <li><a href="{{ route('events') }}">Event</a></li>
                    <li>Detail Agenda</li>
                </ul>
            </div>
        </div>
    </div>

    <!--==============================
        Event Detail Content & Sidebar
    ============================== -->
    <section class="ed-section pt-3 ed-reveal">
        <div class="container">
            <div class="row g-4 align-items-start">
                <div class="col-lg-8">
                    <article class="nu-card p-4 p-md-5">
                        <!-- Event Quick Info Bar -->
                        <div class="row g-3 mb-4">
                            <div class="col-sm-4">
                                <div class="ed-info-tile">
                                    <span class="ed-info-label"><i class="far fa-calendar-alt text-success me-1"></i> Tanggal Kegiatan</span>
                                    <span class="ed-info-value">{{ \Carbon\Carbon::parse($event->event_date ?? $event->start_date)->format('d M Y') }}</span>
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="ed-info-tile">
                                    <span class="ed-info-label"><i class="far fa-tag text-warning me-1"></i> Kategori</span>
                                    <span class="ed-info-value">{{ optional($event->eventCategories)->category_name ?? 'Kegiatan Sekolah' }}</span>
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="ed-info-tile">
                                    <span class="ed-info-label"><i class="far fa-school text-success me-1"></i> Penyelenggara</span>
                                    <span class="ed-info-value">{{ $settings['site_name'] ?? 'SMP Islam Nurul Ulum' }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="rounded-4 overflow-hidden mb-4 border">
                            <img src="{{ asset('storage/' . $event->image) }}" alt="{{ $event->event_name }}" class="w-100" style="max-height: 440px; object-fit: cover;">
                        </div>

                        <h2 class="h3 fw-bold text-dark mb-3">{{ $event->event_name }}</h2>

                        <div class="ed-prose">
                            {!! $event->description !!}
                        </div>

                        <div class="mt-4 pt-4 border-top d-flex flex-wrap align-items-center justify-content-between gap-3">
                            <a href="{{ route('events') }}" class="ed-nav-btn-outline">
                                <i class="far fa-arrow-left"></i> Kembali ke Daftar Event
                            </a>
                            <div class="d-flex align-items-center gap-2">
                                <a href="https://wa.me/?text={{ urlencode($event->event_name . ' - ' . url()->current()) }}" target="_blank" rel="noopener" class="ed-share-pill">
                                    <i class="fab fa-whatsapp text-success"></i> Bagikan Event
                                </a>
                            </div>
                        </div>
                    </article>
                </div>

                <!-- Sidebar -->
                <div class="col-lg-4">
                    <aside class="sidebar-area">
                        <div class="widget">
                            <h3 class="widget_title">Event Terbaru Lainnya</h3>
                            <div class="d-flex flex-column gap-3">
                                @forelse ($recentEvents as $post)
                                    <div class="d-flex align-items-center gap-3 pb-3 border-bottom">
                                        <div class="rounded-3 overflow-hidden flex-shrink-0 border" style="width: 78px; height: 64px;">
                                            <a href="{{ route('events-detail', $post->slug) }}">
                                                <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->event_name }}" class="w-100 h-100 object-fit-cover">
                                            </a>
                                        </div>
                                        <div>
                                            <h4 class="h6 fw-semibold mb-1" style="font-size: 0.9rem; line-height: 1.35;">
                                                <a class="text-dark text-decoration-none" href="{{ route('events-detail', $post->slug) }}">
                                                    {{ Str::limit($post->event_name, 50) }}
                                                </a>
                                            </h4>
                                            <span class="small text-muted">
                                                {{ \Carbon\Carbon::parse($post->event_date ?? $post->start_date)->format('d M Y') }}
                                            </span>
                                        </div>
                                    </div>
                                @empty
                                    <p class="text-muted small mb-0">Belum ada event lainnya.</p>
                                @endforelse
                            </div>
                        </div>

                        <div class="ed-sidebar-promo">
                            <span class="badge rounded-pill bg-white text-dark px-3 py-1 mb-2 fw-bold small">
                                PPDB {{ date('Y') }}
                            </span>
                            <h3 class="h5 text-white fw-bold mb-2">Pendaftaran Siswa Baru</h3>
                            <p class="small text-white-50 mb-3">
                                Bergabunglah bersama {{ $settings['site_name'] ?? 'SMP Islam Nurul Ulum' }}.
                            </p>
                            <a href="{{ route('ppdb') }}" class="ed-btn-white w-100">
                                Daftar Sekarang
                            </a>
                        </div>
                    </aside>
                </div>
            </div>
        </div>
    </section>
@endsection

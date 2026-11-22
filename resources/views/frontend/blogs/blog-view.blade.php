@extends('frontend._partials.main')

@section('main-content')
    <!--==============================
        Editorial Page Hero Card
    ============================== -->
    <div class="breadcumb-wrapper">
        <div class="container">
            <div class="breadcumb-content text-center">
                <div class="ed-compound-badge mb-3">
                    <span class="ed-badge-tag">Jurnal</span>
                    <span class="ed-badge-text">Informasi, Prestasi &amp; Artikel Sekolah</span>
                </div>
                <h1 class="breadcumb-title">Berita &amp; Publikasi Terbaru</h1>
                <p class="ed-page-hero-sub">
                    Ikuti perkembangan kegiatan akademik, prestasi siswa, serta pengumuman resmi dari {{ $settings['site_name'] ?? 'SMP Islam Nurul Ulum Kemiri' }}.
                </p>
                <ul class="breadcumb-menu">
                    <li><a href="{{ route('home-dashboard') }}">Beranda</a></li>
                    <li>Berita</li>
                </ul>
            </div>
        </div>
    </div>

    <!--==============================
        Featured Article + Blog Grid
    ============================== -->
    <section class="ed-section pt-3 ed-reveal" id="blog-sec">
        <div class="container">
            <!-- Category Filter Pills -->
            @if(isset($categories) && count($categories) > 0)
                <div class="d-flex flex-wrap align-items-center justify-content-center gap-2 mb-5">
                    <a href="{{ route('blogs') }}" class="ed-filter-btn active text-decoration-none">
                        Semua Artikel
                    </a>
                    @foreach($categories as $cat)
                        <span class="ed-share-pill">
                            <i class="fas fa-tag text-success" style="font-size: 0.7rem;"></i> {{ $cat->name }}
                        </span>
                    @endforeach
                </div>
            @endif

            @if($blogs->count() > 0)
                <!-- Featured Top Article (First Item on Page 1) -->
                @php $featured = $blogs->first(); @endphp
                <div class="nu-card p-3 p-md-4 mb-5">
                    <div class="row g-4 align-items-center">
                        <div class="col-lg-6">
                            <div class="rounded-4 overflow-hidden position-relative border" style="height: 320px;">
                                <a href="{{ route('blogs-detail', $featured->slug) }}">
                                    <img src="{{ asset('storage/' . $featured->image) }}" alt="{{ $featured->title }}" class="w-100 h-100 object-fit-cover">
                                </a>
                                <span class="nu-post-category-badge" style="background: var(--ed-orange); color: #111827;">
                                    <i class="fas fa-bolt me-1"></i> Sorotan Utama
                                </span>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="pe-lg-3">
                                <div class="nu-post-meta mb-2">
                                    <span><i class="far fa-user"></i> {{ optional($featured->author)->name ?? 'Admin Sekolah' }}</span>
                                    <span><i class="far fa-calendar-alt"></i> {{ \Carbon\Carbon::parse($featured->created_at)->format('d M Y') }}</span>
                                </div>
                                <h2 class="h3 fw-bold mb-3">
                                    <a href="{{ route('blogs-detail', $featured->slug) }}" class="text-dark text-decoration-none">
                                        {{ $featured->title }}
                                    </a>
                                </h2>
                                <p class="text-muted mb-4">
                                    {{ Str::limit(strip_tags($featured->description), 180) }}
                                </p>
                                <a href="{{ route('blogs-detail', $featured->slug) }}" class="th-btn">
                                    Baca Artikel Lengkap <i class="far fa-arrow-right ms-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Grid of Articles -->
                <div class="row g-4">
                    @foreach ($blogs as $blog)
                        <div class="col-md-6 col-lg-4">
                            <article class="nu-post-card">
                                <div class="nu-post-thumb">
                                    <a href="{{ route('blogs-detail', $blog->slug) }}">
                                        <img src="{{ asset('storage/' . $blog->image) }}" alt="{{ $blog->title }}">
                                    </a>
                                    <div class="nu-post-date-badge">
                                        <span class="day">{{ \Carbon\Carbon::parse($blog->created_at)->format('d') }}</span>
                                        <span class="month">{{ \Carbon\Carbon::parse($blog->created_at)->format('M') }}</span>
                                    </div>
                                </div>
                                <div class="nu-post-body">
                                    <div class="nu-post-meta">
                                        <span><i class="far fa-user"></i> {{ optional($blog->author)->name ?? 'Admin' }}</span>
                                        <span><i class="far fa-calendar"></i> {{ \Carbon\Carbon::parse($blog->created_at)->format('d M Y') }}</span>
                                    </div>
                                    <h3 class="nu-post-title">
                                        <a href="{{ route('blogs-detail', $blog->slug) }}">{{ $blog->title }}</a>
                                    </h3>
                                    <p class="nu-post-excerpt">
                                        {{ Str::limit(strip_tags($blog->description), 115) }}
                                    </p>
                                    <div class="nu-post-footer">
                                        <a href="{{ route('blogs-detail', $blog->slug) }}" class="nu-link-btn">
                                            Baca Selengkapnya <i class="far fa-arrow-right"></i>
                                        </a>
                                    </div>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="ed-empty-state">
                    <div class="ed-solution-icon mb-3">
                        <i class="fal fa-newspaper"></i>
                    </div>
                    <h3 class="h5 fw-bold mb-1">Belum Ada Berita</h3>
                    <p class="text-muted mb-0">Artikel dan informasi terbaru sekolah akan segera dipublikasikan.</p>
                </div>
            @endif

            @if(method_exists($blogs, 'links'))
                <div class="row mt-5">
                    <div class="col-12 d-flex justify-content-center">
                        <div class="th-pagination">
                            {{ $blogs->links() }}
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection

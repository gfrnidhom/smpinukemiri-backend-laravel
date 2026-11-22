@extends('frontend._partials.main')

@php
    $blogImageUrl = Str::startsWith($blogs['image'] ?? '', ['http://', 'https://'])
        ? $blogs['image']
        : asset('storage/' . ($blogs['image'] ?? ''));
@endphp

@section('seo')
    <meta name="description" content="{{ Str::limit(strip_tags($blogs['description']), 160) }}">
    <meta name="keywords" content="smp islam nurul ulum, {{ $blogs['title'] }}">
    <meta name="author" content="{{ $author['name'] ?? 'SMP Islam Nurul Ulum' }}">

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="article">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="{{ $blogs['title'] }}">
    <meta property="og:description" content="{{ Str::limit(strip_tags($blogs['description']), 160) }}">
    <meta property="og:image" content="{{ $blogImageUrl }}">

    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="{{ url()->current() }}">
    <meta property="twitter:title" content="{{ $blogs['title'] }}">
    <meta property="twitter:description" content="{{ Str::limit(strip_tags($blogs['description']), 160) }}">
    <meta property="twitter:image" content="{{ $blogImageUrl }}">
@endsection

@section('main-content')
    <!--==============================
        Editorial Article Header Card
    ============================== -->
    <div class="breadcumb-wrapper">
        <div class="container">
            <div class="breadcumb-content text-center">
                <div class="ed-compound-badge mb-3">
                    <span class="ed-badge-tag">Artikel</span>
                    <span class="ed-badge-text">Diterbitkan {{ \Carbon\Carbon::parse($blogs['created_at'])->format('d M Y') }}</span>
                </div>
                <h1 class="breadcumb-title fs-2 mx-auto" style="max-width: 820px;">{{ $blogs['title'] }}</h1>
                <ul class="breadcumb-menu">
                    <li><a href="{{ route('home-dashboard') }}">Beranda</a></li>
                    <li><a href="{{ route('blogs') }}">Berita</a></li>
                    <li>Baca Artikel</li>
                </ul>
            </div>
        </div>
    </div>

    <!--==============================
        Article Body, Share Bar & Sidebar
    ============================== -->
    <section class="ed-section pt-3 ed-reveal">
        <div class="container">
            <div class="row g-4 align-items-start">
                <!-- Left: Main Article Column -->
                <div class="col-lg-8">
                    <article class="nu-card p-4 p-md-5 mb-4">
                        <!-- Author & Share Top Bar -->
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 pb-3 mb-4 border-bottom">
                            <div class="d-flex align-items-center gap-3">
                                <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-white" style="width: 42px; height: 42px; background: var(--ed-green);">
                                    {{ strtoupper(substr($author['name'] ?? 'A', 0, 1)) }}
                                </div>
                                <div>
                                    <strong class="d-block text-dark small">{{ $author['name'] ?? 'Admin Sekolah' }}</strong>
                                    <span class="small text-muted">{{ \Carbon\Carbon::parse($blogs['created_at'])->format('d F Y') }}</span>
                                </div>
                            </div>

                            <div class="d-flex align-items-center gap-2">
                                <a href="https://wa.me/?text={{ urlencode($blogs['title'] . ' - ' . url()->current()) }}" target="_blank" rel="noopener" class="ed-share-pill">
                                    <i class="fab fa-whatsapp text-success"></i> Bagikan
                                </a>
                                <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}" target="_blank" rel="noopener" class="ed-share-pill">
                                    <i class="fab fa-facebook-f text-primary"></i> Share
                                </a>
                            </div>
                        </div>

                        <!-- Featured Image -->
                        <div class="rounded-4 overflow-hidden mb-4 border">
                            <img src="{{ $blogImageUrl }}" alt="{{ $blogs['title'] }}" class="w-100" style="max-height: 450px; object-fit: cover;">
                        </div>

                        <!-- Article Rich Text -->
                        <div class="ed-prose">
                            {!! $blogs['description'] !!}
                        </div>
                    </article>

                    <!-- Komentar Pembaca -->
                    <div class="nu-card p-4 p-md-5 mb-4">
                        <div class="d-flex align-items-center justify-content-between mb-4 pb-3 border-bottom">
                            <h3 class="h5 fw-bold mb-0">
                                Diskusi &amp; Komentar ({{ count($comments) }})
                            </h3>
                            <span class="ed-section-pill mb-0"><i class="far fa-comments text-success"></i> Terverifikasi</span>
                        </div>

                        @if(count($comments) > 0)
                            <div class="d-flex flex-column gap-3">
                                @foreach ($comments as $comment)
                                    <div class="ed-info-tile d-flex gap-3 align-items-start">
                                        <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold flex-shrink-0 text-white" style="width: 42px; height: 42px; background: var(--ed-green);">
                                            {{ strtoupper(substr($comment->name, 0, 1)) }}
                                        </div>
                                        <div class="flex-grow-1">
                                            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-1">
                                                <h4 class="h6 fw-bold mb-0 text-dark">{{ $comment->name }}</h4>
                                                <span class="small text-muted">
                                                    {{ function_exists('dateFormat') ? dateFormat($comment->created_at) : \Carbon\Carbon::parse($comment->created_at)->format('d M Y') }}
                                                </span>
                                            </div>
                                            <p class="mb-0 small text-secondary">{{ strip_tags($comment->description) }}</p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="ed-empty-state py-4">
                                <p class="text-muted small mb-0">Belum ada komentar pada artikel ini. Jadilah yang pertama memberikan tanggapan!</p>
                            </div>
                        @endif
                    </div>

                    <!-- Form Komentar -->
                    <div class="nu-form-card mb-0">
                        <span class="ed-section-pill"><i class="far fa-pen text-warning"></i> Tulis Tanggapan</span>
                        <h3 class="h5 fw-bold mb-1">Tinggalkan Komentar</h3>
                        <p class="text-muted small mb-4">Alamat email Anda tidak akan dipublikasikan. Kolom bertanda <span class="text-danger">*</span> wajib diisi.</p>

                        <form action="{{ route('sendComment', $blogs['slug']) }}" id="commentForm" method="POST">
                            @csrf
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="nu-form-label">Nama Lengkap <span class="text-danger">*</span></label>
                                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" placeholder="Nama lengkap Anda" value="{{ old('name') }}" required>
                                    @error('name')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="nu-form-label">Email <span class="text-danger">*</span></label>
                                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" placeholder="nama@email.com" value="{{ old('email') }}" required>
                                    @error('email')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-12">
                                    <label class="nu-form-label">Komentar <span class="text-danger">*</span></label>
                                    <textarea name="description" id="desc" rows="4" class="form-control @error('description') is-invalid @enderror" placeholder="Tulis komentar Anda..." required>{{ old('description') }}</textarea>
                                    @error('description')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="th-btn">
                                        Kirim Komentar
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Right: Sidebar -->
                <div class="col-lg-4">
                    <aside class="sidebar-area">
                        <div class="widget widget_categories">
                            <h3 class="widget_title">Kategori Berita</h3>
                            <ul>
                                @foreach ($categories as $cat)
                                    <li>
                                        <a href="{{ route('blogs') }}">
                                            <span>{{ $cat->name }}</span>
                                            <i class="far fa-angle-right small"></i>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>

                        <div class="widget">
                            <h3 class="widget_title">Berita Terkait</h3>
                            <div class="d-flex flex-column gap-3">
                                @forelse ($relatedPosts as $post)
                                    <div class="d-flex align-items-center gap-3 pb-3 border-bottom">
                                        <div class="rounded-3 overflow-hidden flex-shrink-0 border" style="width: 78px; height: 64px;">
                                            <a href="{{ route('blogs-detail', $post->slug) }}">
                                                <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}" class="w-100 h-100 object-fit-cover">
                                            </a>
                                        </div>
                                        <div>
                                            <h4 class="h6 fw-semibold mb-1" style="font-size: 0.9rem; line-height: 1.35;">
                                                <a class="text-dark text-decoration-none" href="{{ route('blogs-detail', $post->slug) }}">
                                                    {{ Str::limit($post->title, 50) }}
                                                </a>
                                            </h4>
                                            <span class="small text-muted">
                                                {{ function_exists('dateFormat') ? dateFormat($post->created_at) : \Carbon\Carbon::parse($post->created_at)->format('d M Y') }}
                                            </span>
                                        </div>
                                    </div>
                                @empty
                                    <p class="text-muted small mb-0">Belum ada berita terkait lainnya.</p>
                                @endforelse
                            </div>
                        </div>

                        <div class="ed-sidebar-promo">
                            <span class="badge rounded-pill bg-white text-dark px-3 py-1 mb-2 fw-bold small">
                                PPDB {{ date('Y') }}
                            </span>
                            <h3 class="h5 text-white fw-bold mb-2">Pendaftaran Siswa Baru</h3>
                            <p class="small text-white-50 mb-3">
                                Daftarkan putra-putri Anda di {{ $settings['site_name'] ?? 'SMP Islam Nurul Ulum' }}.
                            </p>
                            <a href="{{ route('ppdb') }}" class="ed-btn-white w-100">
                                Info PPDB
                            </a>
                        </div>
                    </aside>
                </div>
            </div>
        </div>
    </section>
@endsection

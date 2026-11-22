@extends('frontend._partials.main')

@section('main-content')
    <div class="breadcumb-wrapper">
        <div class="container">
            <div class="breadcumb-content text-center">
                <span class="ed-section-pill"><i class="far fa-images text-success"></i> Dokumentasi</span>
                <h1 class="breadcumb-title">Galeri Sekolah</h1>
                <ul class="breadcumb-menu">
                    <li><a href="{{ route('home-dashboard') }}">Beranda</a></li>
                    <li>Galeri</li>
                </ul>
            </div>
        </div>
    </div>

    <section class="ed-section">
        <div class="container">
            <div class="row g-4">
                @if(isset($gallery) && count($gallery) > 0)
                    @foreach ($gallery as $item)
                        <div class="col-lg-4 col-sm-6">
                            <div class="nu-post-card pb-3">
                                <div class="nu-post-thumb" style="height: 240px;">
                                    <img src="{{ asset('storage/' . (method_exists($item, 'getRelativePathname') ? $item->getRelativePathname() : $item->image)) }}" alt="Galeri Sekolah">
                                </div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="col-12">
                        <div class="ed-empty-state">
                            <div class="ed-solution-icon mb-3">
                                <i class="fal fa-images"></i>
                            </div>
                            <h3 class="h5 fw-bold mb-1">Galeri Belum Tersedia</h3>
                            <p class="text-muted mb-0">Dokumentasi kegiatan sekolah akan segera ditampilkan di halaman ini.</p>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </section>
@endsection

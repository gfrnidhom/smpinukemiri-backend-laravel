@extends('frontend._partials.main')

@section('main-content')
    <div class="breadcumb-wrapper">
        <div class="container">
            <div class="breadcumb-content text-center">
                <span class="ed-section-pill"><i class="far fa-trophy text-warning"></i> Akademik &amp; Ekstrakurikuler</span>
                <h1 class="breadcumb-title">Program Unggulan</h1>
                <ul class="breadcumb-menu">
                    <li><a href="{{ route('home-dashboard') }}">Beranda</a></li>
                    <li>Program Unggulan</li>
                </ul>
            </div>
        </div>
    </div>

    <section class="ed-section">
        <div class="container">
            <div class="row g-4 justify-content-center">
                @forelse ($programs as $program)
                    <div class="col-lg-4 col-md-6">
                        <div class="nu-card">
                            @if(!empty($program->image))
                                <div class="rounded-4 overflow-hidden mb-3" style="height: 190px;">
                                    <img src="{{ asset('storage/' . $program->image) }}" alt="{{ $program->program_name ?? $program->name }}" class="w-100 h-100 object-fit-cover">
                                </div>
                            @else
                                <div class="ed-solution-icon mb-3">
                                    <i class="fal fa-medal"></i>
                                </div>
                            @endif
                            <h3 class="h5 fw-bold text-dark mb-2">{{ $program->program_name ?? $program->name }}</h3>
                            <p class="small text-muted mb-0">{{ strip_tags($program->description) }}</p>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="ed-empty-state">
                            <p class="text-muted mb-0">Data program unggulan belum tersedia.</p>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>
@endsection

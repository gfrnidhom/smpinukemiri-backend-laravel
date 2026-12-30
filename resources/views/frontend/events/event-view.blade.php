@extends('frontend._partials.main')

@section('main-content')
    <!--==============================
        Editorial Page Hero Card
    ============================== -->
    <div class="breadcumb-wrapper">
        <div class="container">
            <div class="breadcumb-content text-center">
                <div class="ed-compound-badge mb-3">
                    <span class="ed-badge-tag">Agenda</span>
                    <span class="ed-badge-text">Kalender Kegiatan &amp; Acara Sekolah</span>
                </div>
                <h1 class="breadcumb-title">Agenda &amp; Event Kami</h1>
                <p class="ed-page-hero-sub">
                    Dokumentasi dan jadwal pelaksanaan kegiatan akademik, keagamaan, maupun lomba di {{ $settings['site_name'] ?? 'SMP Islam Nurul Ulum Kemiri' }}.
                </p>
                <ul class="breadcumb-menu">
                    <li><a href="{{ route('home-dashboard') }}">Beranda</a></li>
                    <li>Event</li>
                </ul>
            </div>
        </div>
    </div>

    <!--==============================
        Events Grid Section
    ============================== -->
    <section class="ed-section pt-3 ed-reveal">
        <div class="container">
            <div class="row g-4">
                @forelse ($events as $event)
                    <div class="col-md-6 col-lg-4">
                        <article class="nu-post-card">
                            <div class="nu-post-thumb">
                                <a href="{{ route('events-detail', $event->slug) }}">
                                    <img src="{{ asset('storage/' . $event->image) }}" alt="{{ $event->event_name }}">
                                </a>
                                @if(!empty($event->eventCategories))
                                    <span class="nu-post-category-badge">
                                        {{ $event->eventCategories->category_name }}
                                    </span>
                                @endif
                                @if(!empty($event->start_date))
                                    <div class="nu-post-date-badge">
                                        <span class="day">{{ \Carbon\Carbon::parse($event->start_date)->format('d') }}</span>
                                        <span class="month">{{ \Carbon\Carbon::parse($event->start_date)->format('M') }}</span>
                                    </div>
                                @endif
                            </div>

                            <div class="nu-post-body">
                                <div class="nu-post-meta">
                                    <span>
                                        <i class="far fa-calendar-check"></i>
                                        {{ \Carbon\Carbon::parse($event->start_date ?? $event->created_at)->locale('id')->translatedFormat('d F Y') }}
                                    </span>
                                    <span>
                                        <i class="far fa-map-marker-alt"></i>
                                        {{ $settings['site_name'] ?? 'SMP Islam Nurul Ulum' }}
                                    </span>
                                </div>

                                <h3 class="nu-post-title">
                                    <a href="{{ route('events-detail', $event->slug) }}">{{ $event->event_name }}</a>
                                </h3>

                                @if(!empty($event->description))
                                    <p class="nu-post-excerpt">
                                        {{ Str::limit(strip_tags($event->description), 110) }}
                                    </p>
                                @endif

                                <div class="nu-post-footer">
                                    <a href="{{ route('events-detail', $event->slug) }}" class="nu-link-btn">
                                        Lihat Detail Event <i class="far fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </article>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="ed-empty-state">
                            <div class="ed-solution-icon mb-3">
                                <i class="fal fa-calendar-times"></i>
                            </div>
                            <h3 class="h5 fw-bold mb-1">Belum Ada Agenda Event</h3>
                            <p class="text-muted mb-0">Jadwal kegiatan dan event terbaru sekolah akan segera diperbarui.</p>
                        </div>
                    </div>
                @endforelse
            </div>

            @if(method_exists($events, 'links'))
                <div class="row mt-5">
                    <div class="col-12 d-flex justify-content-center">
                        <div class="th-pagination">
                            {{ $events->links() }}
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection

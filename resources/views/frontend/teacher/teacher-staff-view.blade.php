@extends('frontend._partials.main')

@section('main-content')
    <div class="breadcumb-wrapper">
        <div class="container">
            <div class="breadcumb-content text-center">
                <span class="ed-section-pill">Sumber Daya Manusia</span>
                <h1 class="breadcumb-title">Guru dan Staf</h1>
                <p class="ed-page-hero-sub">
                    Pendidik dan tenaga kependidikan profesional yang membimbing siswa {{ $settings['site_name'] ?? 'SMP Islam Nurul Ulum' }}.
                </p>
                <nav aria-label="Breadcrumb">
                    <ol class="breadcumb-menu">
                        <li><a href="{{ route('home-dashboard') }}">Beranda</a></li>
                        <li aria-current="page">Guru dan Staf</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <section class="ed-section" aria-labelledby="staff-heading">
        <div class="container">
            <div class="d-flex flex-column flex-md-row align-items-md-end justify-content-between mb-5 gap-3">
                <div>
                    <span class="ed-section-pill">Tim Pendidik</span>
                    <h2 id="staff-heading" class="sec-title mb-0">Daftar Guru &amp; Tenaga Kependidikan</h2>
                </div>

                <!-- WAI-ARIA Accessible Filter Tabs -->
                <div class="ed-filter-tabs" role="tablist" aria-label="Filter Kategori Pendidik">
                    <button type="button" class="ed-filter-btn active" role="tab" aria-selected="true" onclick="filterStaff('all', this)">
                        Semua ({{ $teacher->count() + $staff->count() }})
                    </button>
                    <button type="button" class="ed-filter-btn" role="tab" aria-selected="false" onclick="filterStaff('guru', this)">
                        Dewan Guru ({{ $teacher->count() }})
                    </button>
                    <button type="button" class="ed-filter-btn" role="tab" aria-selected="false" onclick="filterStaff('staf', this)">
                        Staf TU ({{ $staff->count() }})
                    </button>
                </div>
            </div>

            <div class="row g-4" id="staff-grid" aria-live="polite">
                @foreach ($teacher as $item)
                    <div class="col-sm-6 col-lg-4 col-xl-3 staff-item" data-category="guru">
                        <article class="ed-educator-card">
                            <div class="ed-educator-thumb">
                                <img src="{{ asset('storage/' . $item->image) }}" alt="{{ trim($item->first_name . ' ' . $item->last_name) }}">
                            </div>
                            <div class="ed-educator-body">
                                <h3 class="ed-educator-name">
                                    {{ trim($item->first_name . ' ' . $item->last_name) }}{{ !empty($item->title) ? ', ' . $item->title : '' }}
                                </h3>
                                <p class="ed-educator-role">
                                    {{ $item->specialization ?: 'Guru Mata Pelajaran' }}
                                </p>
                                <span class="ed-educator-pill">
                                    NIP: {{ $item->nip ?: '-' }}
                                </span>
                            </div>
                        </article>
                    </div>
                @endforeach

                @foreach ($staff as $item)
                    <div class="col-sm-6 col-lg-4 col-xl-3 staff-item" data-category="staf">
                        <article class="ed-educator-card">
                            <div class="ed-educator-thumb">
                                <img src="{{ asset('storage/' . $item->image) }}" alt="{{ trim($item->first_name . ' ' . $item->last_name) }}">
                            </div>
                            <div class="ed-educator-body">
                                <h3 class="ed-educator-name">
                                    {{ trim($item->first_name . ' ' . $item->last_name) }}{{ !empty($item->title) ? ', ' . $item->title : '' }}
                                </h3>
                                <p class="ed-educator-role">
                                    {{ $item->specialization ?: 'Staf Tata Usaha' }}
                                </p>
                                <span class="ed-educator-pill accent">
                                    NIP: {{ $item->nip ?: '-' }}
                                </span>
                            </div>
                        </article>
                    </div>
                @endforeach

                @if($teacher->isEmpty() && $staff->isEmpty())
                    <div class="col-12">
                        <div class="ed-empty-state" role="status">
                            <h3 class="h5">Data Guru &amp; Staf Belum Tersedia</h3>
                            <p class="text-sm mb-0">Daftar pendidik dan staf sedang dalam proses pembaruan data.</p>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </section>

    <script>
        function filterStaff(category, btn) {
            document.querySelectorAll('.ed-filter-btn').forEach(function(el) {
                el.classList.remove('active');
                el.setAttribute('aria-selected', 'false');
            });
            btn.classList.add('active');
            btn.setAttribute('aria-selected', 'true');

            document.querySelectorAll('.staff-item').forEach(function(item) {
                if (category === 'all' || item.getAttribute('data-category') === category) {
                    item.hidden = false;
                } else {
                    item.hidden = true;
                }
            });
        }
    </script>
@endsection

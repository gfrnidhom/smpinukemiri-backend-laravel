@extends('frontend._partials.main')

@section('main-content')
    <!--==============================
        Editorial Page Hero Card
    ============================== -->
    <div class="breadcumb-wrapper">
        <div class="container">
            <div class="breadcumb-content text-center">
                <div class="ed-compound-badge mb-3">
                    <span class="ed-badge-tag">Dashboard</span>
                    <span class="ed-badge-text">Status &amp; Riwayat Pendaftaran Siswa</span>
                </div>
                <h1 class="breadcumb-title">Riwayat Pendaftaran PPDB</h1>
                <p class="ed-page-hero-sub">
                    Pantau status verifikasi dokumen pendaftaran Anda dan unduh bukti pendaftaran resmi (PDF).
                </p>
                <ul class="breadcumb-menu">
                    <li><a href="{{ route('home-dashboard') }}">Beranda</a></li>
                    <li><a href="{{ route('ppdb') }}">PPDB</a></li>
                    <li>Riwayat</li>
                </ul>
            </div>
        </div>
    </div>

    <!--==============================
        Registration History List
    ============================== -->
    <section class="ed-section pt-3 ed-reveal">
        <div class="container">
            <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between mb-4 gap-3">
                <div>
                    <span class="ed-section-pill"><i class="far fa-clipboard-check text-success"></i> Data Pendaftar</span>
                    <h2 class="h4 fw-bold mb-0">Daftar Pengajuan PPDB Anda</h2>
                </div>
                <a href="{{ route('ppdb') }}" class="ed-nav-btn-outline">
                    <i class="far fa-calendar-alt"></i> Lihat Gelombang PPDB
                </a>
            </div>

            @if($registrationStudent->isNotEmpty())
                <div class="nu-table-card">
                    <div class="table-responsive">
                        <table class="nu-table">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>No. Registrasi</th>
                                    <th>NISN</th>
                                    <th>Nama Lengkap</th>
                                    <th>Tanggal Daftar</th>
                                    <th>Status Verifikasi</th>
                                    <th class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($registrationStudent as $index => $p)
                                    <tr>
                                        <td class="fw-semibold">{{ $index + 1 }}</td>
                                        <td>
                                            <span class="badge rounded-pill bg-light text-dark border px-3 py-2 fw-bold">
                                                {{ $p->registration_number }}
                                            </span>
                                        </td>
                                        <td>{{ $p->nisn }}</td>
                                        <td class="fw-bold text-dark">{{ $p->full_name }}</td>
                                        <td>{{ \Carbon\Carbon::parse($p->registration_date)->format('d M Y') }}</td>
                                        <td>
                                            @if ($p->registration_status == 'Pending')
                                                <span class="nu-status-pill nu-status-pending">
                                                    <i class="fas fa-clock"></i> Menunggu Verifikasi
                                                </span>
                                            @elseif ($p->registration_status == 'Accepted')
                                                <span class="nu-status-pill nu-status-accepted">
                                                    <i class="fas fa-check-circle"></i> Diterima
                                                </span>
                                            @elseif ($p->registration_status == 'Rejected')
                                                <span class="nu-status-pill nu-status-rejected">
                                                    <i class="fas fa-times-circle"></i> Ditolak
                                                </span>
                                            @endif
                                        </td>
                                        <td class="text-end">
                                            <div class="d-inline-flex flex-wrap gap-2 justify-content-end">
                                                <a class="ed-nav-btn-outline py-1 px-3 small" href="{{ route('ppdb.showRegistrationResultDetail', $p->registration_number) }}">
                                                    <i class="far fa-eye"></i> Detail Biodata
                                                </a>
                                                <a class="th-btn th-btn-sm" href="{{ route('ppdb.showResumeRegistration', $p->registration_number) }}" target="_blank">
                                                    <i class="far fa-print"></i> Cetak Bukti PDF
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @else
                <div class="ed-empty-state">
                    <div class="ed-solution-icon mb-3">
                        <i class="fal fa-folder-open"></i>
                    </div>
                    <h3 class="h5 fw-bold mb-1">Belum Ada Riwayat Pendaftaran</h3>
                    <p class="text-muted mb-4">Anda belum melakukan pendaftaran pada gelombang PPDB mana pun.</p>
                    <a href="{{ route('ppdb') }}" class="th-btn">
                        Daftar PPDB Sekarang
                    </a>
                </div>
            @endif
        </div>
    </section>
@endsection

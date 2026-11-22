@extends('frontend._partials.main')

@section('main-content')
    <!--==============================
        Editorial Page Hero Card
    ============================== -->
    <div class="breadcumb-wrapper">
        <div class="container">
            <div class="breadcumb-content text-center">
                <div class="ed-compound-badge mb-3">
                    <span class="ed-badge-tag">Dossier</span>
                    <span class="ed-badge-text">No. Registrasi: {{ $registrationStudent->registration_number }}</span>
                </div>
                <h1 class="breadcumb-title">{{ $registrationStudent->full_name }}</h1>
                <ul class="breadcumb-menu">
                    <li><a href="{{ route('home-dashboard') }}">Beranda</a></li>
                    <li><a href="{{ route('ppdb.showRegistrationResult') }}">Riwayat PPDB</a></li>
                    <li>Detail Pendaftar</li>
                </ul>
            </div>
        </div>
    </div>

    <!--==============================
        Student Dossier Section
    ============================== -->
    <section class="ed-section pt-2 ed-reveal">
        <div class="container">
            <!-- Top Action & Status Bar -->
            <div class="nu-card p-4 mb-4">
                <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                    <div class="d-flex align-items-center gap-3 flex-wrap">
                        <a href="{{ route('ppdb.showRegistrationResult') }}" class="ed-nav-btn-outline py-2 px-3 small">
                            <i class="far fa-arrow-left me-1"></i> Kembali
                        </a>
                        <div>
                            <span class="small text-muted d-block">Nomor Registrasi Resmi</span>
                            <strong class="fs-5 text-dark">{{ $registrationStudent->registration_number }}</strong>
                        </div>
                    </div>

                    <div class="d-flex align-items-center gap-3 flex-wrap">
                        @if ($registrationStudent->registration_status == 'Pending')
                            <span class="nu-status-pill nu-status-pending">
                                <i class="fas fa-clock"></i> Status: Menunggu Verifikasi
                            </span>
                        @elseif ($registrationStudent->registration_status == 'Accepted')
                            <span class="nu-status-pill nu-status-accepted">
                                <i class="fas fa-check-circle"></i> Status: Diterima
                            </span>
                        @elseif ($registrationStudent->registration_status == 'Rejected')
                            <span class="nu-status-pill nu-status-rejected">
                                <i class="fas fa-times-circle"></i> Status: Ditolak
                            </span>
                        @endif

                        <a href="{{ route('ppdb.showResumeRegistration', $registrationStudent->registration_number) }}" target="_blank" class="th-btn th-btn-sm">
                            <i class="far fa-print"></i> Cetak Formulir Bukti (PDF)
                        </a>
                    </div>
                </div>
            </div>

            <!-- Student Biodata & Photo -->
            <div class="nu-card p-4 p-lg-5 mb-4">
                <div class="row g-4 g-lg-5 align-items-start">
                    <div class="col-lg-4 text-center">
                        <div class="rounded-4 overflow-hidden border mx-auto shadow-xs" style="max-width: 280px; background: linear-gradient(180deg, #e7f3ec 0%, #d8ece0 100%);">
                            @if(!empty($registrationStudent->documents->pas_foto))
                                <img src="{{ asset('storage/' . $registrationStudent->documents->pas_foto) }}" alt="{{ $registrationStudent->full_name }}" class="w-100" style="height: 350px; object-fit: cover;">
                            @else
                                <div class="d-flex align-items-center justify-content-center" style="height: 300px;">
                                    <i class="fal fa-user fa-4x text-muted"></i>
                                </div>
                            @endif
                        </div>
                        <div class="mt-3">
                            <span class="ed-educator-pill">Calon Peserta Didik</span>
                        </div>
                    </div>

                    <div class="col-lg-8">
                        <span class="ed-section-pill"><i class="far fa-user-graduate text-success"></i> Identitas Calon Siswa</span>
                        <h2 class="sec-title mb-1">{{ $registrationStudent->full_name }}</h2>
                        <p class="text-success fw-semibold small mb-4">
                            NISN: {{ $registrationStudent->nisn }} &bull; NIK: {{ $registrationStudent->nik }}
                        </p>

                        <div class="row g-3">
                            <div class="col-sm-6">
                                <div class="ed-info-tile">
                                    <span class="ed-info-label"><i class="far fa-calendar-alt text-success me-1"></i> Tempat, Tanggal Lahir</span>
                                    <span class="ed-info-value">
                                        {{ $registrationStudent->birthplace }}, {{ \Carbon\Carbon::parse($registrationStudent->birthdate)->format('d M Y') }}
                                    </span>
                                </div>
                            </div>

                            <div class="col-sm-6">
                                <div class="ed-info-tile">
                                    <span class="ed-info-label"><i class="far fa-venus-mars text-warning me-1"></i> Jenis Kelamin</span>
                                    <span class="ed-info-value">
                                        @if ($registrationStudent->gender == 'Male')
                                            Laki-laki
                                        @elseif ($registrationStudent->gender == 'Female')
                                            Perempuan
                                        @else
                                            {{ $registrationStudent->gender }}
                                        @endif
                                    </span>
                                </div>
                            </div>

                            <div class="col-sm-6">
                                <div class="ed-info-tile">
                                    <span class="ed-info-label"><i class="far fa-mosque text-success me-1"></i> Agama</span>
                                    <span class="ed-info-value">
                                        @if ($registrationStudent->religion == 'Islam')
                                            Islam
                                        @elseif ($registrationStudent->religion == 'Christian')
                                            Kristen
                                        @elseif ($registrationStudent->religion == 'Catholic')
                                            Katolik
                                        @elseif ($registrationStudent->religion == 'Hindu')
                                            Hindu
                                        @elseif ($registrationStudent->religion == 'Buddhist')
                                            Buddha
                                        @elseif ($registrationStudent->religion == 'Confucianism')
                                            Konghucu
                                        @else
                                            {{ $registrationStudent->religion }}
                                        @endif
                                    </span>
                                </div>
                            </div>

                            <div class="col-sm-6">
                                <div class="ed-info-tile">
                                    <span class="ed-info-label"><i class="far fa-school text-warning me-1"></i> Asal Sekolah</span>
                                    <span class="ed-info-value">
                                        {{ strtoupper($registrationStudent->previous_school) }} — {{ $registrationStudent->previous_school_name }}
                                    </span>
                                </div>
                            </div>

                            <div class="col-sm-6">
                                <div class="ed-info-tile">
                                    <span class="ed-info-label"><i class="far fa-phone-alt text-success me-1"></i> Nomor Telepon / WA</span>
                                    <span class="ed-info-value">{{ $registrationStudent->phone_number }}</span>
                                </div>
                            </div>

                            <div class="col-sm-6">
                                <div class="ed-info-tile">
                                    <span class="ed-info-label"><i class="far fa-envelope text-warning me-1"></i> Email</span>
                                    <span class="ed-info-value">{{ $registrationStudent->email }}</span>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="ed-info-tile">
                                    <span class="ed-info-label"><i class="far fa-map-marker-alt text-success me-1"></i> Alamat Lengkap</span>
                                    <span class="ed-info-value">{{ $registrationStudent->address }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Parent Info & Uploaded Documents -->
            <div class="row g-4">
                <div class="col-lg-6">
                    <div class="nu-table-card h-100">
                        <div class="p-4 border-bottom bg-white">
                            <h3 class="h6 fw-bold mb-0"><i class="far fa-users text-success me-2"></i> Data Orang Tua / Wali</h3>
                        </div>
                        <table class="nu-table">
                            <tbody>
                                <tr>
                                    <td class="text-muted">Nama Ayah</td>
                                    <td class="fw-semibold text-dark">{{ $registrationStudent->parents->father_name ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Pekerjaan Ayah</td>
                                    <td class="fw-semibold text-dark">{{ $registrationStudent->parents->father_occupation ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Nama Ibu</td>
                                    <td class="fw-semibold text-dark">{{ $registrationStudent->parents->mother_name ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Pekerjaan Ibu</td>
                                    <td class="fw-semibold text-dark">{{ $registrationStudent->parents->mother_occupation ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Nama Wali</td>
                                    <td class="fw-semibold text-dark">{{ $registrationStudent->parents->guardian_name ?: '-' }}</td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Pekerjaan Wali</td>
                                    <td class="fw-semibold text-dark">{{ $registrationStudent->parents->guardian_occupation ?: '-' }}</td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Hubungan dengan Wali</td>
                                    <td class="fw-semibold text-dark">{{ $registrationStudent->parents->guardian_relationship ?: '-' }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="nu-table-card h-100">
                        <div class="p-4 border-bottom bg-white">
                            <h3 class="h6 fw-bold mb-0"><i class="far fa-folder-open text-warning me-2"></i> Berkas Persyaratan yang Diunggah</h3>
                        </div>
                        <table class="nu-table">
                            <thead>
                                <tr>
                                    <th>Jenis Dokumen</th>
                                    <th class="text-end">Berkas</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="fw-medium">Kartu Keluarga (KK)</td>
                                    <td class="text-end">
                                        @if(!empty($registrationStudent->documents->family_card))
                                            <a class="ed-nav-btn-outline py-1 px-3 small" href="{{ asset('storage/' . $registrationStudent->documents->family_card) }}" target="_blank">
                                                <i class="far fa-eye"></i> Lihat Berkas
                                            </a>
                                        @else
                                            <span class="text-muted small">Tidak ada</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td class="fw-medium">KTP Orang Tua</td>
                                    <td class="text-end">
                                        @if(!empty($registrationStudent->documents->id_card))
                                            <a class="ed-nav-btn-outline py-1 px-3 small" href="{{ asset('storage/' . $registrationStudent->documents->id_card) }}" target="_blank">
                                                <i class="far fa-eye"></i> Lihat Berkas
                                            </a>
                                        @else
                                            <span class="text-muted small">Tidak ada</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td class="fw-medium">Akta Kelahiran</td>
                                    <td class="text-end">
                                        @if(!empty($registrationStudent->documents->birth_certificate))
                                            <a class="ed-nav-btn-outline py-1 px-3 small" href="{{ asset('storage/' . $registrationStudent->documents->birth_certificate) }}" target="_blank">
                                                <i class="far fa-eye"></i> Lihat Berkas
                                            </a>
                                        @else
                                            <span class="text-muted small">Tidak ada</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td class="fw-medium">Rapor Sekolah</td>
                                    <td class="text-end">
                                        @if(!empty($registrationStudent->documents->report_card))
                                            <a class="ed-nav-btn-outline py-1 px-3 small" href="{{ asset('storage/' . $registrationStudent->documents->report_card) }}" target="_blank">
                                                <i class="far fa-eye"></i> Lihat Berkas
                                            </a>
                                        @else
                                            <span class="text-muted small">Tidak ada</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td class="fw-medium">Ijazah / SKL</td>
                                    <td class="text-end">
                                        @if(!empty($registrationStudent->documents->diploma))
                                            <a class="ed-nav-btn-outline py-1 px-3 small" href="{{ asset('storage/' . $registrationStudent->documents->diploma) }}" target="_blank">
                                                <i class="far fa-eye"></i> Lihat Berkas
                                            </a>
                                        @else
                                            <span class="text-muted small">Tidak ada</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td class="fw-medium">Kartu PIP</td>
                                    <td class="text-end">
                                        @if(!empty($registrationStudent->documents->pip_card))
                                            <a class="ed-nav-btn-outline py-1 px-3 small" href="{{ asset('storage/' . $registrationStudent->documents->pip_card) }}" target="_blank">
                                                <i class="far fa-eye"></i> Lihat Berkas
                                            </a>
                                        @else
                                            <span class="text-muted small">Opsional</span>
                                        @endif
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

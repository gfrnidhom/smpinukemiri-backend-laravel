@extends('frontend._partials.main')

@section('main-content')
    <!--==============================
        Editorial Page Hero Card
    ============================== -->
    <div class="breadcumb-wrapper">
        <div class="container">
            <div class="breadcumb-content text-center">
                <div class="ed-compound-badge mb-3">
                    <span class="ed-badge-tag">Formulir</span>
                    <span class="ed-badge-text">{{ $ppdb->period_name ?? 'Pendaftaran Siswa Baru' }}</span>
                </div>
                <h1 class="breadcumb-title">Formulir PPDB {{ $ppdb->period_name ?? date('Y') }}</h1>
                <p class="ed-page-hero-sub">
                    Lengkapi seluruh tahapan biodata dan unggah dokumen persyaratan dengan benar.
                </p>
                <ul class="breadcumb-menu">
                    <li><a href="{{ route('home-dashboard') }}">Beranda</a></li>
                    <li><a href="{{ route('ppdb') }}">PPDB</a></li>
                    <li>Formulir</li>
                </ul>
            </div>
        </div>
    </div>

    <!--==============================
        4-Step Registration Form
    ============================== -->
    <section class="ed-section pt-2">
        <div class="container">
            <!-- Visual 4-Step Progress Bar -->
            <div class="ed-step-progress">
                <div class="ed-step-pill">
                    <div class="num">01</div>
                    <div class="txt">
                        <strong>Biodata Siswa</strong>
                        <span>Identitas &amp; Asal Sekolah</span>
                    </div>
                </div>
                <div class="ed-step-pill">
                    <div class="num">02</div>
                    <div class="txt">
                        <strong>Alamat Domisili</strong>
                        <span>Wilayah &amp; Kode Pos</span>
                    </div>
                </div>
                <div class="ed-step-pill">
                    <div class="num">03</div>
                    <div class="txt">
                        <strong>Data Orang Tua</strong>
                        <span>Ayah, Ibu &amp; Wali</span>
                    </div>
                </div>
                <div class="ed-step-pill">
                    <div class="num">04</div>
                    <div class="txt">
                        <strong>Unggah Berkas</strong>
                        <span>Foto, KK, Akta &amp; Rapor</span>
                    </div>
                </div>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger rounded-4 p-4 mb-4 border-0 shadow-sm">
                    <div class="fw-bold mb-2">
                        <i class="fas fa-exclamation-circle me-1"></i> Mohon periksa kembali isian formulir Anda:
                    </div>
                    <ul class="mb-0 small ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('ppdb.registrationStudenPost') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <!-- STEP 1: DATA CALON SISWA -->
                <div class="nu-form-card">
                    <div class="nu-form-section-header">
                        <div class="nu-form-step-badge">1</div>
                        <div>
                            <h2 class="h5 fw-bold mb-0">Data Pribadi &amp; Akademik Calon Siswa</h2>
                            <p class="text-muted small mb-0">Isi identitas sesuai dengan Ijazah / Akta Kelahiran / Kartu Keluarga.</p>
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="nu-form-label" for="period_name">Periode Pendaftaran <span class="text-danger">*</span></label>
                            <input type="hidden" id="enrollment_period_id" name="enrollment_period_id" value="{{ $ppdb->id }}">
                            <input type="text" id="period_name" name="period_name" class="form-control bg-light" value="{{ $ppdb->period_name }}" readonly>
                        </div>

                        <div class="col-md-6">
                            <label class="nu-form-label" for="registration_number">Nomor Registrasi Otomatis <span class="text-danger">*</span></label>
                            <input type="text" id="registration_number" name="registration_number" class="form-control bg-light fw-bold" value="{{ old('registration_number', $registrationNumber ?? '') }}" readonly>
                        </div>

                        <div class="col-md-6">
                            <label class="nu-form-label" for="nisn">NISN <span class="text-danger">*</span></label>
                            <input type="text" id="nisn" name="nisn" class="form-control @error('nisn') is-invalid @enderror" placeholder="Masukkan 10 digit NISN" value="{{ old('nisn') }}" required>
                            @error('nisn')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="nu-form-label" for="nik">NIK Siswa <span class="text-danger">*</span></label>
                            <input type="text" id="nik" name="nik" class="form-control @error('nik') is-invalid @enderror" placeholder="Masukkan 16 digit NIK sesuai KK" value="{{ old('nik') }}" required>
                            @error('nik')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-12">
                            <label class="nu-form-label" for="full_name">Nama Lengkap Calon Siswa <span class="text-danger">*</span></label>
                            <input type="text" id="full_name" name="full_name" class="form-control @error('full_name') is-invalid @enderror" placeholder="Nama lengkap sesuai Akta / Ijazah" value="{{ old('full_name') }}" required>
                            @error('full_name')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="nu-form-label" for="birthplace">Tempat Lahir <span class="text-danger">*</span></label>
                            <input type="text" id="birthplace" name="birthplace" class="form-control @error('birthplace') is-invalid @enderror" placeholder="Contoh: Bojonegoro" value="{{ old('birthplace') }}" required>
                            @error('birthplace')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="nu-form-label" for="birthdate">Tanggal Lahir <span class="text-danger">*</span></label>
                            <input type="date" id="birthdate" name="birthdate" class="form-control @error('birthdate') is-invalid @enderror" value="{{ old('birthdate') }}" required>
                            @error('birthdate')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="nu-form-label" for="gender">Jenis Kelamin <span class="text-danger">*</span></label>
                            <select id="gender" name="gender" class="form-control @error('gender') is-invalid @enderror" required>
                                <option value="">-- Pilih Jenis Kelamin --</option>
                                <option value="Male" {{ old('gender') == 'Male' ? 'selected' : '' }}>Laki-laki</option>
                                <option value="Female" {{ old('gender') == 'Female' ? 'selected' : '' }}>Perempuan</option>
                            </select>
                            @error('gender')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="nu-form-label" for="religion">Agama <span class="text-danger">*</span></label>
                            <select id="religion" name="religion" class="form-control @error('religion') is-invalid @enderror" required>
                                <option value="">-- Pilih Agama --</option>
                                <option value="Islam" {{ old('religion', 'Islam') == 'Islam' ? 'selected' : '' }}>Islam</option>
                                <option value="Christian" {{ old('religion') == 'Christian' ? 'selected' : '' }}>Kristen</option>
                                <option value="Catholic" {{ old('religion') == 'Catholic' ? 'selected' : '' }}>Katolik</option>
                                <option value="Hindu" {{ old('religion') == 'Hindu' ? 'selected' : '' }}>Hindu</option>
                                <option value="Buddhist" {{ old('religion') == 'Buddhist' ? 'selected' : '' }}>Buddha</option>
                                <option value="Confucianism" {{ old('religion') == 'Confucianism' ? 'selected' : '' }}>Konghucu</option>
                            </select>
                            @error('religion')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="nu-form-label" for="previous_school">Jenjang Asal Sekolah <span class="text-danger">*</span></label>
                            <select id="previous_school" name="previous_school" class="form-control @error('previous_school') is-invalid @enderror" required>
                                <option value="">-- Pilih Jenjang Asal Sekolah --</option>
                                <option value="sd" {{ old('previous_school') == 'sd' ? 'selected' : '' }}>Sekolah Dasar (SD)</option>
                                <option value="mi" {{ old('previous_school') == 'mi' ? 'selected' : '' }}>Madrasah Ibtidaiyah (MI)</option>
                            </select>
                            @error('previous_school')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="nu-form-label" for="previous_school_name">Nama Asal Sekolah <span class="text-danger">*</span></label>
                            <input type="text" id="previous_school_name" name="previous_school_name" class="form-control @error('previous_school_name') is-invalid @enderror" placeholder="Contoh: SDN Kemiri 1 / MI Nurul Ulum" value="{{ old('previous_school_name') }}" required>
                            @error('previous_school_name')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="nu-form-label" for="email">Alamat Email Aktif <span class="text-danger">*</span></label>
                            <input type="email" id="email" name="email" class="form-control @error('email') is-invalid @enderror" placeholder="contoh@email.com" value="{{ old('email', Auth::user()->email ?? '') }}" required>
                            @error('email')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="nu-form-label" for="phone_number">Nomor Telepon / WhatsApp Aktif <span class="text-danger">*</span></label>
                            <input type="text" id="phone_number" name="phone_number" class="form-control @error('phone_number') is-invalid @enderror" placeholder="08xxxxxxxxxx" value="{{ old('phone_number') }}" required>
                            @error('phone_number')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- STEP 2: ALAMAT & DOMISILI -->
                <div class="nu-form-card">
                    <div class="nu-form-section-header">
                        <div class="nu-form-step-badge" style="background: var(--ed-orange-soft); color: var(--ed-orange-dark);">2</div>
                        <div>
                            <h2 class="h5 fw-bold mb-0">Data Alamat &amp; Domisili</h2>
                            <p class="text-muted small mb-0">Pilih provinsi hingga desa/kelurahan dan lengkapi detail alamat rumah.</p>
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="nu-form-label" for="province">Provinsi <span class="text-danger">*</span></label>
                            <select id="province" name="province_id" class="form-control @error('province_id') is-invalid @enderror" required>
                                <option value="">-- Pilih Provinsi --</option>
                                @foreach ($provinces as $province)
                                    <option value="{{ $province->code }}" {{ old('province_id') == $province->code ? 'selected' : '' }}>
                                        {{ $province->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('province_id')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="nu-form-label" for="city">Kota / Kabupaten <span class="text-danger">*</span></label>
                            <select id="city" name="city_id" class="form-control @error('city_id') is-invalid @enderror" required>
                                <option value="">-- Pilih Kota/Kabupaten --</option>
                            </select>
                            @error('city_id')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="nu-form-label" for="district">Kecamatan <span class="text-danger">*</span></label>
                            <select id="district" name="district_id" class="form-control @error('district_id') is-invalid @enderror" required>
                                <option value="">-- Pilih Kecamatan --</option>
                            </select>
                            @error('district_id')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="nu-form-label" for="village">Desa / Kelurahan <span class="text-danger">*</span></label>
                            <select id="village" name="village_id" class="form-control @error('village_id') is-invalid @enderror" required>
                                <option value="">-- Pilih Desa/Kelurahan --</option>
                            </select>
                            @error('village_id')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label class="nu-form-label" for="postal_code">Kode Pos <span class="text-danger">*</span></label>
                            <input type="text" id="postal_code" name="postal_code" class="form-control @error('postal_code') is-invalid @enderror" placeholder="Contoh: 62152" value="{{ old('postal_code') }}" required>
                            @error('postal_code')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-8">
                            <label class="nu-form-label" for="address">Alamat Lengkap (Jalan, RT/RW, Dusun) <span class="text-danger">*</span></label>
                            <textarea id="address" name="address" rows="2" class="form-control @error('address') is-invalid @enderror" placeholder="Contoh: Jl. Desa Kemiri No. 10, RT 02 / RW 01" required>{{ old('address') }}</textarea>
                            @error('address')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- STEP 3: DATA ORANG TUA / WALI -->
                <div class="nu-form-card">
                    <div class="nu-form-section-header">
                        <div class="nu-form-step-badge">3</div>
                        <div>
                            <h2 class="h5 fw-bold mb-0">Data Orang Tua &amp; Wali Siswa</h2>
                            <p class="text-muted small mb-0">Lengkapi data Ayah, Ibu, serta Wali (opsional apabila tinggal bersama wali).</p>
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="nu-form-label" for="father_name">Nama Lengkap Ayah <span class="text-danger">*</span></label>
                            <input type="text" id="father_name" name="father_name" class="form-control @error('father_name') is-invalid @enderror" placeholder="Nama Ayah kandung" value="{{ old('father_name') }}" required>
                            @error('father_name')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label class="nu-form-label" for="father_religion">Agama Ayah <span class="text-danger">*</span></label>
                            <input type="text" id="father_religion" name="father_religion" class="form-control @error('father_religion') is-invalid @enderror" placeholder="Contoh: Islam" value="{{ old('father_religion', 'Islam') }}" required>
                            @error('father_religion')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label class="nu-form-label" for="father_occupation">Pekerjaan Ayah <span class="text-danger">*</span></label>
                            <input type="text" id="father_occupation" name="father_occupation" class="form-control @error('father_occupation') is-invalid @enderror" placeholder="Contoh: Wiraswasta / Petani" value="{{ old('father_occupation') }}" required>
                            @error('father_occupation')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label class="nu-form-label" for="mother_name">Nama Lengkap Ibu <span class="text-danger">*</span></label>
                            <input type="text" id="mother_name" name="mother_name" class="form-control @error('mother_name') is-invalid @enderror" placeholder="Nama Ibu kandung" value="{{ old('mother_name') }}" required>
                            @error('mother_name')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label class="nu-form-label" for="mother_religion">Agama Ibu <span class="text-danger">*</span></label>
                            <input type="text" id="mother_religion" name="mother_religion" class="form-control @error('mother_religion') is-invalid @enderror" placeholder="Contoh: Islam" value="{{ old('mother_religion', 'Islam') }}" required>
                            @error('mother_religion')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label class="nu-form-label" for="mother_occupation">Pekerjaan Ibu <span class="text-danger">*</span></label>
                            <input type="text" id="mother_occupation" name="mother_occupation" class="form-control @error('mother_occupation') is-invalid @enderror" placeholder="Contoh: Ibu Rumah Tangga" value="{{ old('mother_occupation') }}" required>
                            @error('mother_occupation')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label class="nu-form-label" for="guardian_name">Nama Wali (Opsional)</label>
                            <input type="text" id="guardian_name" name="guardian_name" class="form-control" placeholder="Kosongkan bila tidak ada" value="{{ old('guardian_name') }}">
                        </div>

                        <div class="col-md-4">
                            <label class="nu-form-label" for="guardian_occupation">Pekerjaan Wali (Opsional)</label>
                            <input type="text" id="guardian_occupation" name="guardian_occupation" class="form-control" placeholder="Kosongkan bila tidak ada" value="{{ old('guardian_occupation') }}">
                        </div>

                        <div class="col-md-4">
                            <label class="nu-form-label" for="guardian_relationship">Hubungan dengan Wali (Opsional)</label>
                            <input type="text" id="guardian_relationship" name="guardian_relationship" class="form-control" placeholder="Contoh: Paman / Kakek" value="{{ old('guardian_relationship') }}">
                        </div>
                    </div>
                </div>

                <!-- STEP 4: UNGGAH BERKAS PERSYARATAN -->
                <div class="nu-form-card mb-0">
                    <div class="nu-form-section-header">
                        <div class="nu-form-step-badge" style="background: var(--ed-orange-soft); color: var(--ed-orange-dark);">4</div>
                        <div>
                            <h2 class="h5 fw-bold mb-0">Unggah Berkas Persyaratan</h2>
                            <p class="text-muted small mb-0">Pastikan ukuran masing-masing file maksimal <strong>2 MB</strong> sesuai format yang ditentukan.</p>
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="nu-upload-box">
                                <label class="nu-form-label" for="pas_foto">
                                    <i class="far fa-image text-success me-1"></i> Pas Foto Resmi (JPEG/PNG) <span class="text-danger">*</span>
                                </label>
                                <input type="file" id="pas_foto" name="pas_foto" accept=".jpg,.jpeg,.png" class="form-control @error('pas_foto') is-invalid @enderror" required>
                                <span class="d-block small text-muted mt-1">Format: JPG, JPEG, atau PNG (Maks. 2MB)</span>
                                @error('pas_foto')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="nu-upload-box">
                                <label class="nu-form-label" for="family_card">
                                    <i class="far fa-file-pdf text-danger me-1"></i> Kartu Keluarga / KK (PDF) <span class="text-danger">*</span>
                                </label>
                                <input type="file" id="family_card" name="family_card" accept=".pdf" class="form-control @error('family_card') is-invalid @enderror" required>
                                <span class="d-block small text-muted mt-1">Format: PDF (Maks. 2MB)</span>
                                @error('family_card')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="nu-upload-box">
                                <label class="nu-form-label" for="id_card">
                                    <i class="far fa-id-card text-success me-1"></i> KTP Orang Tua (JPEG/PNG/PDF) <span class="text-danger">*</span>
                                </label>
                                <input type="file" id="id_card" name="id_card" accept=".jpg,.jpeg,.png,.pdf" class="form-control @error('id_card') is-invalid @enderror" required>
                                <span class="d-block small text-muted mt-1">Format: JPG, PNG, atau PDF (Maks. 2MB)</span>
                                @error('id_card')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="nu-upload-box">
                                <label class="nu-form-label" for="birth_certificate">
                                    <i class="far fa-file-pdf text-danger me-1"></i> Akta Kelahiran (PDF) <span class="text-danger">*</span>
                                </label>
                                <input type="file" id="birth_certificate" name="birth_certificate" accept=".pdf" class="form-control @error('birth_certificate') is-invalid @enderror" required>
                                <span class="d-block small text-muted mt-1">Format: PDF (Maks. 2MB)</span>
                                @error('birth_certificate')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="nu-upload-box">
                                <label class="nu-form-label" for="report_card">
                                    <i class="far fa-file-pdf text-danger me-1"></i> Rapor Sekolah Asal (PDF) <span class="text-danger">*</span>
                                </label>
                                <input type="file" id="report_card" name="report_card" accept=".pdf" class="form-control @error('report_card') is-invalid @enderror" required>
                                <span class="d-block small text-muted mt-1">Format: PDF (Maks. 2MB)</span>
                                @error('report_card')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="nu-upload-box">
                                <label class="nu-form-label" for="diploma">
                                    <i class="far fa-file-pdf text-danger me-1"></i> Ijazah / SKL (PDF) <span class="text-danger">*</span>
                                </label>
                                <input type="file" id="diploma" name="diploma" accept=".pdf" class="form-control @error('diploma') is-invalid @enderror" required>
                                <span class="d-block small text-muted mt-1">Format: PDF (Maks. 2MB)</span>
                                @error('diploma')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="nu-upload-box">
                                <label class="nu-form-label" for="pip_card">
                                    <i class="far fa-file-pdf text-warning me-1"></i> Kartu Indonesia Pintar / PIP (Opsional - PDF)
                                </label>
                                <input type="file" id="pip_card" name="pip_card" accept=".pdf" class="form-control @error('pip_card') is-invalid @enderror">
                                <span class="d-block small text-muted mt-1">Unggah hanya jika memiliki Kartu PIP (Format PDF, Maks. 2MB)</span>
                                @error('pip_card')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 pt-4 border-top d-flex flex-column flex-sm-row align-items-center justify-content-between gap-3">
                        <a href="{{ route('ppdb') }}" class="ed-nav-btn-outline">
                            <i class="far fa-arrow-left me-1"></i> Kembali ke Info PPDB
                        </a>
                        <button type="submit" class="th-btn px-5">
                            Kirim Formulir Pendaftaran <i class="far fa-paper-plane ms-1"></i>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </section>
@endsection

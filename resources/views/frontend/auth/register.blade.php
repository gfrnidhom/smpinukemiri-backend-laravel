<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Registrasi Akun | SMP Islam Nurul Ulum Kemiri' }}</title>
    <meta name="description" content="Daftar akun calon siswa baru di portal PPDB Online SMP Islam Nurul Ulum Kemiri.">
    <meta name="robots" content="noindex, nofollow">
    <link rel="canonical" href="{{ route('register') }}">
    <link rel="shortcut icon" href="{{ asset('frontend/img/logo_smp.png') }}" type="image/png">

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400&display=swap" rel="stylesheet">

    <!-- Bootstrap & FontAwesome -->
    <link rel="stylesheet" href="{{ asset('frontend/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/fontawesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/custom.css') }}?v={{ time() }}">
</head>

<body class="ed-auth-body">
    @include('sweetalert::alert')

    <div class="ed-auth-card">
        <div class="row g-0">
            <!-- Left Institutional Panel -->
            <div class="col-lg-5 d-none d-lg-flex ed-auth-left">
                <div>
                    <a href="{{ route('home-dashboard') }}" class="d-inline-block">
                        <img src="{{ $settings['second_logo'] }}" alt="{{ $settings['site_name'] }}" style="max-height: 46px; width: auto;">
                    </a>
                </div>

                <div class="my-auto py-4">
                    <span class="ed-auth-eyebrow">Registrasi PPDB Online</span>
                    <h1 class="h3 text-white fw-bold mb-3">
                        Mulai Pendaftaran Online dengan Mudah
                    </h1>
                    <p class="small mb-0" style="color: rgba(255, 255, 255, 0.82);">
                        Buat akun calon siswa untuk mengakses formulir pendaftaran PPDB, mengunggah persyaratan, dan mencetak bukti daftar.
                    </p>
                </div>

                <div class="small" style="color: rgba(255, 255, 255, 0.68);">
                    &copy; {{ date('Y') }} {{ $settings['site_name'] ?? 'SMP Islam Nurul Ulum Kemiri' }}
                </div>
            </div>

            <!-- Right Form Panel -->
            <div class="col-lg-7 ed-auth-right d-flex flex-column justify-content-center">
                <div class="mb-3 d-flex align-items-center justify-content-between">
                    <a href="{{ route('home-dashboard') }}" class="nu-link-btn small">
                        <i class="far fa-arrow-left"></i> Kembali ke Beranda
                    </a>
                    <a href="{{ route('home-dashboard') }}" class="d-lg-none">
                        <img src="{{ $settings['first_logo'] }}" alt="Logo" style="max-height: 36px;">
                    </a>
                </div>

                <div class="mb-4">
                    <h2 class="h3 fw-bold text-dark mb-1">Buat Akun Baru</h2>
                    <p class="text-muted small mb-0">Lengkapi data akun di bawah ini untuk memulai pendaftaran.</p>
                </div>

                <form action="{{ route('registrationPost') }}" method="POST">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="nu-form-label" for="name">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror" placeholder="Nama lengkap calon siswa" value="{{ old('name') }}" required>
                            @error('name')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="nu-form-label" for="username">Username <span class="text-danger">*</span></label>
                            <input type="text" id="username" name="username" class="form-control @error('username') is-invalid @enderror" placeholder="Contoh: ahmad_nu" value="{{ old('username') }}" required>
                            @error('username')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label class="nu-form-label" for="email">Alamat Email <span class="text-danger">*</span></label>
                            <input type="email" id="email" name="email" class="form-control @error('email') is-invalid @enderror" placeholder="nama@email.com" value="{{ old('email') }}" required>
                            @error('email')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label class="nu-form-label" for="password">Kata Sandi (Minimal 6 Karakter) <span class="text-danger">*</span></label>
                            <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Minimal 6 karakter" required>
                            @error('password')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 mt-3">
                            <button type="submit" class="th-btn w-100 justify-content-center">
                                Daftar Akun Sekarang
                            </button>
                        </div>
                    </div>
                </form>

                <div class="mt-4 pt-3 border-top text-center">
                    <p class="small text-muted mb-0">
                        Sudah mempunyai akun?
                        <a href="{{ route('login') }}" class="text-success fw-bold text-decoration-none">Masuk di sini</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</body>

</html>

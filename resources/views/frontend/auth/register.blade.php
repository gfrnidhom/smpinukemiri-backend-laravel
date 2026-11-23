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

    <style>
        body.ed-auth-body {
            min-height: 100svh;
            background: #eef3f8;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 28px 16px;
            position: relative;
            overflow-x: clip;
        }
        .ed-auth-card {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 1040px;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.80) 0%, rgba(255, 255, 255, 0.56) 100%);
            backdrop-filter: blur(36px) saturate(200%);
            -webkit-backdrop-filter: blur(36px) saturate(200%);
            border-radius: 32px;
            border: 1px solid rgba(255, 255, 255, 0.88);
            box-shadow:
                inset 0 1.5px 1px rgba(255, 255, 255, 0.96),
                0 32px 72px -18px rgba(15, 23, 42, 0.18),
                0 6px 20px -4px rgba(15, 23, 42, 0.06);
            overflow: hidden;
        }
        .ed-auth-left {
            position: relative;
            background: linear-gradient(145deg, rgba(3, 44, 24, 0.90) 0%, rgba(4, 86, 46, 0.84) 55%, rgba(6, 76, 56, 0.92) 100%);
            color: #ffffff;
            padding: 48px 42px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            overflow: hidden;
        }
        .ed-auth-left::before {
            content: "";
            position: absolute;
            inset: 0;
            background:
                radial-gradient(circle at 86% 14%, rgba(251, 191, 36, 0.34) 0%, transparent 48%),
                radial-gradient(circle at 12% 88%, rgba(52, 211, 153, 0.30) 0%, transparent 50%),
                linear-gradient(135deg, rgba(255, 255, 255, 0.10) 0%, transparent 48%);
            pointer-events: none;
        }
        .ed-auth-left > * {
            position: relative;
            z-index: 2;
        }
        .ed-auth-glass-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            padding: 0.4rem 0.95rem;
            border-radius: 9999px;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.20) 0%, rgba(255, 255, 255, 0.08) 100%);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.30);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.36);
            color: #ffffff;
            font-size: 0.8rem;
            font-weight: 700;
        }
        .ed-auth-right {
            padding: 44px;
        }
        @media (max-width: 767.98px) {
            body.ed-auth-body {
                padding: 20px 18px;
            }
            .ed-auth-card {
                border-radius: 24px;
            }
            .ed-auth-right {
                padding: 28px 22px;
            }
        }
    </style>
</head>

<body class="ed-auth-body">
    <div class="ag-ambient-bg" aria-hidden="true">
        <span class="ag-orb ag-orb-1"></span>
        <span class="ag-orb ag-orb-2"></span>
        <span class="ag-orb ag-orb-3"></span>
        <span class="ag-orb ag-orb-4"></span>
    </div>

    @include('sweetalert::alert')

    <div class="ed-auth-card">
        <div class="row g-0">
            <!-- Left Smoked Emerald Liquid Glass Panel -->
            <div class="col-lg-5 d-none d-lg-flex ed-auth-left">
                <div>
                    <a href="{{ route('home-dashboard') }}" class="d-inline-block">
                        <img src="{{ $settings['second_logo'] }}" alt="{{ $settings['site_name'] }}" style="max-height: 50px; width: auto;">
                    </a>
                </div>

                <div class="my-auto py-4">
                    <span class="ed-auth-glass-pill mb-3">
                        <i class="fas fa-user-plus text-warning"></i> Registrasi PPDB
                    </span>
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

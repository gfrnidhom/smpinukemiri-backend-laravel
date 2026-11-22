<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Masuk Akun | SMP Islam Nurul Ulum Kemiri' }}</title>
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
            min-height: 100vh;
            background: #f5f7f9;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
        }
        .ed-auth-card {
            width: 100%;
            max-width: 1020px;
            background: #ffffff;
            border-radius: 28px;
            border: 1px solid #e5e7eb;
            box-shadow: 0 20px 40px rgba(17, 24, 39, 0.08);
            overflow: hidden;
        }
        .ed-auth-left {
            background: radial-gradient(circle at 85% 20%, rgba(245, 158, 11, 0.35) 0%, transparent 48%),
                        linear-gradient(135deg, #03522a 0%, #046c38 58%, #058c48 100%);
            color: #ffffff;
            padding: 48px 42px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .ed-auth-right {
            padding: 48px 44px;
        }
        @media (max-width: 767.98px) {
            .ed-auth-right {
                padding: 32px 24px;
            }
        }
    </style>
</head>

<body class="ed-auth-body">
    @include('sweetalert::alert')

    <div class="ed-auth-card">
        <div class="row g-0">
            <!-- Left Editorial Panel -->
            <div class="col-lg-5 d-none d-lg-flex ed-auth-left">
                <div>
                    <a href="{{ route('home-dashboard') }}" class="d-inline-block">
                        <img src="{{ $settings['second_logo'] }}" alt="{{ $settings['site_name'] }}" style="max-height: 50px; width: auto;">
                    </a>
                </div>

                <div class="my-auto py-4">
                    <span class="badge rounded-pill bg-white text-dark px-3 py-2 mb-3 fw-semibold">
                        <i class="fas fa-graduation-cap text-success me-1"></i> Portal PPDB Online
                    </span>
                    <h1 class="h3 text-white fw-bold mb-3">
                        Selamat Datang di {{ $settings['site_name'] ?? 'SMP Islam Nurul Ulum' }}
                    </h1>
                    <p class="text-white-50 small mb-0">
                        Masuk ke akun Anda untuk melanjutkan pendaftaran peserta didik baru, melengkapi berkas, dan memantau hasil verifikasi.
                    </p>
                </div>

                <div class="small text-white-50">
                    &copy; {{ date('Y') }} {{ $settings['site_name'] ?? 'SMP Islam Nurul Ulum Kemiri' }}
                </div>
            </div>

            <!-- Right Form Panel -->
            <div class="col-lg-7 ed-auth-right d-flex flex-column justify-content-center">
                <div class="mb-4 d-flex align-items-center justify-content-between">
                    <a href="{{ route('home-dashboard') }}" class="nu-link-btn small">
                        <i class="far fa-arrow-left"></i> Kembali ke Beranda
                    </a>
                    <a href="{{ route('home-dashboard') }}" class="d-lg-none">
                        <img src="{{ $settings['first_logo'] }}" alt="Logo" style="max-height: 36px;">
                    </a>
                </div>

                <div class="mb-4">
                    <h2 class="h3 fw-bold text-dark mb-1">Masuk ke Akun Anda</h2>
                    <p class="text-muted small mb-0">Masukkan alamat email dan kata sandi yang sudah terdaftar.</p>
                </div>

                <form action="{{ route('loginPost') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="nu-form-label" for="email">Alamat Email</label>
                        <input type="email" id="email" name="email" class="form-control @error('email') is-invalid @enderror" placeholder="nama@email.com" value="{{ old('email') }}" required autofocus>
                        @error('email')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="nu-form-label" for="password">Kata Sandi</label>
                        <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Masukkan kata sandi" required>
                        @error('password')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="th-btn w-100 justify-content-center">
                        Masuk Sekarang
                    </button>
                </form>

                <div class="mt-4 pt-3 border-top text-center">
                    <p class="small text-muted mb-0">
                        Belum memiliki akun?
                        <a href="{{ route('register') }}" class="text-success fw-bold text-decoration-none">Daftar Akun Baru</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</body>

</html>

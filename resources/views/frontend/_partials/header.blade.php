<!doctype html>
<html class="no-js" lang="id">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>{{ $title ?? ($settings['site_name'] ?? 'SMP Islam Nurul Ulum Kemiri') }}</title>

    @hasSection('seo')
        @yield('seo')
    @else
        <meta name="description" content="SMP Islam Nurul Ulum Kemiri - Memberikan yang Terbaik Bagi Siswa. Pendidikan berkualitas, berakhlak mulia, dan lingkungan positif.">
        <meta name="keywords" content="smp islam nurul ulum, smp nu kemiri, sekolah islam bojonegoro, pendidikan menengah, ppdb smp islam nurul ulum">
        <meta name="author" content="SMP Islam Nurul Ulum Kemiri">

        <!-- Open Graph / Facebook -->
        <meta property="og:type" content="website">
        <meta property="og:url" content="{{ url()->current() }}">
        <meta property="og:title" content="{{ $title ?? 'SMP Islam Nurul Ulum Kemiri' }}">
        <meta property="og:description" content="SMP Islam Nurul Ulum Kemiri - Memberikan yang Terbaik Bagi Siswa. Pendidikan berkualitas dan lingkungan positif.">
        <meta property="og:image" content="{{ asset('frontend/img/logo_smp.png') }}">

        <!-- Twitter -->
        <meta property="twitter:card" content="summary_large_image">
        <meta property="twitter:url" content="{{ url()->current() }}">
        <meta property="twitter:title" content="{{ $title ?? 'SMP Islam Nurul Ulum Kemiri' }}">
        <meta property="twitter:description" content="SMP Islam Nurul Ulum Kemiri - Memberikan yang Terbaik Bagi Siswa. Pendidikan berkualitas dan lingkungan positif.">
        <meta property="twitter:image" content="{{ asset('frontend/img/logo_smp.png') }}">
    @endif

    <link rel="canonical" href="{{ url()->current() }}">
    <meta name="robots" content="INDEX,FOLLOW">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Favicons -->
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('frontend/img/logo_smp.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('frontend/img/logo_smp.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('frontend/img/logo_smp.png') }}">
    <link rel="shortcut icon" href="{{ asset('frontend/img/logo_smp.png') }}" type="image/png">
    <meta name="msapplication-TileColor" content="#046c38">
    <meta name="theme-color" content="#eef3f8">

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400&display=swap" rel="stylesheet">

    <!-- All CSS Files -->
    <link rel="stylesheet" href="{{ asset('frontend/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/fontawesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/magnific-popup.min.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/slick.min.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/nice-select.min.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/style.css') }}?v={{ time() }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/custom.css') }}?v={{ time() }}">
</head>

<body class="ag-glass-body">

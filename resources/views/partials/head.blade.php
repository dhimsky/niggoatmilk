<head>

    <!-- Basic -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="@yield('meta_description', 'NIG Dairy Manufacturing — manufaktur susu kambing dengan proses higienis, terkendali, dan terukur. NIG Milkworks membantu Anda membangun produk private label.')">
    <meta name="author" content="{{ $siteSettings['company_name'] ?? 'PT Nusatama Indolacto Gemilang' }}">
    <meta name="robots" content="INDEX,FOLLOW">
    <meta name="theme-color" content="#1D185B">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <title>@yield('title', $siteSettings['brand_manufacturing'] ?? 'NIG Dairy Manufacturing') | {{ $siteSettings['company_name'] ?? 'PT Nusatama Indolacto Gemilang' }}</title>

    <!-- Favicon -->
    <link rel="shortcut icon" href="{{ asset('assets/images/favicon.ico') }}" type="image/x-icon">
    <link rel="apple-touch-icon" href="{{ asset('assets/images/favicon.ico') }}">

    <!-- All CSS (mengikuti template asli, urutan dipertahankan) -->
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/simple-line-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/owl.carousel.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/owl.theme.default.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/magnific-popup.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/master.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/digital-agency.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/animate.compat.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/nig-custom.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/marketing-agency.css') }}">
    <!-- Brand theme: dimuat paling akhir agar menimpa style template -->
    <link rel="stylesheet" href="{{ asset('assets/css/nig-theme.css') }}">

    @stack('styles')
</head>

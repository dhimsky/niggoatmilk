<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Dashboard | {{ $siteSettings['company_name'] ?? 'NIG Dairy Manufacturing' }}</title>
    <link rel="shortcut icon" href="{{ asset('assets/images/favicon.ico') }}" type="image/x-icon">
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/nig-custom.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/nig-theme.css') }}">
    <style>
        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: radial-gradient(60% 60% at 80% 0%, rgba(100,197,232,.35), transparent 60%), linear-gradient(160deg, #1D185B, #100c3f);
            font-family: 'Inter', system-ui, sans-serif;
        }
        .login-card {
            width: 100%;
            max-width: 400px;
            background: #fff;
            border-radius: 28px;
            padding: 44px 38px;
            box-shadow: 0 40px 80px -30px rgba(0,0,0,.5);
        }
    </style>
</head>
<body>
    <div class="login-card">
        <h4 class="fw-bold mb-1">Dashboard Login</h4>
        <p class="text-muted mb-4">{{ $siteSettings['company_name'] ?? 'PT Nusatama Indolacto Gemilang' }}</p>

        @if ($errors->any())
            <div class="alert alert-danger py-2">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login.attempt') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus>
            </div>
            <div class="mb-3">
                <label class="form-label">Kata Sandi</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <div class="form-check mb-4">
                <input type="checkbox" name="remember" class="form-check-input" id="remember">
                <label class="form-check-label" for="remember">Ingat saya</label>
            </div>
            <button type="submit" class="btn btn-dark w-100 rounded-pill py-2">Masuk</button>
        </form>

        <div class="text-center mt-4">
            <a href="{{ route('home') }}" class="text-muted text-decoration-none small">← Kembali ke situs</a>
        </div>
    </div>
</body>
</html>

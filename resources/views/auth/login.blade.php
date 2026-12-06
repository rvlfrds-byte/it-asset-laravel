<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Login — IT Asset Hub</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="login-page">
<div class="login-shell">
    <div class="login-brand-panel">
        <span class="login-logo">◈</span>
        <div class="login-brand-copy">
            <div class="login-eyebrow">SMART IT OPERATIONS</div>
            <h1>Asset visibility.<br>Without the complexity.</h1>
            <p>Pantau perangkat IT, masa garansi, dan perpanjangan lisensi dalam satu dashboard terintegrasi.</p>
        </div>
        <div class="login-chips"><span>◉ Asset Tracking</span><span>◉ Warranty Alerts</span><span>◉ Role-Based Access</span></div>
    </div>
    <div class="login-form-panel">
        <div class="login-card">
            <div class="eyebrow">WELCOME BACK</div>
            <h2>Masuk ke akun Anda</h2>
            <p class="muted">Kelola seluruh siklus aset IT secara efisien.</p>
            @if($errors->any())
                <div class="notice notice-danger">{{ $errors->first() }}</div>
            @endif
            <form method="POST" action="{{ route('login.attempt') }}" class="login-form">
                @csrf
                <label for="email">Alamat email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="nama@perusahaan.com" autocomplete="username" required autofocus>
                <label for="password">Password</label>
                <input id="password" type="password" name="password" placeholder="Masukkan password" autocomplete="current-password" required>
                <label class="checkline"><input type="checkbox" name="remember" value="1"> Ingat saya</label>
                <button class="btn btn-primary btn-full" type="submit">Masuk ke Dashboard <span>→</span></button>
            </form>
            <p class="login-note">Akun dibuat oleh Administrator. Tidak tersedia pendaftaran publik.</p>
        </div>
    </div>
</div>
</body>
</html>

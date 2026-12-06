<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — IT Asset Hub</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<div class="shell">
    <aside class="sidebar">
        <a class="brand" href="{{ route('dashboard') }}">
            <span class="brand-icon">◈</span>
            <span><strong>IT Asset Hub</strong><small>Inventory & Lifecycle</small></span>
        </a>
        <div class="nav-caption">MENU UTAMA</div>
        <nav class="navigation" aria-label="Menu utama">
            <a class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                <span class="nav-symbol">▦</span> Dashboard
            </a>
            <a class="nav-item {{ request()->routeIs('assets.*') ? 'active' : '' }}" href="{{ route('assets.index') }}">
                <span class="nav-symbol">▤</span> Data Aset IT
            </a>
            @if(auth()->user()->isAdmin())
            <a class="nav-item {{ request()->routeIs('users.*') ? 'active' : '' }}" href="{{ route('users.index') }}">
                <span class="nav-symbol">♙</span> Manajemen User
            </a>
            <a class="nav-item {{ request()->routeIs('audit-logs.*') ? 'active' : '' }}" href="{{ route('audit-logs.index') }}">
                <span class="nav-symbol">◷</span> Log History
            </a>
            @endif
        </nav>
        <div class="sidebar-bottom">
            <span class="online-dot"></span> Sistem inventaris aktif
            <small>Warranty & subscription tracker</small>
        </div>
    </aside>
    <div class="main-wrap">
        <header class="topbar">
            <div class="topbar-left">
                <span class="topbar-kicker">IT OPERATIONS <span class="breadcrumb-sep">/</span></span>
                <strong>@yield('title', 'Dashboard')</strong>
            </div>
            <div class="topbar-right">
                <span class="topbar-date">{{ now()->translatedFormat('d M Y') }}</span>
                <div class="user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
                <div class="user-ident"><strong>{{ auth()->user()->name }}</strong><small>{{ ucfirst(auth()->user()->role) }}</small></div>
                <form method="POST" action="{{ route('logout') }}">@csrf <button class="logout" type="submit" title="Keluar">Keluar</button></form>
            </div>
        </header>
        <main class="content">
            @if(session('success')) <div class="notice notice-success" role="status">✓ {{ session('success') }}</div> @endif
            @if(session('error')) <div class="notice notice-danger" role="alert">{{ session('error') }}</div> @endif
            @if($errors->any())
              <div class="notice notice-danger" role="alert"><strong>Periksa kembali formulir:</strong>
                <ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
              </div>
            @endif
            @yield('content')
            <footer class="footer">IT Asset Hub <span>•</span> Laravel • RBAC • Asset Lifecycle Management</footer>
        </main>
    </div>
</div>
</body>
</html>

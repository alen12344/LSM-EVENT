<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin — @yield('title', 'Panel')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
<div class="admin-layout">
    <aside class="admin-sidebar" id="admin-sidebar">
        <div class="admin-logo"><i class="fas fa-bolt"></i> LMS Admin</div>
        <nav class="sidebar-nav">
            <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="fas fa-chart-pie"></i> Dashboard
            </a>
            <a href="{{ route('admin.events.index') }}" class="sidebar-link {{ request()->routeIs('admin.events*') ? 'active' : '' }}">
                <i class="fas fa-calendar-alt"></i> Events
            </a>
            <a href="{{ route('admin.registrations.index') }}" class="sidebar-link {{ request()->routeIs('admin.registrations*') ? 'active' : '' }}">
                <i class="fas fa-users"></i> Registrations
            </a>
            <a href="{{ route('admin.social-links.index') }}" class="sidebar-link {{ request()->routeIs('admin.social-links*') ? 'active' : '' }}">
                <i class="fas fa-share-alt"></i> Social Links
            </a>
            <div class="divider"></div>
            <a href="{{ route('home') }}" class="sidebar-link">
                <i class="fas fa-external-link-alt"></i> Lihat Website
            </a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="sidebar-link" style="border:none;cursor:pointer;width:100%;font-family:inherit;font-size:.9rem;background:none;text-align:left;color:var(--rose)">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </button>
            </form>
        </nav>
        <div style="margin-top:auto;padding:.5rem 1rem;font-size:.8rem;color:var(--muted)">
            <div style="font-weight:600;color:var(--text)">{{ auth()->user()->name ?? 'Admin' }}</div>
            <div>Administrator</div>
        </div>
    </aside>

    <main class="admin-content">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:2rem;padding-bottom:1rem;border-bottom:1px solid var(--border)">
            <div>
                <div style="font-size:.8rem;color:var(--muted);margin-bottom:.2rem">Admin Panel</div>
                <h2 style="font-size:1.4rem;font-weight:700">@yield('title', 'Dashboard')</h2>
            </div>
            <div style="display:flex;gap:.75rem;align-items:center">
                <div class="avatar">{{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 2)) }}</div>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> {{ session('error') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-error">
                <i class="fas fa-times-circle"></i>
                <ul style="list-style:disc;padding-left:1rem;margin:0">
                    @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
</div>
</body>
</html>

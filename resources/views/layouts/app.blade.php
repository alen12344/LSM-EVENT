<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'LMS Event Platform')</title>
    <meta name="description" content="Platform manajemen event dan kelas digital terbaik.">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @yield('head')
</head>
<body>

{{-- Toast Container --}}
<div class="toast-container" id="toast-container"></div>

<nav class="navbar">
    <div class="container">
        <a href="{{ route('home') }}" class="navbar-brand">
            <i class="fas fa-bolt"></i> LMS<span>Event</span>
        </a>

        <button class="nav-hamburger" id="hamburger" aria-label="Menu">
            <i class="fas fa-bars"></i>
        </button>

        <div class="navbar-nav" id="nav-menu">
            <a href="{{ route('home') }}"><i class="fas fa-home"></i> Beranda</a>
            @auth
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}"><i class="fas fa-shield-alt"></i> Admin</a>
                @endif
                <a href="{{ route('dashboard') }}"><i class="fas fa-th-large"></i> Dashboard</a>
                <div class="avatar-wrapper">
                    <div class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</div>
                    <div class="avatar-dropdown">
                        <div style="padding:.5rem 1rem 1rem;border-bottom:1px solid var(--border);margin-bottom:.5rem">
                            <div style="font-weight:700;font-size:.95rem">{{ auth()->user()->name }}</div>
                            <div style="color:var(--muted);font-size:.8rem">{{ auth()->user()->email }}</div>
                        </div>
                        <a href="{{ route('dashboard') }}"><i class="fas fa-th-large mr-2"></i>Dashboard</a>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit"><i class="fas fa-sign-out-alt mr-2"></i>Logout</button>
                        </form>
                    </div>
                </div>
            @else
                <a href="{{ route('login') }}">Login</a>
                <a href="{{ route('register') }}" class="btn btn-primary btn-sm"><i class="fas fa-rocket"></i> Daftar</a>
            @endauth
        </div>
    </div>
</nav>

<main class="container mt-4 mb-4" style="flex:1">
    @if(session('success'))
        <div class="alert alert-success anim-fade-up">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-error anim-fade-up">
            <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
        </div>
    @endif
    @if($errors->any())
        <div class="alert alert-error anim-fade-up">
            <i class="fas fa-times-circle"></i>
            <ul style="list-style:disc;padding-left:1rem;margin:0">
                @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
            </ul>
        </div>
    @endif
    @yield('content')
</main>

<footer>
    <div class="container">
        <div class="footer-inner">
            <div class="navbar-brand" style="font-size:1.2rem"><i class="fas fa-bolt"></i> LMSEvent</div>
            <div class="social-links">
                @php $socials = \App\Models\SocialLink::where('is_active', true)->get(); @endphp
                @foreach($socials as $s)
                    <a href="{{ $s->url }}" target="_blank" title="{{ $s->platform }}">
                        @if(strtolower($s->platform)=='instagram') <i class="fab fa-instagram"></i>
                        @elseif(strtolower($s->platform)=='github') <i class="fab fa-github"></i>
                        @elseif(strtolower($s->platform)=='linkedin') <i class="fab fa-linkedin"></i>
                        @elseif(strtolower($s->platform)=='twitter') <i class="fab fa-twitter"></i>
                        @elseif(strtolower($s->platform)=='youtube') <i class="fab fa-youtube"></i>
                        @else <i class="fas fa-link"></i>
                        @endif
                    </a>
                @endforeach
            </div>
            <p class="footer-copy">&copy; {{ date('Y') }} LMS Event Platform. All rights reserved.</p>
        </div>
    </div>
</footer>

<script>
// Hamburger
document.getElementById('hamburger').addEventListener('click', function() {
    document.getElementById('nav-menu').classList.toggle('open');
});
// Toast helper
function showToast(msg, type='success') {
    const t = document.createElement('div');
    t.className = 'toast';
    t.style.cssText = type==='success'
        ? 'background:rgba(6,214,160,0.15);border-color:rgba(6,214,160,0.3);color:#34d399'
        : 'background:rgba(244,63,94,0.15);border-color:rgba(244,63,94,0.3);color:#fb7185';
    t.innerHTML = `<i class="fas fa-${type==='success'?'check-circle':'exclamation-circle'}"></i><span>${msg}</span>`;
    document.getElementById('toast-container').appendChild(t);
    setTimeout(()=>t.remove(), 4000);
}
@if(session('success')) showToast('{{ session('success') }}'); @endif
@if(session('error')) showToast('{{ session('error') }}', 'error'); @endif
</script>
@yield('scripts')
</body>
</html>

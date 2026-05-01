@extends('layouts.app')
@section('title', $event->title)
@section('content')
<div style="margin-bottom:1rem">
    <a href="{{ route('home') }}" style="color:var(--muted);font-size:.9rem"><i class="fas fa-arrow-left mr-2"></i>Kembali ke Events</a>
</div>

<div class="grid" style="grid-template-columns:1fr 2fr;gap:2rem;align-items:start">

    {{-- LEFT: Poster + Harga --}}
    <div style="position:sticky;top:90px">
        @if($event->poster_path)
            <img src="{{ asset('storage/' . $event->poster_path) }}" alt="{{ $event->title }}" style="width:100%;border-radius:var(--radius);border:1px solid var(--border);margin-bottom:1.5rem">
        @else
            <div style="width:100%;aspect-ratio:1;background:linear-gradient(135deg,rgba(124,58,237,0.2),rgba(6,214,160,0.1));display:flex;align-items:center;justify-content:center;font-size:5rem;border-radius:var(--radius);margin-bottom:1.5rem;border:1px solid var(--border)">
                <i class="fas fa-calendar-star" style="color:var(--primary2)"></i>
            </div>
        @endif

        <div class="glass-panel" style="text-align:center">
            <div style="font-size:.85rem;color:var(--muted);margin-bottom:.3rem;text-transform:uppercase;letter-spacing:.8px">Harga Tiket</div>
            <div style="font-size:2.2rem;font-weight:800;margin-bottom:1.2rem" class="text-gradient">
                {{ $event->is_free ? 'GRATIS' : 'Rp ' . number_format($event->price, 0, ',', '.') }}
            </div>

            @if($event->instagram_required && $event->is_free)
                <div class="alert alert-warning" style="text-align:left;margin-bottom:1rem">
                    <i class="fab fa-instagram"></i>
                    <span>Follow Instagram kami terlebih dahulu untuk mendaftar event gratis ini!</span>
                </div>
            @endif

            @auth
                @php $isRegistered = \App\Models\Registration::where('user_id', auth()->id())->where('event_id', $event->id)->exists(); @endphp
                @if($isRegistered)
                    <button class="btn btn-outline w-full" disabled style="opacity:.6">
                        <i class="fas fa-check-circle" style="color:var(--accent)"></i> Sudah Terdaftar
                    </button>
                    <a href="{{ route('dashboard') }}" class="btn btn-success w-full mt-2">
                        <i class="fas fa-th-large"></i> Lihat Dashboard
                    </a>
                @else
                    <form action="{{ route('events.register', $event->id) }}" method="POST" id="reg-form">
                        @csrf
                        <button type="submit" class="btn btn-primary w-full" id="reg-btn">
                            <i class="fas fa-ticket-alt"></i> Daftar Sekarang
                        </button>
                    </form>
                @endif
            @else
                <a href="{{ route('login') }}" class="btn btn-outline w-full">
                    <i class="fas fa-sign-in-alt"></i> Login untuk Mendaftar
                </a>
                <a href="{{ route('register') }}" class="btn btn-primary w-full mt-2">
                    <i class="fas fa-rocket"></i> Daftar Akun Gratis
                </a>
            @endauth

            <div class="divider"></div>
            <div style="display:flex;gap:.5rem;justify-content:center">
                <a href="https://wa.me/?text={{ urlencode($event->title . ' - ' . url()->current()) }}" target="_blank" class="btn btn-sm btn-outline"><i class="fab fa-whatsapp"></i></a>
                <button onclick="navigator.clipboard.writeText(window.location.href).then(()=>showToast('Link berhasil disalin!'))" class="btn btn-sm btn-outline"><i class="fas fa-copy"></i> Salin Link</button>
            </div>
        </div>
    </div>

    {{-- RIGHT: Detail --}}
    <div>
        <div class="d-flex justify-between align-center mb-4" style="flex-wrap:wrap;gap:1rem">
            <h1 style="font-size:2rem;font-weight:800;letter-spacing:-.5px;line-height:1.2">{{ $event->title }}</h1>
            @if($event->is_free)
                <span class="badge badge-free" style="font-size:.9rem;padding:.4rem 1rem"><i class="fas fa-gift"></i> Event Gratis</span>
            @else
                <span class="badge badge-paid" style="font-size:.9rem;padding:.4rem 1rem"><i class="fas fa-crown"></i> Event Berbayar</span>
            @endif
        </div>

        <div style="display:flex;gap:1rem;flex-wrap:wrap;margin-bottom:2rem">
            <div class="glass-panel" style="padding:.7rem 1.2rem;display:flex;align-items:center;gap:.6rem;font-size:.88rem">
                <i class="fas fa-calendar" style="color:var(--primary2)"></i>
                <span>{{ $event->created_at->format('d M Y') }}</span>
            </div>
            <div class="glass-panel" style="padding:.7rem 1.2rem;display:flex;align-items:center;gap:.6rem;font-size:.88rem">
                <i class="fas fa-users" style="color:var(--accent)"></i>
                <span>{{ $event->registrations_count ?? \App\Models\Registration::where('event_id', $event->id)->count() }} Peserta</span>
            </div>
        </div>

        <div class="glass-panel">
            <h3 style="margin-bottom:1.2rem;font-size:1.1rem;display:flex;align-items:center;gap:.7rem">
                <i class="fas fa-info-circle" style="color:var(--primary2)"></i> Tentang Event Ini
            </h3>
            <div style="color:var(--muted);line-height:1.9;white-space:pre-wrap;font-size:.95rem">{{ $event->description }}</div>
        </div>
    </div>
</div>
@endsection
@section('scripts')
<script>
document.getElementById('reg-form')?.addEventListener('submit', function() {
    const btn = document.getElementById('reg-btn');
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memproses...';
    btn.disabled = true;
});
</script>
@endsection

@extends('layouts.app')
@section('title', 'Events Catalog')
@section('content')

{{-- HERO --}}
<section class="hero glass-panel mb-6">
    <div style="position:relative;z-index:1">
        <div style="display:inline-flex;align-items:center;gap:.5rem;background:rgba(168,85,247,0.15);border:1px solid rgba(168,85,247,0.3);padding:.35rem 1rem;border-radius:50px;font-size:.82rem;color:var(--primary2);margin-bottom:1.5rem;font-weight:600">
            <i class="fas fa-star"></i> Platform Event Digital Terpercaya
        </div>
        <h1>Temukan <span>Event & Kelas</span><br>Terbaik untuk Anda</h1>
        <p>Bergabung dengan ribuan peserta dalam event dan kelas digital eksklusif yang dirancang untuk meningkatkan skill dan karir Anda.</p>
        @guest
            <div style="display:flex;gap:1rem;justify-content:center;flex-wrap:wrap">
                <a href="{{ route('register') }}" class="btn btn-primary"><i class="fas fa-rocket"></i> Mulai Sekarang — Gratis!</a>
                <a href="{{ route('login') }}" class="btn btn-outline"><i class="fas fa-sign-in-alt"></i> Sudah Punya Akun</a>
            </div>
        @endguest
        <div class="hero-stats">
            <div class="hero-stat"><div class="num">{{ \App\Models\Event::count() }}+</div><div class="lbl">Total Event</div></div>
            <div class="hero-stat"><div class="num">{{ \App\Models\Registration::count() }}+</div><div class="lbl">Peserta Terdaftar</div></div>
            <div class="hero-stat"><div class="num">{{ \App\Models\User::count() }}+</div><div class="lbl">Member Aktif</div></div>
        </div>
    </div>
</section>

{{-- SEARCH & FILTER --}}
<div style="margin-bottom:2rem">
    <div class="search-bar">
        <i class="fas fa-search icon"></i>
        <input type="text" id="search-input" placeholder="Cari nama event atau deskripsi..." autocomplete="off">
    </div>
    <div class="filter-chips">
        <div class="chip active" data-filter="all"><i class="fas fa-th"></i> Semua</div>
        <div class="chip" data-filter="free"><i class="fas fa-gift"></i> Gratis</div>
        <div class="chip" data-filter="paid"><i class="fas fa-crown"></i> Berbayar</div>
    </div>
</div>

{{-- EVENTS GRID --}}
@if($events->isEmpty())
    <div class="empty-state glass-panel">
        <i class="fas fa-calendar-times"></i>
        <h3>Belum Ada Event</h3>
        <p class="text-muted">Event akan segera hadir. Pantau terus ya!</p>
    </div>
@else
<div id="events-grid" class="grid grid-cols-3">
    @foreach($events as $event)
    <div class="glass-panel event-card anim-fade-up" data-type="{{ $event->is_free ? 'free' : 'paid' }}" data-title="{{ strtolower($event->title) }}" data-desc="{{ strtolower($event->description) }}">
        @if($event->poster_path)
            <img src="{{ asset('storage/' . $event->poster_path) }}" alt="{{ $event->title }}" class="event-poster">
        @else
            <div class="event-poster-placeholder">
                <i class="fas fa-calendar-star" style="color:var(--primary2)"></i>
            </div>
        @endif
        <div class="event-content">
            <div class="d-flex justify-between align-center mb-2">
                <h3 class="event-title">{{ $event->title }}</h3>
                @if($event->is_free)
                    <span class="badge badge-free"><i class="fas fa-gift"></i> Gratis</span>
                @else
                    <span class="badge badge-paid"><i class="fas fa-crown"></i> Paid</span>
                @endif
            </div>
            <p class="event-desc">{{ $event->description }}</p>
            <div class="event-footer">
                <div class="event-price">
                    {{ $event->is_free ? 'Rp 0' : 'Rp ' . number_format($event->price, 0, ',', '.') }}
                </div>
                <a href="{{ route('events.show', $event->id) }}" class="btn btn-outline btn-sm">
                    Detail <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
    @endforeach
</div>
<div id="no-results" style="display:none" class="empty-state glass-panel">
    <i class="fas fa-search-minus"></i>
    <h3>Event Tidak Ditemukan</h3>
    <p class="text-muted">Coba kata kunci lain</p>
</div>
@endif

@endsection
@section('scripts')
<script>
const cards = document.querySelectorAll('.event-card');
const search = document.getElementById('search-input');
const chips = document.querySelectorAll('.chip');
const noRes = document.getElementById('no-results');
let activeFilter = 'all';

function filterCards() {
    const q = search?.value?.toLowerCase() || '';
    let visible = 0;
    cards.forEach(c => {
        const matchFilter = activeFilter === 'all' || c.dataset.type === activeFilter;
        const matchSearch = c.dataset.title.includes(q) || c.dataset.desc.includes(q);
        const show = matchFilter && matchSearch;
        c.style.display = show ? '' : 'none';
        if(show) visible++;
    });
    if(noRes) noRes.style.display = visible === 0 ? 'block' : 'none';
}

search?.addEventListener('input', filterCards);
chips.forEach(chip => {
    chip.addEventListener('click', function() {
        chips.forEach(c => c.classList.remove('active'));
        this.classList.add('active');
        activeFilter = this.dataset.filter;
        filterCards();
    });
});
</script>
@endsection

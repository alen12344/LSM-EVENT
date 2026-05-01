@extends('layouts.admin')
@section('title', 'Dashboard')
@section('content')

{{-- STATS --}}
<div class="grid" style="grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:1.5rem;margin-bottom:2rem">
    @foreach([
        ['num'=>$eventsCount,'label'=>'Total Events','icon'=>'fas fa-calendar-alt','c'=>'var(--primary2)'],
        ['num'=>$registrationsCount,'label'=>'Total Registrasi','icon'=>'fas fa-users','c'=>'var(--accent)'],
        ['num'=>\App\Models\Registration::where('status','pending')->count(),'label'=>'Menunggu','icon'=>'fas fa-clock','c'=>'var(--amber)'],
        ['num'=>\App\Models\Registration::where('status','success')->count(),'label'=>'Berhasil','icon'=>'fas fa-check-circle','c'=>'#10b981'],
    ] as $s)
    <div class="glass-panel stat-card" style="padding:1.5rem">
        <i class="{{ $s['icon'] }}" style="font-size:1.8rem;color:{{ $s['c'] }};margin-bottom:.75rem;display:block"></i>
        <div class="stat-num counter" data-target="{{ $s['num'] }}" style="font-size:2rem">0</div>
        <div class="stat-label">{{ $s['label'] }}</div>
    </div>
    @endforeach
</div>

{{-- QUICK ACTIONS --}}
<div class="glass-panel mb-4">
    <h3 style="margin-bottom:1.2rem;font-size:1rem;text-transform:uppercase;letter-spacing:.8px;color:var(--muted)">Aksi Cepat</h3>
    <div style="display:flex;gap:1rem;flex-wrap:wrap">
        <a href="{{ route('admin.events.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Tambah Event</a>
        <a href="{{ route('admin.registrations.index') }}" class="btn btn-outline btn-sm"><i class="fas fa-users"></i> Kelola Registrasi</a>
        <a href="{{ route('admin.social-links.create') }}" class="btn btn-outline btn-sm"><i class="fas fa-share-alt"></i> Tambah Social Link</a>
        <a href="{{ route('home') }}" class="btn btn-outline btn-sm" target="_blank"><i class="fas fa-external-link-alt"></i> Lihat Website</a>
    </div>
</div>

{{-- RECENT REGISTRATIONS --}}
<div class="glass-panel">
    <div class="d-flex justify-between align-center mb-4">
        <h3 style="font-size:1rem;font-weight:700">Registrasi Terbaru</h3>
        <a href="{{ route('admin.registrations.index') }}" class="btn btn-outline btn-sm">Lihat Semua</a>
    </div>
    @php $recent = \App\Models\Registration::with(['user','event'])->latest()->take(8)->get(); @endphp
    @if($recent->isEmpty())
        <p class="text-muted text-center" style="padding:2rem">Belum ada registrasi</p>
    @else
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Peserta</th><th>Event</th><th>Tanggal</th><th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($recent as $r)
                <tr>
                    <td>
                        <div style="font-weight:600;font-size:.9rem">{{ $r->user->name }}</div>
                        <div style="color:var(--muted);font-size:.78rem">{{ $r->user->email }}</div>
                    </td>
                    <td style="font-size:.88rem">{{ $r->event->title }}</td>
                    <td style="font-size:.82rem;color:var(--muted)">{{ $r->created_at->format('d M Y') }}</td>
                    <td>
                        @php $sc = $r->status=='success'?'badge-success':($r->status=='pending'?'badge-pending':'badge-failed'); @endphp
                        <span class="badge {{ $sc }}">{{ ucfirst($r->status) }}</span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif
</div>

@endsection
@section('scripts')
<script>
document.querySelectorAll('.counter').forEach(el => {
    const target = parseInt(el.dataset.target);
    let cur = 0;
    const step = Math.ceil(target / 40);
    const timer = setInterval(() => {
        cur = Math.min(cur + step, target);
        el.textContent = cur;
        if(cur >= target) clearInterval(timer);
    }, 30);
});
</script>
@endsection

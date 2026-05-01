@extends('layouts.admin')
@section('title', 'Kelola Events')
@section('content')

<div class="page-header">
    <div>
        <h2 style="font-size:1.3rem;font-weight:700">Kelola Events</h2>
        <p class="text-muted" style="font-size:.85rem">{{ $events->count() }} event terdaftar</p>
    </div>
    <a href="{{ route('admin.events.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah Event</a>
</div>

{{-- Search --}}
<div style="margin-bottom:1.5rem">
    <div class="search-bar" style="max-width:400px;margin:0">
        <i class="fas fa-search icon"></i>
        <input type="text" id="search-events" placeholder="Cari event..." autocomplete="off">
    </div>
</div>

<div class="table-wrap">
    <table id="events-table">
        <thead>
            <tr>
                <th style="width:60px">#</th>
                <th style="width:70px">Poster</th>
                <th>Judul Event</th>
                <th>Harga</th>
                <th>Tipe</th>
                <th>Registrasi</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($events as $event)
            <tr class="event-row" data-title="{{ strtolower($event->title) }}">
                <td style="color:var(--muted);font-size:.8rem">{{ $event->id }}</td>
                <td>
                    @if($event->poster_path)
                        <img src="{{ asset('storage/' . $event->poster_path) }}" style="width:48px;height:48px;object-fit:cover;border-radius:8px;border:1px solid var(--border)">
                    @else
                        <div style="width:48px;height:48px;background:var(--glass);border-radius:8px;display:flex;align-items:center;justify-content:center;border:1px solid var(--border)"><i class="fas fa-image" style="color:var(--muted)"></i></div>
                    @endif
                </td>
                <td>
                    <div style="font-weight:600;font-size:.9rem">{{ $event->title }}</div>
                    <div style="color:var(--muted);font-size:.78rem;display:-webkit-box;-webkit-line-clamp:1;-webkit-box-orient:vertical;overflow:hidden">{{ $event->description }}</div>
                </td>
                <td style="font-weight:600;color:var(--accent)">{{ $event->is_free ? 'Gratis' : 'Rp '.number_format($event->price,0,',','.') }}</td>
                <td>
                    <span class="badge {{ $event->is_free ? 'badge-free' : 'badge-paid' }}">
                        {{ $event->is_free ? 'Gratis' : 'Berbayar' }}
                    </span>
                </td>
                <td style="font-size:.88rem">{{ \App\Models\Registration::where('event_id',$event->id)->count() }}</td>
                <td>
                    <div class="td-actions">
                        <a href="{{ route('events.show', $event->id) }}" target="_blank" class="btn btn-outline btn-sm" title="Preview"><i class="fas fa-eye"></i></a>
                        <a href="{{ route('admin.events.edit', $event->id) }}" class="btn btn-outline btn-sm"><i class="fas fa-edit"></i></a>
                        <form action="{{ route('admin.events.destroy', $event->id) }}" method="POST" onsubmit="return confirm('Hapus event ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm" style="background:rgba(244,63,94,0.1);color:var(--rose);border:1px solid rgba(244,63,94,0.3)"><i class="fas fa-trash"></i></button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="7" class="text-center" style="padding:3rem;color:var(--muted)">Belum ada event. <a href="{{ route('admin.events.create') }}">Buat sekarang</a></td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
@section('scripts')
<script>
document.getElementById('search-events').addEventListener('input', function() {
    const q = this.value.toLowerCase();
    document.querySelectorAll('.event-row').forEach(r => {
        r.style.display = r.dataset.title.includes(q) ? '' : 'none';
    });
});
</script>
@endsection

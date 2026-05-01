@extends('layouts.admin')
@section('title', 'Kelola Registrasi')
@section('content')

<div class="page-header">
    <div>
        <h2 style="font-size:1.3rem;font-weight:700">Kelola Registrasi</h2>
        <p class="text-muted" style="font-size:.85rem">{{ $registrations->count() }} total registrasi</p>
    </div>
</div>

{{-- Filters --}}
<div style="display:flex;gap:1rem;flex-wrap:wrap;margin-bottom:1.5rem;align-items:center">
    <div class="search-bar" style="max-width:320px;margin:0">
        <i class="fas fa-search icon"></i>
        <input type="text" id="search-reg" placeholder="Cari nama / no. reg..." autocomplete="off">
    </div>
    <div class="filter-chips" style="margin:0">
        <div class="chip active" data-status="all">Semua</div>
        <div class="chip" data-status="success"><i class="fas fa-check-circle"></i> Berhasil</div>
        <div class="chip" data-status="pending"><i class="fas fa-clock"></i> Pending</div>
        <div class="chip" data-status="failed"><i class="fas fa-times-circle"></i> Gagal</div>
    </div>
</div>

<div class="table-wrap">
    <table id="reg-table">
        <thead>
            <tr>
                <th>No. Registrasi</th>
                <th>Peserta</th>
                <th>Event</th>
                <th>QR / Barcode</th>
                <th>Status</th>
                <th>Sertifikat</th>
            </tr>
        </thead>
        <tbody>
            @forelse($registrations as $reg)
            <tr class="reg-row"
                data-status="{{ $reg->status }}"
                data-name="{{ strtolower($reg->user->name) }}"
                data-reg="{{ strtolower($reg->registration_number) }}">
                <td>
                    <div class="mono" style="color:var(--accent);font-size:.85rem;margin-bottom:.3rem">{{ $reg->registration_number }}</div>
                    <a href="{{ route('verify', $reg->registration_number) }}" target="_blank" class="btn btn-sm btn-outline" style="font-size:.72rem;padding:.2rem .6rem">
                        <i class="fas fa-external-link-alt"></i> Verify
                    </a>
                </td>
                <td>
                    <div style="font-weight:600;font-size:.88rem">{{ $reg->user->name }}</div>
                    <div style="color:var(--muted);font-size:.78rem">{{ $reg->user->email }}</div>
                    @if($reg->user->nik) <div style="color:var(--muted);font-size:.75rem">NIK: {{ $reg->user->nik }}</div> @endif
                    @if($reg->user->npm) <div style="color:var(--muted);font-size:.75rem">NPM: {{ $reg->user->npm }}</div> @endif
                    @if($reg->user->nin) <div style="color:var(--muted);font-size:.75rem">NIN: {{ $reg->user->nin }}</div> @endif
                </td>
                <td style="font-size:.85rem;max-width:180px">{{ $reg->event->title }}</td>
                <td>
                    <div style="display:flex;gap:.5rem;align-items:center">
                        @if($reg->qrcode_path)
                        <div style="background:#fff;padding:3px;border-radius:6px;cursor:pointer" title="QR Code">
                            <img src="{{ asset('storage/' . $reg->qrcode_path) }}" style="width:48px;height:48px;display:block">
                        </div>
                        @endif
                        @if($reg->barcode_path)
                        <div style="background:#fff;padding:3px;border-radius:6px">
                            <img src="{{ asset('storage/' . $reg->barcode_path) }}" style="height:36px;max-width:90px;display:block;object-fit:contain">
                        </div>
                        @endif
                        @if(!$reg->qrcode_path && !$reg->barcode_path)
                            <span style="color:var(--muted);font-size:.78rem">—</span>
                        @endif
                    </div>
                </td>
                <td>
                    @php $sc = $reg->status=='success'?'badge-success':($reg->status=='pending'?'badge-pending':'badge-failed'); @endphp
                    <span class="badge {{ $sc }}">{{ ucfirst($reg->status) }}</span>
                </td>
                <td style="min-width:200px">
                    @if($reg->status == 'success')
                        @if($reg->certificate)
                            <div style="margin-bottom:.6rem;display:flex;align-items:center;gap:.5rem;color:var(--accent);font-size:.82rem">
                                <i class="fas fa-check-circle"></i> Tersedia
                                <a href="{{ asset('storage/' . $reg->certificate->file_path) }}" target="_blank" class="btn btn-sm btn-outline" style="font-size:.72rem;padding:.2rem .6rem"><i class="fas fa-eye"></i></a>
                            </div>
                        @endif
                        <form action="{{ route('admin.registrations.certificate.upload', $reg->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div style="display:flex;flex-direction:column;gap:.4rem">
                                <input type="file" name="certificate" required class="form-control" style="padding:.4rem;font-size:.78rem" accept=".pdf,.jpg,.jpeg,.png">
                                <button type="submit" class="btn btn-sm btn-primary" style="font-size:.78rem">
                                    <i class="fas fa-upload"></i> {{ $reg->certificate ? 'Ganti' : 'Upload' }}
                                </button>
                            </div>
                        </form>
                    @else
                        <span style="color:var(--muted);font-size:.82rem"><i class="fas fa-lock mr-2"></i>Pembayaran belum lunas</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr><td colspan="6" class="text-center" style="padding:3rem;color:var(--muted)">Belum ada registrasi</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
@section('scripts')
<script>
const rows = document.querySelectorAll('.reg-row');
const search = document.getElementById('search-reg');
const chips = document.querySelectorAll('[data-status]');
let activeStatus = 'all';

function filter() {
    const q = search.value.toLowerCase();
    rows.forEach(r => {
        const matchStatus = activeStatus === 'all' || r.dataset.status === activeStatus;
        const matchSearch = r.dataset.name.includes(q) || r.dataset.reg.includes(q);
        r.style.display = (matchStatus && matchSearch) ? '' : 'none';
    });
}
search.addEventListener('input', filter);
chips.forEach(c => {
    c.addEventListener('click', function() {
        chips.forEach(x => x.classList.remove('active'));
        this.classList.add('active');
        activeStatus = this.dataset.status;
        filter();
    });
});
</script>
@endsection

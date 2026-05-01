@extends('layouts.app')
@section('title', 'Verifikasi — ' . $registration->registration_number)
@section('content')
<div style="max-width:700px;margin:0 auto">

    {{-- Status Banner --}}
    @if($registration->status == 'success')
        <div class="alert alert-success anim-fade-up" style="justify-content:center;flex-direction:column;text-align:center;padding:2rem;margin-bottom:2rem;border-radius:var(--radius)">
            <i class="fas fa-check-circle" style="font-size:3rem;display:block;margin-bottom:.75rem"></i>
            <h2 style="font-size:1.5rem;font-weight:800;margin-bottom:.3rem">Terverifikasi ✓</h2>
            <p>Registrasi ini valid dan telah dikonfirmasi.</p>
        </div>
    @elseif($registration->status == 'pending')
        <div class="alert alert-warning anim-fade-up" style="justify-content:center;flex-direction:column;text-align:center;padding:2rem;margin-bottom:2rem;border-radius:var(--radius)">
            <i class="fas fa-clock" style="font-size:3rem;display:block;margin-bottom:.75rem"></i>
            <h2 style="font-size:1.5rem;font-weight:800;margin-bottom:.3rem">Menunggu Pembayaran</h2>
            <p>Registrasi ini sedang menunggu konfirmasi pembayaran.</p>
        </div>
    @else
        <div class="alert alert-error anim-fade-up" style="justify-content:center;flex-direction:column;text-align:center;padding:2rem;margin-bottom:2rem;border-radius:var(--radius)">
            <i class="fas fa-times-circle" style="font-size:3rem;display:block;margin-bottom:.75rem"></i>
            <h2 style="font-size:1.5rem;font-weight:800;margin-bottom:.3rem">Tidak Valid</h2>
            <p>Registrasi ini telah gagal atau dibatalkan.</p>
        </div>
    @endif

    {{-- Details Card --}}
    <div class="glass-panel mb-4">
        <h3 style="font-size:1.1rem;font-weight:700;margin-bottom:1.5rem;display:flex;align-items:center;gap:.7rem">
            <i class="fas fa-id-card" style="color:var(--primary2)"></i> Detail Registrasi
        </h3>
        <div style="display:grid;grid-template-columns:auto 1fr;gap:.6rem .75rem;font-size:.9rem">
            <span class="text-muted font-weight:600">No. Registrasi</span>
            <span class="mono" style="color:var(--accent);font-size:1rem">{{ $registration->registration_number }}</span>
            <span class="text-muted">Peserta</span>
            <span style="font-weight:600">{{ $registration->user->name }}</span>
            <span class="text-muted">Email</span>
            <span>{{ $registration->user->email }}</span>
            @if($registration->user->nik)
            <span class="text-muted">NIK</span><span>{{ $registration->user->nik }}</span>
            @endif
            @if($registration->user->npm)
            <span class="text-muted">NPM</span><span>{{ $registration->user->npm }}</span>
            @endif
            @if($registration->user->nin)
            <span class="text-muted">NIN</span><span>{{ $registration->user->nin }}</span>
            @endif
            @if($registration->user->address)
            <span class="text-muted">Alamat</span><span>{{ $registration->user->address }}</span>
            @endif
            <span class="text-muted">Event</span>
            <span><a href="{{ route('events.show', $registration->event->id) }}" style="color:var(--primary2);font-weight:600">{{ $registration->event->title }}</a></span>
            <span class="text-muted">Tanggal Daftar</span>
            <span>{{ $registration->created_at->format('d M Y, H:i') }}</span>
            <span class="text-muted">Status</span>
            <span>
                @php $sc = $registration->status=='success'?'badge-success':($registration->status=='pending'?'badge-pending':'badge-failed'); @endphp
                <span class="badge {{ $sc }}">{{ ucfirst($registration->status) }}</span>
            </span>
        </div>
    </div>

    {{-- QR & Barcode --}}
    @if($registration->qrcode_path || $registration->barcode_path)
    <div class="glass-panel mb-4">
        <h3 style="font-size:1.1rem;font-weight:700;margin-bottom:1.5rem;display:flex;align-items:center;gap:.7rem">
            <i class="fas fa-qrcode" style="color:var(--primary2)"></i> Kode Verifikasi
        </h3>
        <div style="display:flex;gap:1.5rem;justify-content:center;flex-wrap:wrap">
            @if($registration->qrcode_path)
            <div style="background:#fff;padding:1rem;border-radius:12px;text-align:center">
                <img src="{{ asset('storage/' . $registration->qrcode_path) }}" style="width:160px;height:160px;display:block">
                <p style="color:#333;font-size:.8rem;margin-top:.5rem;font-weight:600">QR Code</p>
            </div>
            @endif
            @if($registration->barcode_path)
            <div style="background:#fff;padding:1rem;border-radius:12px;text-align:center;flex:1;max-width:300px">
                <img src="{{ asset('storage/' . $registration->barcode_path) }}" style="max-width:100%;height:auto">
                <p style="color:#333;font-size:.75rem;margin-top:.5rem;font-family:monospace">{{ $registration->registration_number }}</p>
            </div>
            @endif
        </div>
    </div>
    @endif

    {{-- Certificate --}}
    @if($registration->certificate && $registration->status=='success')
    <div class="glass-panel" style="background:linear-gradient(135deg,rgba(124,58,237,0.1),rgba(6,214,160,0.06));border-color:rgba(124,58,237,0.3);text-align:center;padding:2rem">
        <i class="fas fa-certificate" style="font-size:3rem;color:var(--primary2);margin-bottom:1rem;display:block;animation:float 3s ease infinite"></i>
        <h3 style="margin-bottom:.5rem">Sertifikat Tersedia!</h3>
        <p class="text-muted" style="margin-bottom:1.5rem;font-size:.9rem">Sertifikat kelulusan sudah siap diunduh.</p>
        <a href="{{ route('verify.certificate', $registration->registration_number) }}" class="btn btn-primary">
            <i class="fas fa-download"></i> Unduh Sertifikat
        </a>
    </div>
    @endif

    {{-- Share --}}
    <div class="text-center mt-4">
        <button onclick="navigator.clipboard.writeText(window.location.href).then(()=>showToast('Link berhasil disalin!'))" class="btn btn-outline btn-sm">
            <i class="fas fa-copy"></i> Salin Link Verifikasi
        </button>
    </div>
</div>
@endsection

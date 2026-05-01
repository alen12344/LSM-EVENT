@extends('layouts.app')
@section('title', 'Dashboard Saya')
@section('content')

{{-- WELCOME BANNER --}}
@php
    $hour = now()->setTimezone('Asia/Jakarta')->hour;
    $greeting = $hour < 11 ? '🌅 Selamat Pagi' : ($hour < 15 ? '☀️ Selamat Siang' : ($hour < 18 ? '🌆 Selamat Sore' : '🌙 Selamat Malam'));
    $total = $registrations->count();
    $success = $registrations->where('status','success')->count();
    $pending = $registrations->where('status','pending')->count();
    $certs = $registrations->whereNotNull('certificate')->count();
@endphp

<div class="glass-panel mb-6" style="background:linear-gradient(135deg,rgba(124,58,237,0.15),rgba(6,214,160,0.08))">
    <div class="d-flex justify-between align-center" style="flex-wrap:wrap;gap:1rem">
        <div>
            <div style="font-size:.9rem;color:var(--primary2);font-weight:600;margin-bottom:.3rem">{{ $greeting }}</div>
            <h2 style="font-size:1.6rem;font-weight:800">{{ auth()->user()->name }}!</h2>
            <p class="text-muted" style="margin-top:.3rem;font-size:.9rem">Kelola registrasi event dan sertifikat Anda di sini.</p>
        </div>
        <div style="text-align:right;font-size:.85rem;color:var(--muted);line-height:1.8">
            @if(auth()->user()->nik) <div><span style="color:var(--text)">NIK:</span> {{ auth()->user()->nik }}</div> @endif
            @if(auth()->user()->npm) <div><span style="color:var(--text)">NPM:</span> {{ auth()->user()->npm }}</div> @endif
            @if(auth()->user()->nin) <div><span style="color:var(--text)">NIN:</span> {{ auth()->user()->nin }}</div> @endif
        </div>
    </div>
</div>

{{-- STATS --}}
<div class="grid grid-cols-3" style="grid-template-columns:repeat(auto-fit,minmax(160px,1fr));margin-bottom:2rem">
    @foreach([
        ['num'=>$total,'label'=>'Total Registrasi','icon'=>'fas fa-ticket-alt','color'=>'var(--primary2)'],
        ['num'=>$success,'label'=>'Berhasil','icon'=>'fas fa-check-circle','color'=>'var(--accent)'],
        ['num'=>$pending,'label'=>'Menunggu','icon'=>'fas fa-clock','color'=>'var(--amber)'],
        ['num'=>$certs,'label'=>'Sertifikat','icon'=>'fas fa-certificate','color'=>'var(--rose)'],
    ] as $s)
    <div class="glass-panel stat-card">
        <i class="{{ $s['icon'] }}" style="font-size:2rem;color:{{ $s['color'] }};margin-bottom:.75rem;display:block"></i>
        <div class="stat-num" style="font-size:2rem">{{ $s['num'] }}</div>
        <div class="stat-label">{{ $s['label'] }}</div>
    </div>
    @endforeach
</div>

{{-- REGISTRATIONS --}}
<div class="d-flex justify-between align-center mb-4">
    <h3 style="font-size:1.3rem;font-weight:700"><i class="fas fa-list-alt mr-2" style="color:var(--primary2)"></i>Registrasi Saya</h3>
    <a href="{{ route('home') }}" class="btn btn-outline btn-sm"><i class="fas fa-plus"></i> Daftar Event Baru</a>
</div>

@if($registrations->isEmpty())
    <div class="empty-state glass-panel">
        <i class="fas fa-calendar-plus"></i>
        <h3>Belum Ada Registrasi</h3>
        <p class="text-muted">Anda belum mendaftar event apapun.</p>
        <a href="{{ route('home') }}" class="btn btn-primary mt-4"><i class="fas fa-search"></i> Jelajahi Event</a>
    </div>
@else
<div class="grid grid-cols-2">
    @foreach($registrations as $reg)
    <div class="glass-panel" style="padding:0;overflow:hidden">
        {{-- Card Header --}}
        <div style="padding:1.2rem 1.5rem;background:linear-gradient(135deg,rgba(124,58,237,0.08),rgba(6,214,160,0.04));border-bottom:1px solid var(--border);display:flex;justify-content:space-between;align-items:center">
            <h4 style="font-size:1rem;font-weight:700;color:var(--primary2)">{{ $reg->event->title }}</h4>
            @php
                $scolor = $reg->status=='success' ? 'badge-success' : ($reg->status=='pending' ? 'badge-pending' : 'badge-failed');
                $sicon = $reg->status=='success' ? 'check-circle' : ($reg->status=='pending' ? 'clock' : 'times-circle');
            @endphp
            <span class="badge {{ $scolor }}">
                <i class="fas fa-{{ $sicon }}"></i> {{ ucfirst($reg->status) }}
            </span>
        </div>

        <div style="padding:1.5rem">
            {{-- Info --}}
            <div style="display:grid;grid-template-columns:auto 1fr;gap:.4rem .75rem;font-size:.85rem;margin-bottom:1.2rem">
                <span class="text-muted">No. Reg:</span>
                <span class="mono" style="color:var(--accent);font-size:.9rem">{{ $reg->registration_number }}</span>
                <span class="text-muted">Tanggal:</span>
                <span>{{ $reg->created_at->format('d M Y, H:i') }}</span>
            </div>

            {{-- QR & Barcode --}}
            @if($reg->qrcode_path || $reg->barcode_path)
            <div style="display:flex;gap:1rem;margin-bottom:1.2rem;flex-wrap:wrap">
                @if($reg->qrcode_path)
                <div style="background:#fff;padding:.6rem;border-radius:8px;text-align:center;flex-shrink:0">
                    <img src="{{ asset('storage/' . $reg->qrcode_path) }}" style="width:90px;height:90px;display:block">
                    <div style="color:#333;font-size:.65rem;margin-top:.25rem">QR Code</div>
                </div>
                @endif
                @if($reg->barcode_path)
                <div style="background:#fff;padding:.6rem;border-radius:8px;flex:1;display:flex;flex-direction:column;align-items:center;justify-content:center">
                    <img src="{{ asset('storage/' . $reg->barcode_path) }}" style="max-width:100%;height:auto;max-height:60px">
                    <div style="color:#333;font-size:.65rem;margin-top:.25rem;font-family:monospace">{{ $reg->registration_number }}</div>
                </div>
                @endif
            </div>
            @endif

            {{-- Actions --}}
            <div style="display:flex;flex-direction:column;gap:.6rem">
                @if($reg->status=='pending' && $reg->snap_token)
                    <button id="pay-{{ $reg->id }}" class="btn btn-primary">
                        <i class="fas fa-credit-card"></i> Bayar Sekarang
                    </button>
                    <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('midtrans.client_key') }}"></script>
                    <script>document.getElementById('pay-{{ $reg->id }}').onclick=()=>snap.pay('{{ $reg->snap_token }}');</script>
                @endif
                @if($reg->certificate)
                    <a href="{{ route('registrations.certificate', $reg->id) }}" class="btn btn-success">
                        <i class="fas fa-download"></i> Download Sertifikat
                    </a>
                @elseif($reg->status=='success')
                    <button class="btn btn-outline" disabled style="opacity:.5;cursor:not-allowed">
                        <i class="fas fa-hourglass-half"></i> Sertifikat Belum Tersedia
                    </button>
                @endif
                <a href="{{ route('verify', $reg->registration_number) }}" class="btn btn-outline btn-sm">
                    <i class="fas fa-qrcode"></i> Lihat Halaman Verifikasi
                </a>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endif

@endsection

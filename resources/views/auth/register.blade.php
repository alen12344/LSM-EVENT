@extends('layouts.app')
@section('title', 'Daftar Akun')
@section('content')
<div style="min-height:80vh;display:flex;align-items:center;justify-content:center;padding:2rem 0">
    <div style="width:100%;max-width:580px">
        <div class="glass-panel anim-fade-up">
            <div class="text-center mb-6">
                <div style="font-size:2.5rem;margin-bottom:.75rem">🚀</div>
                <h1 style="font-size:1.6rem;font-weight:800;letter-spacing:-.5px">Buat Akun Baru</h1>
                <p class="text-muted" style="margin-top:.4rem;font-size:.9rem">Bergabung dan akses ratusan event eksklusif</p>
            </div>

            <form method="POST" action="{{ route('register') }}" id="reg-form">
                @csrf

                {{-- Role Selector (di dalam form agar user_type ikut terkirim) --}}
                <div style="margin-bottom:1.5rem">
                    <label class="form-label">Saya adalah: <span style="color:var(--rose)">*</span></label>
                    <div style="display:flex;gap:.75rem;flex-wrap:wrap">
                        @foreach(['Mahasiswa'=>'fas fa-graduation-cap', 'Karyawan'=>'fas fa-briefcase', 'Dosen'=>'fas fa-chalkboard-teacher', 'Umum'=>'fas fa-user'] as $role => $icon)
                        <label style="flex:1;min-width:90px;cursor:pointer">
                            <input type="radio" name="user_type" value="{{ strtolower($role) }}" style="display:none" class="role-radio"
                                {{ old('user_type') === strtolower($role) ? 'checked' : '' }}>
                            <div class="role-card glass-panel" style="padding:.75rem;text-align:center;cursor:pointer;transition:.2s;border-radius:10px" data-role="{{ strtolower($role) }}">
                                <i class="{{ $icon }}" style="font-size:1.3rem;color:var(--primary2);margin-bottom:.3rem;display:block"></i>
                                <span style="font-size:.85rem;font-weight:600">{{ $role }}</span>
                            </div>
                        </label>
                        @endforeach
                    </div>
                    <div id="role-error" style="color:var(--rose);font-size:.82rem;margin-top:.4rem;display:none">
                        ⚠️ Wajib memilih salah satu kategori.
                    </div>
                </div>
                <div class="grid" style="grid-template-columns:1fr 1fr;gap:1rem">
                    <div class="form-group">
                        <label class="form-label">Nama Lengkap *</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name') }}" required placeholder="Nama Lengkap Anda">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Email *</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email') }}" required placeholder="contoh@email.com">
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Alamat</label>
                    <textarea name="address" class="form-control" rows="2" placeholder="Jl. Contoh No.1, Kota">{{ old('address') }}</textarea>
                </div>

                {{-- Field ID dinamis sesuai role --}}
                <div id="field-mahasiswa" class="form-group" style="display:none">
                    <label class="form-label" style="font-size:.9rem">NPM <span style="color:var(--muted)">(Nomor Pokok Mahasiswa)</span> <span style="color:var(--rose)">*</span></label>
                    <input type="text" name="npm" id="npm" class="form-control" value="{{ old('npm') }}" placeholder="Masukkan NPM Anda">
                </div>
                <div id="field-karyawan" class="form-group" style="display:none">
                    <label class="form-label" style="font-size:.9rem">NIK <span style="color:var(--muted)">(Nomor Induk Karyawan)</span> <span style="color:var(--rose)">*</span></label>
                    <input type="text" name="nik" id="nik" class="form-control" value="{{ old('nik') }}" placeholder="Masukkan NIK Anda">
                </div>
                <div id="field-dosen" class="form-group" style="display:none">
                    <label class="form-label" style="font-size:.9rem">NIN <span style="color:var(--muted)">(Nomor Induk Dosen)</span> <span style="color:var(--rose)">*</span></label>
                    <input type="text" name="nin" id="nin" class="form-control" value="{{ old('nin') }}" placeholder="Masukkan NIN Anda">
                </div>
                <div id="field-umum" class="form-group" style="display:none">
                    <label class="form-label" style="font-size:.9rem">NIK <span style="color:var(--muted)">(Nomor Induk Kependudukan / KTP)</span> <span style="color:var(--rose)">*</span></label>
                    <input type="text" name="nik_ktp" id="nik_ktp" class="form-control" value="{{ old('nik_ktp') }}" placeholder="16 digit NIK sesuai KTP" maxlength="16">
                </div>

                {{-- Institution / Tempat Kerja --}}
                <div id="field-universitas" class="form-group" style="display:none">
                    <label class="form-label" style="font-size:.9rem">Asal Universitas <span style="color:var(--rose)">*</span></label>
                    <input type="text" name="institution" id="institution" class="form-control" value="{{ old('institution') }}" placeholder="Contoh: Universitas Indonesia">
                </div>
                <div id="field-tempat-kerja" class="form-group" style="display:none">
                    <label class="form-label" style="font-size:.9rem">Tempat Kerja <span style="color:var(--rose)">*</span></label>
                    <input type="text" name="institution" id="institution_kerja" class="form-control" value="{{ old('institution') }}" placeholder="Contoh: PT. Maju Bersama">
                </div>

                <div class="grid" style="grid-template-columns:1fr 1fr;gap:1rem">
                    <div class="form-group">
                        <label class="form-label">Password *</label>
                        <div style="position:relative">
                            <input type="password" name="password" id="pwd1" class="form-control" required placeholder="Min. 8 karakter" style="padding-right:3rem">
                            <button type="button" onclick="togglePwd('pwd1','pi1')" style="position:absolute;right:.8rem;top:50%;transform:translateY(-50%);background:none;border:none;color:var(--muted);cursor:pointer"><i class="fas fa-eye" id="pi1"></i></button>
                        </div>
                        <div id="pwd-strength" style="margin-top:.4rem;height:4px;border-radius:2px;background:var(--border);overflow:hidden"><div id="pwd-bar" style="height:100%;width:0;transition:.3s;border-radius:2px"></div></div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Konfirmasi Password *</label>
                        <div style="position:relative">
                            <input type="password" name="password_confirmation" id="pwd2" class="form-control" required placeholder="Ulangi password" style="padding-right:3rem">
                            <button type="button" onclick="togglePwd('pwd2','pi2')" style="position:absolute;right:.8rem;top:50%;transform:translateY(-50%);background:none;border:none;color:var(--muted);cursor:pointer"><i class="fas fa-eye" id="pi2"></i></button>
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary w-full" id="reg-btn">
                    <i class="fas fa-rocket"></i> Buat Akun Sekarang
                </button>
            </form>
            <div class="divider"></div>
            <p class="text-center" style="font-size:.9rem;color:var(--muted)">
                Sudah punya akun? <a href="{{ route('login') }}" style="color:var(--primary2);font-weight:600">Masuk di sini</a>
            </p>
        </div>
    </div>
</div>
@endsection
@section('scripts')
<script>
function togglePwd(id, iconId) {
    const i = document.getElementById(id);
    const ic = document.getElementById(iconId);
    i.type = i.type==='password' ? 'text' : 'password';
    ic.className = i.type==='password' ? 'fas fa-eye' : 'fas fa-eye-slash';
}

// Password strength
document.getElementById('pwd1').addEventListener('input', function() {
    const v = this.value, bar = document.getElementById('pwd-bar');
    let w=0, c='var(--rose)';
    if(v.length>=8){w=33;c='var(--amber)'}
    if(v.length>=10&&/[A-Z]/.test(v)){w=66;c='var(--primary2)'}
    if(v.length>=12&&/[A-Z]/.test(v)&&/[0-9]/.test(v)&&/[^a-zA-Z0-9]/.test(v)){w=100;c='var(--accent)'}
    bar.style.width=w+'%'; bar.style.background=c;
});

// Role selector logic
const roleFields = {
    mahasiswa: document.getElementById('field-mahasiswa'),
    karyawan:  document.getElementById('field-karyawan'),
    dosen:     document.getElementById('field-dosen'),
    umum:      document.getElementById('field-umum'),
};
const roleInputs = {
    mahasiswa: document.getElementById('npm'),
    karyawan:  document.getElementById('nik'),
    dosen:     document.getElementById('nin'),
    umum:      document.getElementById('nik_ktp'),
};

function switchRole(selected) {
    // Hide all ID fields
    Object.keys(roleFields).forEach(r => {
        roleFields[r].style.display = 'none';
        if (roleInputs[r]) roleInputs[r].required = false;
    });
    // Show selected ID field
    if (roleFields[selected]) {
        roleFields[selected].style.display = 'block';
        if (roleInputs[selected]) roleInputs[selected].required = true;
    }

    // Institution / Tempat Kerja logic
    const univEl   = document.getElementById('field-universitas');
    const workEl   = document.getElementById('field-tempat-kerja');
    const univInp  = document.getElementById('institution');
    const workInp  = document.getElementById('institution_kerja');

    univEl.style.display  = 'none';
    workEl.style.display  = 'none';
    if (univInp) univInp.required  = false;
    if (workInp) workInp.required  = false;

    if (selected === 'mahasiswa' || selected === 'dosen') {
        univEl.style.display = 'block';
        if (univInp) univInp.required = true;
    } else if (selected === 'karyawan') {
        workEl.style.display = 'block';
        if (workInp) workInp.required = true;
    }

    document.getElementById('role-error').style.display = 'none';
}

document.querySelectorAll('.role-card').forEach(card => {
    card.addEventListener('click', function () {
        // Deselect all
        document.querySelectorAll('.role-card').forEach(x => {
            x.style.borderColor = 'var(--border)';
            x.style.background = '';
        });
        // Select clicked
        this.style.borderColor = 'var(--primary2)';
        this.style.background = 'rgba(168,85,247,0.1)';

        // Check radio
        const role = this.dataset.role;
        document.querySelector(`.role-radio[value="${role}"]`).checked = true;

        switchRole(role);
    });
});

// Form submit validation
document.getElementById('reg-form').addEventListener('submit', function(e) {
    const selected = document.querySelector('.role-radio:checked');
    if (!selected) {
        e.preventDefault();
        document.getElementById('role-error').style.display = 'block';
        document.querySelector('.role-card').closest('div').scrollIntoView({behavior:'smooth', block:'center'});
        return;
    }
    const btn = document.getElementById('reg-btn');
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memproses...';
    btn.disabled = true;
});

// Restore visual state + field kondisional saat halaman reload (setelah error validasi)
@if(old('user_type'))
    (function() {
        const oldRole = '{{ old('user_type') }}';
        const oldCard = document.querySelector(`.role-card[data-role="${oldRole}"]`);
        if (oldCard) {
            oldCard.style.borderColor = 'var(--primary2)';
            oldCard.style.background  = 'rgba(168,85,247,0.1)';
        }
        switchRole(oldRole);
    })();
@endif
</script>
@endsection

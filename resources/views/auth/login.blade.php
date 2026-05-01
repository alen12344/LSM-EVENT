@extends('layouts.app')
@section('title', 'Login')
@section('content')
<div style="min-height:80vh;display:flex;align-items:center;justify-content:center;padding:2rem 0">
    <div style="width:100%;max-width:420px">
        <div class="glass-panel anim-fade-up">
            <div class="text-center mb-6">
                <div style="font-size:2.5rem;margin-bottom:.75rem">⚡</div>
                <h1 style="font-size:1.6rem;font-weight:800;letter-spacing:-.5px">Selamat Datang!</h1>
                <p class="text-muted" style="margin-top:.4rem;font-size:.9rem">Masuk ke akun LMS Event Anda</p>
            </div>
            <form method="POST" action="{{ route('login') }}" id="login-form">
                @csrf
                <div class="form-group">
                    <label class="form-label"><i class="fas fa-envelope mr-2" style="color:var(--primary2)"></i>Alamat Email</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus placeholder="nama@email.com">
                </div>
                <div class="form-group">
                    <div class="d-flex justify-between align-center" style="margin-bottom:.5rem">
                        <label class="form-label" style="margin:0"><i class="fas fa-lock mr-2" style="color:var(--primary2)"></i>Password</label>
                        <a href="{{ route('password.request') }}" style="font-size:.82rem;color:var(--muted)">Lupa password?</a>
                    </div>
                    <div style="position:relative">
                        <input type="password" name="password" id="pwd" class="form-control" required placeholder="Minimal 8 karakter" style="padding-right:3rem">
                        <button type="button" onclick="togglePwd()" style="position:absolute;right:.8rem;top:50%;transform:translateY(-50%);background:none;border:none;color:var(--muted);cursor:pointer;font-size:.9rem">
                            <i class="fas fa-eye" id="pwd-icon"></i>
                        </button>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary w-full mt-2" id="login-btn">
                    <i class="fas fa-sign-in-alt"></i> Masuk
                </button>
            </form>
            <div class="divider"></div>
            <p class="text-center" style="font-size:.9rem;color:var(--muted)">
                Belum punya akun? <a href="{{ route('register') }}" style="color:var(--primary2);font-weight:600">Daftar sekarang</a>
            </p>
        </div>
    </div>
</div>
@endsection
@section('scripts')
<script>
function togglePwd() {
    const i = document.getElementById('pwd');
    const ic = document.getElementById('pwd-icon');
    i.type = i.type==='password' ? 'text' : 'password';
    ic.className = i.type==='password' ? 'fas fa-eye' : 'fas fa-eye-slash';
}
document.getElementById('login-form').addEventListener('submit', function() {
    const btn = document.getElementById('login-btn');
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memproses...';
    btn.disabled = true;
});
</script>
@endsection

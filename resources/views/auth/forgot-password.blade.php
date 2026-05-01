@extends('layouts.app')
@section('title', 'Lupa Password')
@section('content')
<div style="min-height:80vh;display:flex;align-items:center;justify-content:center;padding:2rem 0">
    <div style="width:100%;max-width:420px">
        <div class="glass-panel anim-fade-up">
            <div class="text-center mb-6">
                <i class="fas fa-envelope-open-text" style="font-size:3rem;color:var(--primary2);margin-bottom:1rem;display:block;animation:float 3s ease infinite"></i>
                <h1 style="font-size:1.5rem;font-weight:800">Lupa Password?</h1>
                <p class="text-muted" style="margin-top:.5rem;font-size:.9rem">Masukkan email Anda dan kami akan mengirimkan link reset password.</p>
            </div>
            <form method="POST" action="{{ route('password.email') }}" id="fp-form">
                @csrf
                <div class="form-group">
                    <label class="form-label"><i class="fas fa-envelope mr-2" style="color:var(--primary2)"></i>Alamat Email</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus placeholder="nama@email.com">
                </div>
                <button type="submit" class="btn btn-primary w-full" id="fp-btn">
                    <i class="fas fa-paper-plane"></i> Kirim Link Reset
                </button>
            </form>
            <div class="divider"></div>
            <p class="text-center" style="font-size:.9rem;color:var(--muted)">
                Ingat password? <a href="{{ route('login') }}" style="color:var(--primary2);font-weight:600">Masuk di sini</a>
            </p>
        </div>
    </div>
</div>
@endsection
@section('scripts')
<script>
document.getElementById('fp-form').addEventListener('submit', function() {
    const btn = document.getElementById('fp-btn');
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Mengirim...';
    btn.disabled = true;
});
</script>
@endsection

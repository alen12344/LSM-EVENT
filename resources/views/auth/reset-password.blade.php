@extends('layouts.app')

@section('title', 'Reset Password')

@section('content')
<div style="max-width: 400px; margin: 0 auto;">
    <div class="glass-panel">
        <h2 class="text-center mb-4">Reset Password</h2>
        
        <form method="POST" action="{{ route('password.update') }}">
            @csrf
            
            <input type="hidden" name="token" value="{{ $token }}">

            <div class="form-group">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" class="form-control" value="{{ $email ?? old('email') }}" required autofocus readonly style="opacity: 0.7;">
            </div>

            <div class="form-group">
                <label class="form-label">New Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>

            <div class="form-group">
                <label class="form-label">Confirm New Password</label>
                <input type="password" name="password_confirmation" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%;">Reset Password</button>
        </form>
    </div>
</div>
@endsection

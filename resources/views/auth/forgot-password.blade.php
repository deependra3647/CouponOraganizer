@extends('layouts.auth')

@section('title', 'Forgot Password')

@section('content')
<div class="dco-auth-card">
    <div class="mb-3 text-center">
        <div style="width:56px;height:56px;background:var(--dco-accent-soft,#ede9fe);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 12px;">
            <i class="bi bi-envelope-lock-fill" style="font-size:1.5rem;color:var(--dco-accent,#6366f1);"></i>
        </div>
        <h2 class="mb-1" style="font-family:var(--dco-display);font-weight:700;">Forgot Password?</h2>
        <p class="text-muted" style="font-size:0.9rem;">Enter your Gmail address and we'll send you a reset link.</p>
    </div>

    <form action="{{ route('password.email') }}" method="POST" data-loading>
        @csrf
        <div class="dco-form-group">
            <label class="dco-label" for="email">Gmail Address</label>
            <div class="input-group">
                <span class="input-group-text" style="background:var(--dco-surface);border-color:var(--dco-border);">
                    <i class="bi bi-envelope-fill text-muted"></i>
                </span>
                <input
                    type="email"
                    id="email"
                    name="email"
                    class="dco-input @error('email') is-invalid @enderror"
                    value="{{ old('email') }}"
                    placeholder="you@gmail.com"
                    required
                    autofocus
                >
            </div>
            @error('email')
                <div class="invalid-feedback d-block mt-1">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="dco-btn dco-btn-primary w-100 justify-content-center mb-3">
            <i class="bi bi-send-fill me-1"></i> Send Reset Link
        </button>
    </form>

    <p class="text-center mb-0" style="font-size:0.875rem;">
        <a href="{{ route('login') }}" style="color:var(--dco-accent);font-weight:600;">
            <i class="bi bi-arrow-left me-1"></i> Back to Sign In
        </a>
    </p>
</div>
@endsection

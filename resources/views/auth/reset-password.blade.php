@extends('layouts.auth')

@section('title', 'Reset Password')

@section('content')
<div class="dco-auth-card">
    <div class="mb-3 text-center">
        <div style="width:56px;height:56px;background:var(--dco-accent-soft,#ede9fe);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 12px;">
            <i class="bi bi-shield-lock-fill" style="font-size:1.5rem;color:var(--dco-accent,#6366f1);"></i>
        </div>
        <h2 class="mb-1" style="font-family:var(--dco-display);font-weight:700;">Set New Password</h2>
        <p class="text-muted" style="font-size:0.9rem;">Choose a strong password for your account.</p>
    </div>

    @error('token')
        <div class="alert alert-danger py-2" style="font-size:0.875rem;">
            <i class="bi bi-exclamation-triangle-fill me-1"></i> {{ $message }}
            <a href="{{ route('password.request') }}" class="alert-link ms-1">Request a new link</a>
        </div>
    @enderror

    <form action="{{ route('password.update') }}" method="POST" data-loading>
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <input type="hidden" name="email" value="{{ $email }}">

        <div class="dco-form-group">
            <label class="dco-label" for="email_display">Email Address</label>
            <input type="email" id="email_display" class="dco-input" value="{{ $email }}" disabled>
        </div>

        <div class="dco-form-group">
            <label class="dco-label" for="password">New Password</label>
            <input
                type="password"
                id="password"
                name="password"
                class="dco-input @error('password') is-invalid @enderror"
                placeholder="Minimum 8 characters"
                required
                autofocus
            >
            @error('password')
                <div class="invalid-feedback d-block mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="dco-form-group">
            <label class="dco-label" for="password_confirmation">Confirm New Password</label>
            <input
                type="password"
                id="password_confirmation"
                name="password_confirmation"
                class="dco-input"
                placeholder="Repeat your new password"
                required
            >
        </div>

        <button type="submit" class="dco-btn dco-btn-primary w-100 justify-content-center mb-3">
            <i class="bi bi-check-circle-fill me-1"></i> Reset Password
        </button>
    </form>

    <p class="text-center mb-0" style="font-size:0.875rem;">
        <a href="{{ route('login') }}" style="color:var(--dco-accent);font-weight:600;">
            <i class="bi bi-arrow-left me-1"></i> Back to Sign In
        </a>
    </p>
</div>
@endsection

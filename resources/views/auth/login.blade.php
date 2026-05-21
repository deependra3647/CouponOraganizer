@extends('layouts.auth')

@section('title', 'Sign In')

@section('content')
<div class="dco-auth-card">
    <h2 class="mb-1" style="font-family:var(--dco-display);font-weight:700;">Welcome back</h2>
    <p class="text-muted mb-4" style="font-size:0.9rem;">Sign in to manage your digital coupons</p>

    <form action="{{ route('login.submit') }}" method="POST" data-loading>
        @csrf
        <div class="dco-form-group">
            <label class="dco-label" for="email">Email address</label>
            <input type="email" id="email" name="email" class="dco-input" value="{{ old('email') }}" required autofocus>
        </div>
        <div class="dco-form-group">
            <div class="d-flex justify-content-between align-items-center">
                <label class="dco-label mb-0" for="password">Password</label>
                <a href="{{ route('password.request') }}" style="font-size:0.8rem;color:var(--dco-accent);font-weight:600;">
                    Forgot Password?
                </a>
            </div>
            <input type="password" id="password" name="password" class="dco-input mt-1" required>
        </div>
        <div class="form-check mb-3">
            <input type="checkbox" name="remember" id="remember" class="form-check-input" {{ old('remember') ? 'checked' : '' }}>
            <label class="form-check-label" for="remember" style="font-size:0.85rem;">Remember me</label>
        </div>
        <button type="submit" class="dco-btn dco-btn-primary w-100 justify-content-center mb-3">
            <i class="bi bi-box-arrow-in-right"></i> Sign In
        </button>
    </form>

    <p class="text-center mb-0" style="font-size:0.875rem;">
        New here? <a href="{{ route('register') }}" style="color:var(--dco-accent);font-weight:600;">Create an account</a>
    </p>
</div>
@endsection

@extends('layouts.auth')

@section('title', 'Register')

@section('content')
<div class="dco-auth-card">
    <h2 class="mb-1" style="font-family:var(--dco-display);font-weight:700;">Create account</h2>
    <p class="text-muted mb-4" style="font-size:0.9rem;">Start organizing your coupons today</p>

    <form action="{{ route('register.submit') }}" method="POST" data-loading>
        @csrf
        <div class="dco-form-group">
            <label class="dco-label" for="name">Full name</label>
            <input type="text" id="name" name="name" class="dco-input" value="{{ old('name') }}" required>
        </div>
        <div class="dco-form-group">
            <label class="dco-label" for="email">Email address</label>
            <input type="email" id="email" name="email" class="dco-input" value="{{ old('email') }}" required>
        </div>
        <div class="dco-form-group">
            <label class="dco-label" for="password">Password</label>
            <input type="password" id="password" name="password" class="dco-input" required minlength="8">
        </div>
        <div class="dco-form-group">
            <label class="dco-label" for="password_confirmation">Confirm password</label>
            <input type="password" id="password_confirmation" name="password_confirmation" class="dco-input" required>
        </div>
        <button type="submit" class="dco-btn dco-btn-primary w-100 justify-content-center mb-3">
            <i class="bi bi-person-plus-fill"></i> Register
        </button>
    </form>

    <p class="text-center mb-0" style="font-size:0.875rem;">
        Already have an account? <a href="{{ route('login') }}" style="color:var(--dco-accent);font-weight:600;">Sign in</a>
    </p>
</div>
@endsection

@extends('layouts.app')

@section('title', 'Settings')

@section('breadcrumb')
<a href="{{ route('dashboard') }}">Dashboard</a>
<span>/</span>
<span class="active">Settings</span>
@endsection

@section('content')
<div class="dco-page-header">
    <div>
        <h1 class="dco-page-title">Settings</h1>
        <p class="dco-page-sub">Customize appearance and notification preferences.</p>
    </div>
</div>

<div class="dco-panel" style="max-width:640px;">
    <div class="dco-panel-header">
        <h2 class="dco-panel-title">Application Preferences</h2>
    </div>
    <div class="dco-panel-body">
        <form action="{{ route('settings.update') }}" method="POST" data-loading>
            @csrf
            @method('PUT')

            <div class="dco-form-group">
                <label class="dco-label">Theme</label>
                <div class="d-flex gap-3 flex-wrap">
                    <label class="dco-category-card flex-grow-1" style="cursor:pointer;max-width:200px;">
                        <input type="radio" name="theme" value="light" class="d-none" @checked(old('theme', $user->theme ?? 'light') === 'light')>
                        <i class="bi bi-sun-fill d-block mb-2" style="font-size:1.5rem;color:#f59e0b;"></i>
                        <span class="dco-category-name">Light Mode</span>
                    </label>
                    <label class="dco-category-card flex-grow-1" style="cursor:pointer;max-width:200px;">
                        <input type="radio" name="theme" value="dark" class="d-none" @checked(old('theme', $user->theme) === 'dark')>
                        <i class="bi bi-moon-stars-fill d-block mb-2" style="font-size:1.5rem;color:#6366f1;"></i>
                        <span class="dco-category-name">Dark Mode</span>
                    </label>
                </div>
            </div>

            <div class="dco-form-group">
                <label class="d-flex align-items-center gap-2" style="cursor:pointer;">
                    <input type="checkbox" name="notifications_enabled" value="1" class="form-check-input"
                        @checked(old('notifications_enabled', $user->notifications_enabled ?? true))>
                    <span class="dco-label mb-0">Enable expiry reminder notifications</span>
                </label>
                <p class="text-muted mt-1 mb-0" style="font-size:0.8rem;">Show expiry warnings on your dashboard.</p>
            </div>

            <button type="submit" class="dco-btn dco-btn-primary"><i class="bi bi-check-lg"></i> Save Settings</button>
        </form>
    </div>
</div>

<div class="dco-panel mt-4" style="max-width:640px;">
    <div class="dco-panel-header">
        <h2 class="dco-panel-title">REST API</h2>
    </div>
    <div class="dco-panel-body" style="font-size:0.875rem;">
        <p class="text-muted">Session-authenticated JSON endpoints (login required):</p>
        <ul class="list-unstyled mb-0">
            <li class="mb-2"><code>GET /api/v1/coupons</code> — list coupons</li>
            <li class="mb-2"><code>POST /api/v1/coupons</code> — create coupon</li>
            <li class="mb-2"><code>PUT /api/v1/coupons/{id}</code> — update coupon</li>
            <li class="mb-2"><code>DELETE /api/v1/coupons/{id}</code> — delete coupon</li>
            <li><code>GET /api/v1/coupons/category/{name}</code> — filter by category</li>
        </ul>
    </div>
</div>
@endsection

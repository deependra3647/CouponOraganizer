@extends('layouts.app')

@section('title', 'Profile')

@section('breadcrumb')
<a href="{{ route('dashboard') }}">Dashboard</a>
<span>/</span>
<span class="active">Profile</span>
@endsection

@section('content')
<div class="dco-page-header">
    <div>
        <h1 class="dco-page-title">My Profile</h1>
        <p class="dco-page-sub">Manage your account details and security.</p>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="dco-panel text-center">
            <div class="dco-panel-body">
                <div class="dco-avatar mx-auto mb-3" style="width:88px;height:88px;font-size:2rem;">
                    @if($user->avatar)
                        <img src="{{ asset('storage/'.$user->avatar) }}" alt="">
                    @else
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    @endif
                </div>
                <h3 class="mb-1" style="font-family:var(--dco-display);">{{ $user->name }}</h3>
                <p class="text-muted mb-3" style="font-size:0.875rem;">{{ $user->email }}</p>
                <div class="dco-stat-value" style="font-size:1.5rem;">{{ $couponCount }}</div>
                <div class="dco-stat-label">Coupons saved</div>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="dco-panel mb-4">
            <div class="dco-panel-header"><h2 class="dco-panel-title">Profile Information</h2></div>
            <div class="dco-panel-body">
                <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" data-loading>
                    @csrf
                    @method('PUT')
                    <div class="dco-form-row">
                        <div class="dco-form-group">
                            <label class="dco-label" for="name">Full Name</label>
                            <input type="text" id="name" name="name" class="dco-input" value="{{ old('name', $user->name) }}" required>
                        </div>
                        <div class="dco-form-group">
                            <label class="dco-label" for="email">Email</label>
                            <input type="email" id="email" name="email" class="dco-input" value="{{ old('email', $user->email) }}" required>
                        </div>
                    </div>
                    <div class="dco-form-row">
                        <div class="dco-form-group">
                            <label class="dco-label" for="phone">Phone</label>
                            <input type="text" id="phone" name="phone" class="dco-input" value="{{ old('phone', $user->phone) }}">
                        </div>
                        <div class="dco-form-group">
                            <label class="dco-label" for="avatar">Avatar</label>
                            <input type="file" id="avatar" name="avatar" class="dco-input" accept="image/*">
                        </div>
                    </div>
                    <div class="dco-form-group">
                        <label class="dco-label" for="bio">Bio</label>
                        <textarea id="bio" name="bio" class="dco-textarea" rows="3">{{ old('bio', $user->bio) }}</textarea>
                    </div>
                    <button type="submit" class="dco-btn dco-btn-primary"><i class="bi bi-check-lg"></i> Save Profile</button>
                </form>
            </div>
        </div>

        <div class="dco-panel">
            <div class="dco-panel-header"><h2 class="dco-panel-title">Change Password</h2></div>
            <div class="dco-panel-body">
                <form action="{{ route('profile.password') }}" method="POST" data-loading>
                    @csrf
                    @method('PUT')
                    <div class="dco-form-group">
                        <label class="dco-label" for="current_password">Current Password</label>
                        <input type="password" id="current_password" name="current_password" class="dco-input" required>
                        @error('current_password')<div class="dco-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="dco-form-row">
                        <div class="dco-form-group">
                            <label class="dco-label" for="password">New Password</label>
                            <input type="password" id="password" name="password" class="dco-input" required>
                        </div>
                        <div class="dco-form-group">
                            <label class="dco-label" for="password_confirmation">Confirm Password</label>
                            <input type="password" id="password_confirmation" name="password_confirmation" class="dco-input" required>
                        </div>
                    </div>
                    <button type="submit" class="dco-btn dco-btn-outline"><i class="bi bi-shield-lock"></i> Update Password</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

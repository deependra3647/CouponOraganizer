@extends('layouts.app')

@section('title', 'Expired Coupons')

@section('breadcrumb')
<a href="{{ route('dashboard') }}">Dashboard</a>
<span>/</span>
<span class="active">Expired Coupons</span>
@endsection

@section('content')
<div class="dco-page-header">
    <div>
        <h1 class="dco-page-title">Expired Coupons</h1>
        <p class="dco-page-sub">Review past deals and remove outdated entries.</p>
    </div>
    <a href="{{ route('coupons.create') }}" class="dco-btn dco-btn-primary"><i class="bi bi-plus-lg"></i> Add New</a>
</div>

<form method="GET" class="dco-filters">
    <input type="search" name="search" class="dco-input" style="max-width:280px;" placeholder="Search expired coupons..." value="{{ request('search') }}">
    <button type="submit" class="dco-btn dco-btn-primary dco-btn-sm"><i class="bi bi-search"></i> Search</button>
</form>

@if($coupons->isEmpty())
    @include('components.empty-state', [
        'icon' => 'bi-hourglass',
        'title' => 'No expired coupons',
        'message' => 'Great news — nothing has expired yet, or you have cleared them all.',
        'actionUrl' => route('coupons.index'),
        'actionLabel' => 'View Active Coupons',
    ])
@else
    <div class="dco-coupon-grid">
        @foreach($coupons as $coupon)
            @include('components.coupon-card', ['coupon' => $coupon])
        @endforeach
    </div>
    <div class="dco-pagination">{{ $coupons->links('pagination.dco') }}</div>
@endif
@endsection

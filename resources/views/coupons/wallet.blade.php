@extends('layouts.app')

@section('title', 'My Wallet')

@section('breadcrumb')
<a href="{{ route('dashboard') }}">Dashboard</a>
<span>/</span>
<span class="active">My Wallet</span>
@endsection

@section('content')
<div class="dco-page-header">
    <div>
        <h1 class="dco-page-title"><i class="bi bi-wallet2 text-warning"></i> My Wallet</h1>
        <p class="dco-page-sub">Pinned favorites — flip cards to reveal codes instantly at checkout.</p>
    </div>
    <a href="{{ route('coupons.create') }}" class="dco-btn dco-btn-primary"><i class="bi bi-plus-lg"></i> Add Coupon</a>
</div>

@if($coupons->isEmpty())
    @include('components.empty-state', [
        'icon' => 'bi-wallet2',
        'title' => 'Wallet is empty',
        'message' => 'Pin coupons from any detail page, or check "Pin to Wallet" when adding.',
        'actionUrl' => route('coupons.index'),
        'actionLabel' => 'Browse Coupons',
    ])
@else
    <div class="row g-3">
        @foreach($coupons as $coupon)
            <div class="col-md-6 col-xl-4">
                @include('components.flip-coupon-card', ['coupon' => $coupon])
            </div>
        @endforeach
    </div>
    <div class="dco-pagination">{{ $coupons->links('pagination.dco') }}</div>
@endif
@endsection

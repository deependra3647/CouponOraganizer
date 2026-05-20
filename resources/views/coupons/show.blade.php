@extends('layouts.app')

@section('title', $coupon->title)

@section('breadcrumb')
<a href="{{ route('dashboard') }}">Dashboard</a>
<span>/</span>
<a href="{{ route('coupons.index') }}">Coupons</a>
<span>/</span>
<span class="active">{{ Str::limit($coupon->title, 30) }}</span>
@endsection

@section('content')
@php $meta = $coupon->categoryMeta(); $days = $coupon->daysRemaining(); @endphp

<div class="dco-page-header">
    <div>
        <h1 class="dco-page-title">{{ $coupon->title }}</h1>
        <p class="dco-page-sub">{{ $coupon->brand }} &middot; {{ $coupon->category }}
            <span class="dco-score-pill ms-1"><i class="bi bi-stars"></i> Deal Score {{ $coupon->dealScore() }} — {{ $coupon->dealScoreLabel() }}</span>
        </p>
    </div>
    <div class="d-flex gap-2 flex-wrap align-items-center">
        <form action="{{ route('coupons.favorite', $coupon->_id) }}" method="POST">
            @csrf
            <button type="submit" class="dco-btn dco-btn-outline">
                <i class="bi bi-wallet2{{ $coupon->isFavorite() ? '-fill text-warning' : '' }}"></i>
                {{ $coupon->isFavorite() ? 'Pinned' : 'Pin to Wallet' }}
            </button>
        </form>
        <form action="{{ route('coupons.used', $coupon->_id) }}" method="POST">
            @csrf
            <button type="submit" class="dco-btn dco-btn-outline">
                <i class="bi bi-bag-check{{ $coupon->isUsed() ? '-fill' : '' }}"></i>
                {{ $coupon->isUsed() ? 'Mark Unused' : 'Mark Used' }}
            </button>
        </form>
        <a href="{{ route('coupons.edit', $coupon->_id) }}" class="dco-btn dco-btn-primary"><i class="bi bi-pencil"></i> Edit</a>
        <form action="{{ route('coupons.destroy', $coupon->_id) }}" method="POST" onsubmit="return confirm('Delete this coupon permanently?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="dco-btn dco-btn-danger"><i class="bi bi-trash"></i></button>
        </form>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="dco-detail-hero mb-0">
            <div class="dco-detail-image" style="background:{{ $meta['gradient'] }};">
                @if($coupon->image)
                    <img src="{{ asset('storage/'.$coupon->image) }}" alt="{{ $coupon->title }}">
                @else
                    <i class="bi {{ $meta['icon'] }} text-white" style="font-size:4rem;"></i>
                @endif
            </div>
            <div class="dco-detail-content">
                <div class="d-flex flex-wrap gap-2 mb-3 align-items-center">
                    @include('components.deal-score', ['coupon' => $coupon])
                    @if($coupon->status === 'expired')
                        <span class="dco-badge dco-badge-expired"><i class="bi bi-x-circle"></i> Expired</span>
                    @elseif($coupon->isUsed())
                        <span class="dco-badge" style="background:rgba(100,116,139,0.2);color:#64748b;"><i class="bi bi-bag-check"></i> Used</span>
                    @elseif($coupon->isExpiringSoon())
                        <span class="dco-badge dco-badge-warning"><i class="bi bi-clock"></i> {{ $days }} days left</span>
                    @else
                        <span class="dco-badge dco-badge-active"><i class="bi bi-check-circle"></i> Active</span>
                    @endif
                    <span class="dco-badge" style="background:{{ $meta['color'] }}22;color:{{ $meta['color'] }};">{{ (int) $coupon->discount_percentage }}% OFF</span>
                </div>

                <div class="mb-4">
                    <label class="dco-label">Coupon Code</label>
                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <div class="dco-coupon-code fs-5 px-3 py-2">{{ $coupon->code }}</div>
                        <button type="button" class="dco-btn dco-btn-primary dco-btn-sm" data-copy-code="{{ $coupon->code }}">
                            <i class="bi bi-clipboard"></i> Copy Code
                        </button>
                    </div>
                </div>

                @if($coupon->estimatedSavings() > 0)
                    <div class="mb-4 p-3 rounded" style="background:var(--dco-accent-soft);">
                        <label class="dco-label mb-1">Potential Savings</label>
                        <p class="mb-0 fs-4 fw-bold" style="color:var(--dco-teal);">${{ number_format($coupon->estimatedSavings(), 2) }}</p>
                        <small class="text-muted">Based on ${{ number_format($coupon->estimated_value, 2) }} cart × {{ (int) $coupon->discount_percentage }}% off</small>
                    </div>
                @endif

                <div class="row g-3 mb-4">
                    <div class="col-sm-6">
                        <label class="dco-label">Expiry Date</label>
                        <p class="mb-0 fw-semibold">{{ $coupon->expiry_date?->format('F j, Y') }}</p>
                    </div>
                    <div class="col-sm-6">
                        <label class="dco-label">Added On</label>
                        <p class="mb-0 fw-semibold">{{ $coupon->created_at?->format('F j, Y') }}</p>
                    </div>
                </div>

                @if($coupon->description)
                    <div>
                        <label class="dco-label">Description</label>
                        <p class="mb-0" style="line-height:1.7;color:var(--dco-muted);">{{ $coupon->description }}</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="dco-panel">
            <div class="dco-panel-header">
                <h2 class="dco-panel-title"><i class="bi bi-qr-code"></i> Scan at Checkout</h2>
            </div>
            <div class="dco-panel-body">
                <div class="dco-qr-block">
                    <img src="{{ $coupon->qrCodeUrl() }}" alt="QR code" width="160" height="160">
                    <p class="text-muted mt-2 mb-0" style="font-size:0.8rem;">Show this QR at the store register</p>
                </div>
            </div>
        </div>
        <div class="dco-panel mt-4">
            <div class="dco-panel-header"><h2 class="dco-panel-title">Quick Actions</h2></div>
            <div class="dco-panel-body d-grid gap-2">
                <button type="button" class="dco-btn dco-btn-primary" data-copy-code="{{ $coupon->code }}">
                    <i class="bi bi-clipboard-check"></i> Copy & Go
                </button>
                <a href="{{ route('insights.index') }}" class="dco-btn dco-btn-outline justify-content-center">
                    <i class="bi bi-graph-up-arrow"></i> Smart Insights
                </a>
            </div>
        </div>
    </div>
</div>

<a href="{{ route('coupons.index') }}" class="dco-btn dco-btn-outline mt-3"><i class="bi bi-arrow-left"></i> Back to coupons</a>
@endsection

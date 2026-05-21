@extends('layouts.app')

@section('title', 'Dashboard')

@section('breadcrumb')
<span class="active">Dashboard</span>
@endsection

@section('content')
<div class="dco-page-header">
    <div>
        <h1 class="dco-page-title">Good {{ now()->hour < 12 ? 'morning' : (now()->hour < 17 ? 'afternoon' : 'evening') }}, {{ explode(' ', auth()->user()->name)[0] }}</h1>
        <p class="dco-page-sub">Your Smart Savings Vault — powered by Deal Score™</p>
    </div>
    <a href="{{ route('coupons.create') }}" class="dco-btn dco-btn-primary">
        <i class="bi bi-plus-lg"></i> Add Coupon
    </a>
</div>

{{-- USP: Savings Vault --}}
<div class="dco-vault-hero">
    <div style="position:relative;z-index:1;">
        <div class="dco-vault-label"><i class="bi bi-safe2-fill"></i> Savings Vault — Total Potential</div>
        <div class="dco-vault-amount">₹<span data-count-up="{{ number_format($totalSavings, 2, '.', '') }}">0</span></div>
        <p class="mb-0 opacity-75" style="font-size:0.9rem;">Estimated savings from active coupons with cart values set</p>
        <div class="dco-vault-meta">
            <span><i class="bi bi-stars"></i> Avg Deal Score: <strong>{{ $avgDealScore }}</strong></span>
            <span><i class="bi bi-wallet2"></i> Wallet pins: <strong>{{ $favoritesCount }}</strong></span>
            <span><i class="bi bi-check2-circle"></i> Used: <strong>{{ $usedCount }}</strong></span>
            <a href="{{ route('insights.index') }}" style="color:#a5f3fc;text-decoration:none;font-weight:600;">
                <i class="bi bi-graph-up-arrow"></i> Smart Insights →
            </a>
        </div>
    </div>
</div>

@if($bestPick)
<a href="{{ route('coupons.show', $bestPick->_id) }}" class="dco-best-pick">
    @include('components.deal-score', ['coupon' => $bestPick])
    <div>
        <span class="dco-best-pick-badge"><i class="bi bi-fire"></i> Best Pick Today</span>
        <h3 class="mb-1" style="font-family:var(--dco-display);font-size:1.15rem;">{{ $bestPick->title }}</h3>
        <p class="mb-0 text-muted" style="font-size:0.85rem;">{{ $bestPick->brand }} · {{ $bestPick->dealScoreLabel() }} · {{ $bestPick->daysRemaining() }}d left</p>
        @if($bestPick->estimatedSavings() > 0)
            <p class="mb-0 mt-1" style="font-size:0.8rem;color:var(--dco-teal);font-weight:600;">Save ~₹{{ number_format($bestPick->estimatedSavings(), 2) }}</p>
        @endif
    </div>
    <i class="bi bi-chevron-right fs-4 text-muted"></i>
</a>
@endif

<div class="dco-stat-grid">
    <a href="{{ route('coupons.index') }}" class="dco-stat-card stat-total">
        <div class="dco-stat-icon" style="background:var(--dco-accent-soft);color:var(--dco-accent);"><i class="bi bi-ticket-perforated-fill"></i></div>
        <div class="dco-stat-value">{{ $total }}</div>
        <div class="dco-stat-label">Total Coupons</div>
    </a>
    <a href="{{ route('coupons.index') }}" class="dco-stat-card stat-active">
        <div class="dco-stat-icon" style="background:rgba(34,197,94,0.15);color:#16a34a;"><i class="bi bi-lightning-charge-fill"></i></div>
        <div class="dco-stat-value">{{ $active }}</div>
        <div class="dco-stat-label">Active Coupons</div>
    </a>
    <a href="{{ route('coupons.expired') }}" class="dco-stat-card stat-expired">
        <div class="dco-stat-icon" style="background:rgba(239,68,68,0.15);color:#dc2626;"><i class="bi bi-hourglass-split"></i></div>
        <div class="dco-stat-value">{{ $expired }}</div>
        <div class="dco-stat-label">Expired Coupons</div>
    </a>
    <a href="{{ route('coupons.wallet') }}" class="dco-stat-card stat-warning">
        <div class="dco-stat-icon" style="background:rgba(245,158,11,0.15);color:#d97706;"><i class="bi bi-wallet2"></i></div>
        <div class="dco-stat-value">{{ $favoritesCount }}</div>
        <div class="dco-stat-label">Wallet Pins</div>
    </a>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        @if($expiryTimeline->isNotEmpty())
        <div class="dco-panel">
            <div class="dco-panel-header">
                <h2 class="dco-panel-title"><i class="bi bi-calendar-range"></i> Expiry Timeline</h2>
            </div>
            <div class="dco-panel-body">
                <div class="dco-timeline">
                    @foreach($expiryTimeline as $item)
                        @php
                            $d = $item->daysRemaining();
                            $urgency = $d <= 3 ? 'urgent' : ($d <= 7 ? 'soon' : '');
                        @endphp
                        <a href="{{ route('coupons.show', $item->_id) }}" class="dco-timeline-item {{ $urgency }} text-decoration-none" style="color:inherit;">
                            <div class="dco-timeline-dot"></div>
                            <div class="dco-timeline-date">{{ $item->expiry_date?->format('M d') }}</div>
                            <div class="dco-timeline-title">{{ $item->title }}</div>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
        @endif

        <div class="dco-panel">
            <div class="dco-panel-header">
                <h2 class="dco-panel-title">Browse by Category</h2>
                <a href="{{ route('coupons.index') }}" class="dco-btn dco-btn-outline dco-btn-sm">View all</a>
            </div>
            <div class="dco-panel-body">
                <div class="dco-category-grid">
                    @foreach($categoryConfig as $name => $meta)
                        @php $count = $categoryStats[$name] ?? 0; @endphp
                        <a href="{{ route('coupons.index', ['category' => $name]) }}" class="dco-category-card">
                            <div class="dco-category-icon" style="background:{{ $meta['gradient'] }};">
                                <i class="bi {{ $meta['icon'] }}"></i>
                            </div>
                            <div class="dco-category-name">{{ $name }}</div>
                            <div class="dco-category-count">{{ $count }} coupon{{ $count !== 1 ? 's' : '' }}</div>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="dco-panel">
            <div class="dco-panel-header">
                <h2 class="dco-panel-title"><i class="bi bi-wallet2"></i> Flip Wallet — Tap to Reveal Code</h2>
            </div>
            <div class="dco-panel-body">
                @if($recent->isEmpty())
                    @include('components.empty-state', [
                        'icon' => 'bi-inbox',
                        'title' => 'No coupons yet',
                        'message' => 'Add your first coupon to unlock flip cards & savings tracking.',
                        'actionUrl' => route('coupons.create'),
                        'actionLabel' => 'Add Coupon',
                    ])
                @else
                    <div class="row g-3">
                        @foreach($recent as $coupon)
                            <div class="col-md-6 col-xl-4">
                                @include('components.flip-coupon-card', ['coupon' => $coupon])
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        @if($savingsByCategory->isNotEmpty() && $savingsByCategory->max() > 0)
        <div class="dco-panel mb-4">
            <div class="dco-panel-header"><h2 class="dco-panel-title">Savings by Category</h2></div>
            <div class="dco-panel-body">
                @php $maxSave = $savingsByCategory->max() ?: 1; @endphp
                <div class="dco-savings-bars">
                    @foreach($savingsByCategory->take(5) as $cat => $amount)
                        <div class="dco-savings-bar-row">
                            <span class="dco-savings-bar-label">{{ $cat }}</span>
                            <div class="dco-savings-bar-track">
                                <div class="dco-savings-bar-fill" style="width:{{ ($amount / $maxSave) * 100 }}%;"></div>
                            </div>
                            <span style="font-weight:600;min-width:48px;">₹{{ number_format($amount, 0) }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif

        <div class="dco-panel">
            <div class="dco-panel-header">
                <h2 class="dco-panel-title"><i class="bi bi-alarm text-warning"></i> Expiry Warnings</h2>
            </div>
            <div class="dco-panel-body p-0">
                @if($expiringCoupons->isEmpty())
                    <div class="p-4 text-center text-muted" style="font-size:0.875rem;">
                        <i class="bi bi-shield-check d-block mb-2" style="font-size:1.5rem;color:#22c55e;"></i>
                        No coupons expiring soon. You're all set!
                    </div>
                @else
                    <ul class="list-unstyled mb-0">
                        @foreach($expiringCoupons as $coupon)
                            <li>
                                <a href="{{ route('coupons.show', $coupon->_id) }}" class="d-flex align-items-center gap-3 p-3 text-decoration-none border-bottom" style="color:inherit;">
                                    @include('components.deal-score', ['coupon' => $coupon])
                                    <div class="flex-grow-1 min-w-0">
                                        <div class="fw-semibold text-truncate" style="font-size:0.875rem;">{{ $coupon->title }}</div>
                                        <small class="text-muted">{{ $coupon->daysRemaining() }} days · Score {{ $coupon->dealScore() }}</small>
                                    </div>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

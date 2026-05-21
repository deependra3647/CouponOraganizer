@extends('layouts.app')

@section('title', 'Smart Insights')

@section('breadcrumb')
<a href="{{ route('dashboard') }}">Dashboard</a>
<span>/</span>
<span class="active">Smart Insights</span>
@endsection

@section('content')
<div class="dco-page-header">
    <div>
        <h1 class="dco-page-title"><i class="bi bi-graph-up-arrow"></i> Smart Insights</h1>
        <p class="dco-page-sub">Deal Score™ leaderboard, savings analytics, and category breakdown.</p>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="dco-stat-card stat-active">
            <div class="dco-stat-icon" style="background:rgba(13,148,136,0.15);color:var(--dco-teal);"><i class="bi bi-piggy-bank-fill"></i></div>
            <div class="dco-stat-value">₹{{ number_format($potentialSavings, 0) }}</div>
            <div class="dco-stat-label">Potential Savings</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="dco-stat-card stat-total">
            <div class="dco-stat-icon" style="background:var(--dco-accent-soft);color:var(--dco-accent);"><i class="bi bi-bag-check-fill"></i></div>
            <div class="dco-stat-value">₹{{ number_format($totalSaved, 0) }}</div>
            <div class="dco-stat-label">Recorded from Used Coupons</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="dco-stat-card stat-warning">
            <div class="dco-stat-icon" style="background:rgba(245,158,11,0.15);color:#d97706;"><i class="bi bi-trophy-fill"></i></div>
            <div class="dco-stat-value">{{ $leaderboard->count() }}</div>
            <div class="dco-stat-label">Ranked Active Deals</div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="dco-panel">
            <div class="dco-panel-header">
                <h2 class="dco-panel-title"><i class="bi bi-trophy"></i> Deal Score™ Leaderboard</h2>
            </div>
            <div class="dco-panel-body p-0">
                @if($leaderboard->isEmpty())
                    <div class="p-4 text-center text-muted">Add active coupons to see rankings.</div>
                @else
                    @foreach($leaderboard as $i => $coupon)
                        <a href="{{ route('coupons.show', $coupon->_id) }}" class="dco-leader-row px-3">
                            <span class="dco-leader-rank {{ $i === 0 ? 'gold' : '' }}">{{ $i + 1 }}</span>
                            @include('components.deal-score', ['coupon' => $coupon])
                            <div class="flex-grow-1 min-w-0">
                                <div class="fw-semibold text-truncate">{{ $coupon->title }}</div>
                                <small class="text-muted">{{ $coupon->brand }} · {{ $coupon->dealScoreLabel() }}</small>
                            </div>
                            <span class="dco-badge dco-badge-active">{{ (int) $coupon->discount_percentage }}%</span>
                        </a>
                    @endforeach
                @endif
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="dco-panel">
            <div class="dco-panel-header"><h2 class="dco-panel-title">Category Intelligence</h2></div>
            <div class="dco-panel-body">
                @if($categoryBreakdown->isEmpty())
                    <p class="text-muted mb-0">No category data yet.</p>
                @else
                    @php $maxSave = $categoryBreakdown->max('savings') ?: 1; @endphp
                    <div class="dco-savings-bars">
                        @foreach($categoryBreakdown as $cat => $data)
                            <div class="dco-savings-bar-row">
                                <span class="dco-savings-bar-label">{{ $cat }}</span>
                                <div class="dco-savings-bar-track">
                                    <div class="dco-savings-bar-fill" style="width:{{ ($data['savings'] / $maxSave) * 100 }}%;"></div>
                                </div>
                                <span style="font-size:0.75rem;font-weight:600;">{{ $data['avg_score'] }} pts</span>
                            </div>
                            <small class="text-muted d-block mb-2" style="margin-top:-0.35rem;margin-left:98px;">{{ $data['count'] }} coupons · ₹{{ number_format($data['savings'], 0) }} savings</small>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

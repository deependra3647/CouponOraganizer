@extends('layouts.app')

@section('title', 'All Coupons')

@section('breadcrumb')
<a href="{{ route('dashboard') }}">Dashboard</a>
<span>/</span>
<span class="active">Coupons</span>
@endsection

@section('content')
<div class="dco-page-header">
    <div>
        <h1 class="dco-page-title">Coupon Library</h1>
        <p class="dco-page-sub">Search, filter, and manage your entire collection.</p>
    </div>
    <a href="{{ route('coupons.create') }}" class="dco-btn dco-btn-primary"><i class="bi bi-plus-lg"></i> Add Coupon</a>
</div>

<form method="GET" action="{{ route('coupons.index') }}" class="dco-filters">
    <input type="search" name="search" class="dco-input" style="max-width:220px;" placeholder="Search..." value="{{ $filters['search'] ?? '' }}">
    <select name="category" class="dco-select" style="max-width:160px;">
        <option value="all">All categories</option>
        @foreach($categories as $cat)
            <option value="{{ $cat }}" @selected(($filters['category'] ?? '') === $cat)>{{ $cat }}</option>
        @endforeach
    </select>
    <select name="sort" class="dco-select" style="max-width:160px;">
        <option value="expiry_date" @selected(($filters['sort'] ?? '') === 'expiry_date')>Sort: Expiry</option>
        <option value="created_at" @selected(($filters['sort'] ?? '') === 'created_at')>Sort: Created</option>
        <option value="title" @selected(($filters['sort'] ?? '') === 'title')>Sort: Title</option>
        <option value="discount_percentage" @selected(($filters['sort'] ?? '') === 'discount_percentage')>Sort: Discount</option>
    </select>
    <select name="direction" class="dco-select" style="max-width:120px;">
        <option value="asc" @selected(($filters['direction'] ?? 'asc') === 'asc')>Ascending</option>
        <option value="desc" @selected(($filters['direction'] ?? '') === 'desc')>Descending</option>
    </select>
    <button type="submit" class="dco-btn dco-btn-primary dco-btn-sm"><i class="bi bi-funnel"></i> Apply</button>
    <a href="{{ route('coupons.index') }}" class="dco-btn dco-btn-outline dco-btn-sm">Reset</a>
</form>

@if($coupons->isEmpty())
    @include('components.empty-state', [
        'icon' => 'bi-ticket-perforated',
        'title' => 'No coupons found',
        'message' => 'Try adjusting filters or add a new coupon to your vault.',
        'actionUrl' => route('coupons.create'),
        'actionLabel' => 'Add Coupon',
    ])
@else
    <div class="dco-panel mb-0">
        <div class="dco-table-wrap d-none d-lg-block">
            <table class="dco-table">
                <thead>
                    <tr>
                        <th>Coupon</th>
                        <th>Code</th>
                        <th>Category</th>
                        <th>Discount</th>
                        <th>Expiry</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($coupons as $coupon)
                        @php $meta = $coupon->categoryMeta(); @endphp
                        <tr>
                            <td>
                                <a href="{{ route('coupons.show', $coupon->_id) }}" class="fw-semibold text-decoration-none" style="color:var(--dco-text);">{{ $coupon->title }}</a>
                                <div class="text-muted" style="font-size:0.75rem;">{{ $coupon->brand }}</div>
                            </td>
                            <td><code>{{ $coupon->code }}</code></td>
                            <td><span class="dco-badge" style="background:{{ $meta['color'] }}22;color:{{ $meta['color'] }};">{{ $coupon->category }}</span></td>
                            <td>{{ (int) $coupon->discount_percentage }}%</td>
                            <td>{{ $coupon->expiry_date?->format('M d, Y') }}</td>
                            <td>
                                @if($coupon->status === 'expired')
                                    <span class="dco-badge dco-badge-expired">Expired</span>
                                @elseif($coupon->isExpiringSoon())
                                    <span class="dco-badge dco-badge-warning">{{ $coupon->daysRemaining() }}d left</span>
                                @else
                                    <span class="dco-badge dco-badge-active">Active</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('coupons.edit', $coupon->_id) }}" class="dco-btn dco-btn-outline dco-btn-sm" data-tooltip="Edit"><i class="bi bi-pencil"></i></a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="dco-panel-body d-lg-none">
            <div class="dco-coupon-grid">
                @foreach($coupons as $coupon)
                    @include('components.coupon-card', ['coupon' => $coupon])
                @endforeach
            </div>
        </div>
    </div>

    <div class="dco-pagination">
        {{ $coupons->links('pagination.dco') }}
    </div>
@endif
@endsection

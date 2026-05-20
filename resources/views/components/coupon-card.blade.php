@php
    $meta = $coupon->categoryMeta();
    $days = $coupon->daysRemaining();
@endphp
<a href="{{ route('coupons.show', $coupon->_id) }}" class="dco-coupon-card">
    <div class="dco-coupon-visual" style="background: {{ $meta['gradient'] ?? 'linear-gradient(135deg, #5b4dff, #0d9488)' }};">
        @if($coupon->image)
            <img src="{{ asset('storage/'.$coupon->image) }}" alt="{{ $coupon->title }}">
        @else
            <i class="bi {{ $meta['icon'] ?? 'bi-tag-fill' }} text-white" style="font-size:2.5rem;opacity:0.9;"></i>
        @endif
        <span class="dco-coupon-discount">{{ (int) $coupon->discount_percentage }}% OFF</span>
    </div>
    <div class="dco-coupon-body">
        <span class="dco-coupon-brand">{{ $coupon->brand }}</span>
        @if($coupon->status === 'active' && !$coupon->isUsed())
            <span class="dco-score-pill mb-1"><i class="bi bi-stars"></i> {{ $coupon->dealScore() }} {{ $coupon->dealScoreLabel() }}</span>
        @endif
        <h3 class="dco-coupon-title">{{ $coupon->title }}</h3>
        <div class="dco-coupon-meta">
            <span class="dco-coupon-code">{{ $coupon->code }}</span>
            @if($coupon->status === 'expired')
                <span class="dco-badge dco-badge-expired"><i class="bi bi-x-circle"></i> Expired</span>
            @elseif($coupon->isExpiringSoon())
                <span class="dco-badge dco-badge-warning"><i class="bi bi-clock"></i> {{ $days }}d left</span>
            @else
                <span class="dco-badge dco-badge-active"><i class="bi bi-check-circle"></i> {{ $days }}d left</span>
            @endif
        </div>
    </div>
</a>

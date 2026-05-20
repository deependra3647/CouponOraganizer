@php
    $meta = $coupon->categoryMeta();
    $days = $coupon->daysRemaining();
    $score = $coupon->dealScore();
@endphp
<div class="dco-flip-wrap">
    <div class="dco-flip-card" tabindex="0" role="button" aria-label="Flip to reveal code">
        <div class="dco-flip-face dco-flip-front">
            <div class="dco-coupon-card h-100 border-0 shadow-none" style="pointer-events:none;">
                <div class="dco-coupon-visual" style="background:{{ $meta['gradient'] }};height:130px;">
                    @if($coupon->image)
                        <img src="{{ asset('storage/'.$coupon->image) }}" alt="">
                    @else
                        <i class="bi {{ $meta['icon'] }} text-white" style="font-size:2.2rem;"></i>
                    @endif
                    <span class="dco-coupon-discount">{{ (int) $coupon->discount_percentage }}% OFF</span>
                    @if($coupon->isFavorite())
                        <span style="position:absolute;top:8px;left:8px;color:#fbbf24;"><i class="bi bi-wallet2-fill"></i></span>
                    @endif
                </div>
                <div class="dco-coupon-body">
                    <span class="dco-score-pill"><i class="bi bi-stars"></i> {{ $score }} · {{ $coupon->dealScoreLabel() }}</span>
                    <span class="dco-coupon-brand d-block mt-1">{{ $coupon->brand }}</span>
                    <h3 class="dco-coupon-title">{{ $coupon->title }}</h3>
                    <small class="text-muted">Tap to reveal code</small>
                </div>
            </div>
            <span class="dco-flip-hint"><i class="bi bi-arrow-repeat"></i> Flip</span>
        </div>
        <div class="dco-flip-face dco-flip-back">
            <i class="bi bi-upc-scan" style="font-size:1.5rem;opacity:0.8;"></i>
            <p class="mb-0 mt-2" style="font-size:0.75rem;opacity:0.8;">Your code</p>
            <div class="dco-coupon-code" data-copy-code="{{ $coupon->code }}">{{ $coupon->code }}</div>
            <button type="button" class="dco-btn dco-btn-primary dco-btn-sm mt-2" data-copy-code="{{ $coupon->code }}">
                <i class="bi bi-clipboard"></i> Copy
            </button>
            <a href="{{ route('coupons.show', $coupon->_id) }}" class="dco-btn dco-btn-outline dco-btn-sm mt-2" style="color:#fff;border-color:rgba(255,255,255,0.4);">
                Details
            </a>
        </div>
    </div>
</div>

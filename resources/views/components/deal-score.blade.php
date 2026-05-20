@php
    $score = $coupon->dealScore();
    $ringClass = $score >= 85 ? 'score-hot' : ($score >= 65 ? 'score-great' : 'score-good');
@endphp
<div class="dco-score-ring {{ $ringClass }}" style="--score-pct: {{ $score }}%;" title="{{ $coupon->dealScoreLabel() }}">
    <span>{{ $score }}<br><small>Score</small></span>
</div>

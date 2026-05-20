<div class="dco-empty">
    <div class="dco-empty-icon"><i class="bi {{ $icon ?? 'bi-inbox' }}"></i></div>
    <h3>{{ $title ?? 'Nothing here yet' }}</h3>
    <p>{{ $message ?? 'Get started by adding your first item.' }}</p>
    @if(!empty($actionUrl))
        <a href="{{ $actionUrl }}" class="dco-btn dco-btn-primary">
            <i class="bi bi-plus-lg"></i> {{ $actionLabel ?? 'Get Started' }}
        </a>
    @endif
</div>

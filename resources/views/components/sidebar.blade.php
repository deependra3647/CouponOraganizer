@php
    $expiredCount = \App\Models\Coupon::where('user_id', (string) auth()->id())->where('status', 'expired')->count();
@endphp
<aside class="dco-sidebar" id="sidebar">
    <a href="{{ route('dashboard') }}" class="dco-brand">
        <div class="dco-brand-icon"><i class="bi bi-ticket-perforated-fill"></i></div>
        <div>
            <div class="dco-brand-text">Coupon Organizer</div>
            <div class="dco-brand-sub">Digital Savings Hub</div>
        </div>
    </a>

    <nav class="dco-nav">
        <div class="dco-nav-label">Main</div>
        <a href="{{ route('dashboard') }}" class="dco-nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid-1x2-fill"></i> Dashboard
        </a>
        <a href="{{ route('coupons.index') }}" class="dco-nav-link {{ request()->routeIs('coupons.index') ? 'active' : '' }}">
            <i class="bi bi-collection-fill"></i> All Coupons
        </a>
        <a href="{{ route('coupons.wallet') }}" class="dco-nav-link {{ request()->routeIs('coupons.wallet') ? 'active' : '' }}">
            <i class="bi bi-wallet2"></i> My Wallet
        </a>
        <a href="{{ route('insights.index') }}" class="dco-nav-link {{ request()->routeIs('insights.*') ? 'active' : '' }}">
            <i class="bi bi-graph-up-arrow"></i> Smart Insights
        </a>
        <a href="{{ route('coupons.create') }}" class="dco-nav-link {{ request()->routeIs('coupons.create') ? 'active' : '' }}">
            <i class="bi bi-plus-circle-fill"></i> Add Coupon
        </a>
        <a href="{{ route('coupons.expired') }}" class="dco-nav-link {{ request()->routeIs('coupons.expired') ? 'active' : '' }}">
            <i class="bi bi-hourglass-bottom"></i> Expired
            @if($expiredCount > 0)
                <span class="dco-nav-badge">{{ $expiredCount }}</span>
            @endif
        </a>

        <div class="dco-nav-label">Account</div>
        <a href="{{ route('profile.show') }}" class="dco-nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
            <i class="bi bi-person-fill"></i> Profile
        </a>
        <a href="{{ route('settings.index') }}" class="dco-nav-link {{ request()->routeIs('settings.*') ? 'active' : '' }}">
            <i class="bi bi-sliders"></i> Settings
        </a>
    </nav>

    <div class="dco-sidebar-footer">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="dco-nav-link w-100 border-0 bg-transparent text-start">
                <i class="bi bi-box-arrow-left"></i> Sign Out
            </button>
        </form>
    </div>
</aside>

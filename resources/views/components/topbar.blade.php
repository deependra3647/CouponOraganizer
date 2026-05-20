<header class="dco-topbar">
    <button type="button" class="dco-mobile-toggle" id="sidebarToggle" aria-label="Toggle menu">
        <i class="bi bi-list"></i>
    </button>

    <form action="{{ route('coupons.index') }}" method="GET" class="dco-search-wrap">
        <i class="bi bi-search"></i>
        <input type="search" name="search" class="dco-search" placeholder="Search coupons, brands, codes..."
               value="{{ request('search') }}" data-tooltip="Press Enter to search">
    </form>

    <div class="dco-topbar-actions">
        <button type="button" class="dco-icon-btn" id="themeToggle" data-tooltip="Toggle dark mode" aria-label="Toggle theme">
            <i class="bi bi-moon-stars-fill" id="themeIcon"></i>
        </button>

        <a href="{{ route('coupons.create') }}" class="dco-btn dco-btn-primary d-none d-md-inline-flex">
            <i class="bi bi-plus-lg"></i> New Coupon
        </a>

        <div class="dco-profile-dropdown" id="profileDropdown">
            <button type="button" class="dco-profile-btn" id="profileDropdownBtn">
                <div class="dco-avatar">
                    @if(auth()->user()->avatar)
                        <img src="{{ asset('storage/'.auth()->user()->avatar) }}" alt="">
                    @else
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    @endif
                </div>
                <span class="d-none d-md-inline" style="font-size:0.85rem;font-weight:600;">{{ auth()->user()->name }}</span>
                <i class="bi bi-chevron-down small text-muted"></i>
            </button>
            <div class="dco-dropdown-menu">
                <a href="{{ route('profile.show') }}" class="dco-dropdown-item"><i class="bi bi-person"></i> My Profile</a>
                <a href="{{ route('settings.index') }}" class="dco-dropdown-item"><i class="bi bi-gear"></i> Settings</a>
                <hr class="my-1 opacity-25">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="dco-dropdown-item text-danger"><i class="bi bi-box-arrow-left"></i> Logout</button>
                </form>
            </div>
        </div>
    </div>
</header>

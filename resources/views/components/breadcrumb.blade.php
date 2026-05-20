@hasSection('breadcrumb')
<nav class="dco-breadcrumb" aria-label="Breadcrumb">
    <a href="{{ route('dashboard') }}"><i class="bi bi-house-door"></i></a>
    <span>/</span>
    @yield('breadcrumb')
</nav>
@endif

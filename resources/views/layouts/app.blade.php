<!DOCTYPE html>
<html lang="en" data-theme="{{ auth()->user()->theme ?? 'light' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — Digital Coupon Organizer</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/dco.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body class="dco-body">
    <div class="dco-overlay" id="sidebarOverlay"></div>
    <div class="dco-app">
        @include('components.sidebar')

        <div class="dco-main">
            @include('components.topbar')

            <main class="dco-content">
                @include('components.alerts')
                @include('components.breadcrumb')

                @yield('content')
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <div class="dco-toast-container" id="toastContainer" aria-live="polite"></div>

    <script src="{{ asset('js/dco.js') }}"></script>
    @stack('scripts')
</body>
</html>

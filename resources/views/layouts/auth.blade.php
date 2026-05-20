<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') — Digital Coupon Organizer</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/dco.css') }}" rel="stylesheet">
</head>
<body class="dco-body">
    <div class="dco-auth-wrap">
        <div class="dco-auth-visual">
            <div style="position:relative;z-index:1;">
                <div class="dco-brand-icon mb-4"><i class="bi bi-ticket-perforated-fill text-white"></i></div>
                <h1>Digital Coupon Organizer</h1>
                <p class="opacity-75 mt-3" style="max-width:320px;line-height:1.6;">
                    Organize every deal in one premium workspace. Track expiry, categories, and savings effortlessly.
                </p>
                <ul class="list-unstyled mt-4 opacity-75" style="font-size:0.9rem;">
                    <li class="mb-2"><i class="bi bi-check-circle-fill me-2 text-success"></i> Smart expiry alerts</li>
                    <li class="mb-2"><i class="bi bi-check-circle-fill me-2 text-success"></i> Category insights</li>
                    <li><i class="bi bi-check-circle-fill me-2 text-success"></i> Secure session login</li>
                </ul>
            </div>
        </div>
        <div class="dco-auth-form-panel">
            @include('components.alerts')
            @yield('content')
        </div>
    </div>
</body>
</html>

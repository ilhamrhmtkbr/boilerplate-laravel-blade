<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', config('app.name', 'ERP System'))</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="{{ asset('assets/styles/style.css') }}">
    @stack('styles')
</head>
<body>

<div style="min-height:100dvh;display:flex;align-items:center;justify-content:center;
            background:var(--bg-color,#fff);padding:1rem;box-sizing:border-box;">
    <div style="width:100%;max-width:440px;display:grid;gap:1rem;">

        {{-- Brand --}}
        <div style="text-align:center;display:grid;gap:.5rem;">
            <img src="{{ asset('images/logo.svg') }}" alt="Logo"
                 style="width:48px;height:48px;margin:0 auto;"
                 onerror="this.style.display='none'">
            <h1 style="font-size:1.75rem;font-weight:bold;margin:0;">
                @yield('brand', config('app.name', 'ERP System'))
            </h1>
            <p style="font-size:.875rem;color:var(--link-color,#6b7280);margin:0;">
                @yield('subtitle', '')
            </p>
        </div>

        {{-- Card --}}
        <div style="background:var(--bg-color,#fff);border-radius:12px;
                    box-shadow:var(--box-shadow,0 1px 3px rgba(0,0,0,.08));
                    border:1px solid var(--border-color,#dee2e6);
                    padding:2rem;box-sizing:border-box;">
            @yield('card')
        </div>

        {{-- reCAPTCHA notice --}}
        <p style="font-size:.7rem;color:var(--link-color,#9ca3af);text-align:center;margin:0;">
            Protected by reCAPTCHA v3 &mdash;
            <a href="https://policies.google.com/privacy" target="_blank"
               style="color:var(--primary-color,#4f46e5);">Privacy</a>
            &amp;
            <a href="https://policies.google.com/terms" target="_blank"
               style="color:var(--primary-color,#4f46e5);">Terms</a>
        </p>
    </div>
</div>

@stack('scripts')
</body>
</html>

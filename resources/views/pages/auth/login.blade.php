@extends('auth.layout')

@section('title', 'Sign In — ' . config('app.name'))
@section('brand', config('app.name', 'ERP System'))
@section('subtitle', 'Sign in to your account')

@section('card')

@if($errors->any())
    <x-toast id="toast-error" variant="danger" message="{{ $errors->first() }}" :auto="true"/>
@endif
@if(session('success'))
    <x-toast id="toast-success" variant="success" message="{{ session('success') }}" :auto="true"/>
@endif

<form method="POST" action="{{ route('auth.login') }}" style="display:grid;gap:1rem;">
    @csrf

    <x-form-field name="email"    label="Email"    type="email"    :value="old('email')"
                  placeholder="you@company.com" :error="$errors->first('email')"/>

    <x-form-field name="password" label="Password" type="password"
                  placeholder="••••••••"        :error="$errors->first('password')"/>

    {{-- Remember + Forgot --}}
    <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:.5rem;">
        <x-toggle name="remember" label="Remember me" :checked="old('remember', false)"/>
        <a href="{{ route('auth.forgot-password') }}"
           style="font-size:.875rem;color:var(--primary-color,#4f46e5);">
            Forgot password?
        </a>
    </div>

    {{-- reCAPTCHA hidden input --}}
    <input type="hidden" name="recaptcha_token" id="recaptcha-token">

    <x-button type="submit" variant="primary" id="login-btn"
              style="width:100%;justify-content:center;">Sign In</x-button>

    {{-- Divider --}}
    <div style="display:flex;align-items:center;gap:1rem;">
        <div style="flex:1;height:1px;background:var(--border-color,#dee2e6);"></div>
        <span style="font-size:.75rem;color:var(--link-color,#9ca3af);">or continue with</span>
        <div style="flex:1;height:1px;background:var(--border-color,#dee2e6);"></div>
    </div>

    {{-- Google Sign-In Button (rendered by GSI SDK) --}}
    <div id="google-btn" style="width:100%;display:flex;justify-content:center;min-height:44px;"></div>

    <p style="text-align:center;font-size:.875rem;color:var(--link-color,#6b7280);margin:0;">
        Don't have an account?
        <a href="{{ route('auth.register') }}"
           style="color:var(--primary-color,#4f46e5);font-weight:600;">Sign Up</a>
    </p>
</form>

@endsection

@push('scripts')
<script>
// ── reCAPTCHA v3 ─────────────────────────────────────────────
(function() {
    var siteKey = '{{ env("RECAPTCHA_SITE_KEY", "") }}';
    if (!siteKey) return;
    var script = document.createElement('script');
    script.src = 'https://www.google.com/recaptcha/api.js?render=' + siteKey;
    script.onload = function() {
        grecaptcha.ready(function() {
            document.querySelector('form').addEventListener('submit', function(e) {
                e.preventDefault();
                var form = this;
                grecaptcha.execute(siteKey, { action: 'login' }).then(function(token) {
                    document.getElementById('recaptcha-token').value = token;
                    form.submit();
                });
            });
        });
    };
    document.head.appendChild(script);
})();

// ── Google One Tap ────────────────────────────────────────────
(function() {
    var clientId = '{{ env("GOOGLE_CLIENT_ID", "") }}';
    if (!clientId) return;
    var script = document.createElement('script');
    script.src = 'https://accounts.google.com/gsi/client';
    script.async = true;
    script.onload = function() {
        google.accounts.id.initialize({
            client_id: clientId,
            callback: function(resp) {
                var form = document.createElement('form');
                form.method = 'POST';
                form.action = '{{ route("auth.login.google") }}';
                var csrf   = document.createElement('input'); csrf.type='hidden'; csrf.name='_token';   csrf.value='{{ csrf_token() }}'; form.appendChild(csrf);
                var token  = document.createElement('input'); token.type='hidden'; token.name='id_token'; token.value=resp.credential; form.appendChild(token);
                document.body.appendChild(form); form.submit();
            },
            auto_select: false,
        });
        google.accounts.id.renderButton(document.getElementById('google-btn'), {
            theme: 'outline', size: 'large', width: '100%', text: 'signin_with',
        });
    };
    document.head.appendChild(script);
})();
</script>
@endpush

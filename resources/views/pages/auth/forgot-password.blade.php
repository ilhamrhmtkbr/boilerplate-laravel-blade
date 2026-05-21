@extends('auth.layout')

@section('title', 'Forgot Password — ' . config('app.name'))
@section('brand', config('app.name', 'ERP System'))
@section('subtitle', 'Reset your password')

@section('card')

@if($errors->any())
    <x-toast id="toast-error" variant="danger" message="{{ $errors->first() }}" :auto="true"/>
@endif
@if(session('status'))
    <x-toast id="toast-status" variant="success" message="{{ session('status') }}" :auto="true"/>
@endif

@if(session('status'))
    {{-- Success state --}}
    <div style="text-align:center;display:grid;gap:1rem;padding:1rem 0;">
        <div style="font-size:2rem;">📧</div>
        <p style="font-weight:600;margin:0;">Check your inbox!</p>
        <p style="font-size:.875rem;color:var(--link-color,#6b7280);margin:0;">
            We sent a reset link to <strong>{{ old('email') }}</strong>.
        </p>
        <a href="{{ route('login') }}"
           style="font-size:.875rem;color:var(--primary-color,#4f46e5);">
            Back to Sign In
        </a>
    </div>
@else
    <p style="font-size:.875rem;color:var(--link-color,#6b7280);margin:0 0 1rem;">
        Enter your registered email and we'll send a reset link.
    </p>

    <form method="POST" action="{{ route('auth.forgot-password') }}" style="display:grid;gap:1rem;">
        @csrf

        <x-form-field name="email" label="Email" type="email" :value="old('email')"
                      placeholder="you@company.com" :error="$errors->first('email')"/>

        <input type="hidden" name="recaptcha_token" id="recaptcha-token">

        <x-button type="submit" variant="primary"
                  style="width:100%;justify-content:center;">Send Reset Link</x-button>

        <p style="text-align:center;font-size:.875rem;color:var(--link-color,#6b7280);margin:0;">
            Remember your password?
            <a href="{{ route('login') }}"
               style="color:var(--primary-color,#4f46e5);font-weight:600;">Sign In</a>
        </p>
    </form>
@endif

@endsection

@push('scripts')
<script>
(function() {
    var siteKey = '{{ env("RECAPTCHA_SITE_KEY", "") }}';
    if (!siteKey) return;
    var script = document.createElement('script');
    script.src = 'https://www.google.com/recaptcha/api.js?render=' + siteKey;
    script.onload = function() {
        grecaptcha.ready(function() {
            var f = document.querySelector('form');
            if (!f) return;
            f.addEventListener('submit', function(e) {
                e.preventDefault();
                var form = this;
                grecaptcha.execute(siteKey, { action: 'forgot_password' }).then(function(token) {
                    document.getElementById('recaptcha-token').value = token;
                    form.submit();
                });
            });
        });
    };
    document.head.appendChild(script);
})();
</script>
@endpush

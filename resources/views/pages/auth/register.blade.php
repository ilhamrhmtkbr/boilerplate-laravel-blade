@extends('auth.layout')

@section('title', 'Register — ' . config('app.name'))
@section('brand', config('app.name', 'ERP System'))
@section('subtitle', 'Create your account')

@section('card')

@if($errors->any())
    <x-toast id="toast-error" variant="danger" message="{{ $errors->first() }}" :auto="true"/>
@endif

<form method="POST" action="{{ route('auth.register') }}" style="display:grid;gap:1rem;">
    @csrf

    <x-form-field name="name"     label="Full Name" :value="old('name')"
                  placeholder="John Doe"            :error="$errors->first('name')"/>

    <x-form-field name="email"    label="Email"     type="email" :value="old('email')"
                  placeholder="you@company.com"     :error="$errors->first('email')"/>

    <x-form-field name="password" label="Password"  type="password"
                  placeholder="Min. 8 characters"   :error="$errors->first('password')"/>

    <x-form-field name="password_confirmation" label="Confirm Password" type="password"
                  placeholder="Re-enter password"   :error="$errors->first('password_confirmation')"/>

    <input type="hidden" name="recaptcha_token" id="recaptcha-token">

    <x-button type="submit" variant="primary"
              style="width:100%;justify-content:center;">Create Account</x-button>

    <p style="text-align:center;font-size:.875rem;color:var(--link-color,#6b7280);margin:0;">
        Already have an account?
        <a href="{{ route('login') }}"
           style="color:var(--primary-color,#4f46e5);font-weight:600;">Sign In</a>
    </p>
</form>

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
            document.querySelector('form').addEventListener('submit', function(e) {
                e.preventDefault();
                var form = this;
                grecaptcha.execute(siteKey, { action: 'register' }).then(function(token) {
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

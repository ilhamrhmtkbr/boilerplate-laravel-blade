@extends('auth.layout')

@section('title', 'Reset Password — ' . config('app.name'))
@section('brand', config('app.name', 'ERP System'))
@section('subtitle', 'Set your new password')

@section('card')

@if($errors->any())
    <x-toast id="toast-error" variant="danger" message="{{ $errors->first() }}" :auto="true"/>
@endif

<form method="POST" action="{{ route('auth.reset-password') }}" style="display:grid;gap:1rem;">
    @csrf

    <input type="hidden" name="token" value="{{ $token }}">

    <x-form-field name="email"    label="Email"         type="email"
                  :value="old('email', $email)"
                  :error="$errors->first('email')"/>

    <x-form-field name="password" label="New Password"  type="password"
                  placeholder="Min. 8 characters"
                  :error="$errors->first('password')"/>

    <x-form-field name="password_confirmation" label="Confirm New Password" type="password"
                  placeholder="Re-enter new password"
                  :error="$errors->first('password_confirmation')"/>

    <input type="hidden" name="recaptcha_token" id="recaptcha-token">

    <x-button type="submit" variant="primary"
              style="width:100%;justify-content:center;">Reset Password</x-button>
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
                grecaptcha.execute(siteKey, { action: 'reset_password' }).then(function(token) {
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

@extends('pages.auth.layout')

@section('title', 'Sign In — '.config('app.name'))
@section('subtitle', 'Sign in to your account')

@section('card')
<form method="POST" action="{{ route('login.store') }}" data-recaptcha="login" style="display:grid;gap:1rem;">
    @csrf

    <x-form-field name="email" label="Email" type="email" :value="old('email')"
                  placeholder="you@company.com" :error="$errors->first('email')"/>
    <x-form-field name="password" label="Password" type="password"
                  placeholder="••••••••" :error="$errors->first('password')"/>

    <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:.5rem;">
        <x-toggle name="remember" label="Remember me" :checked="(bool) old('remember')"/>
        <a href="{{ route('password.request') }}" style="font-size:.875rem;">Forgot password?</a>
    </div>

    <input type="hidden" name="recaptcha_token">

    <div style="display:grid;">
        <x-button type="submit" variant="primary">Sign In</x-button>
    </div>

    <p style="text-align:center;font-size:.875rem;margin:0;">
        Don't have an account? <a href="{{ route('register') }}" style="font-weight:600;">Sign Up</a>
    </p>
</form>

@if (config('ddd.google.client_id'))
    <p style="text-align:center;font-size:.75rem;color:var(--link-color,#9ca3af);">or continue with</p>
    <div id="google-btn" style="display:flex;justify-content:center;min-height:44px;"></div>

    <form id="google-form" method="POST" action="{{ route('login.google') }}" data-recaptcha="login_google">
        @csrf
        <input type="hidden" name="id_token">
        <input type="hidden" name="recaptcha_token">
    </form>

    @push('scripts')
    <script src="https://accounts.google.com/gsi/client"></script>
    <script>
        google.accounts.id.initialize({
            client_id: @json(config('ddd.google.client_id')),
            callback: function (response) {
                const form = document.getElementById('google-form');
                form.querySelector('[name=id_token]').value = response.credential;
                window.submitWithRecaptcha ? window.submitWithRecaptcha(form) : form.submit();
            },
        });
        google.accounts.id.renderButton(document.getElementById('google-btn'), {
            theme: 'outline', size: 'large', width: 320, text: 'signin_with',
        });
    </script>
    @endpush
@endif

@include('pages.auth.recaptcha')
@endsection

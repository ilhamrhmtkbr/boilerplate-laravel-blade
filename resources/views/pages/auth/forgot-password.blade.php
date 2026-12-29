@extends('pages.auth.layout')

@section('title', 'Forgot Password — '.config('app.name'))
@section('subtitle', 'Reset your password')

@section('card')
@if (session('status'))
    <div style="text-align:center;display:grid;gap:1rem;">
        <p style="font-weight:600;margin:0;">Check your inbox</p>
        <p style="font-size:.875rem;margin:0;">{{ session('status') }}</p>
        <a href="{{ route('login') }}" style="font-size:.875rem;">Back to Sign In</a>
    </div>
@else
    <form method="POST" action="{{ route('password.email') }}" data-recaptcha="forgot_password" style="display:grid;gap:1rem;">
        @csrf

        <x-form-field name="email" label="Email" type="email" :value="old('email')"
                      placeholder="you@company.com" :error="$errors->first('email')"/>

        <input type="hidden" name="recaptcha_token">

        <div style="display:grid;">
            <x-button type="submit" variant="primary">Send Reset Link</x-button>
        </div>

        <p style="text-align:center;font-size:.875rem;margin:0;">
            Remember your password? <a href="{{ route('login') }}" style="font-weight:600;">Sign In</a>
        </p>
    </form>

    @include('pages.auth.recaptcha')
@endif
@endsection

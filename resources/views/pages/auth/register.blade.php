@extends('pages.auth.layout')

@section('title', 'Register — '.config('app.name'))
@section('subtitle', 'Create your account')

@section('card')
<form method="POST" action="{{ route('register.store') }}" data-recaptcha="register" style="display:grid;gap:1rem;">
    @csrf

    <x-form-field name="name" label="Full Name" :value="old('name')"
                  placeholder="John Doe" :error="$errors->first('name')"/>
    <x-form-field name="email" label="Email" type="email" :value="old('email')"
                  placeholder="you@company.com" :error="$errors->first('email')"/>
    <x-form-field name="password" label="Password" type="password"
                  placeholder="Min. 8 characters" :error="$errors->first('password')"/>
    <x-form-field name="password_confirmation" label="Confirm Password" type="password"
                  placeholder="Re-enter password" :error="$errors->first('password_confirmation')"/>

    <input type="hidden" name="recaptcha_token">

    <div style="display:grid;">
        <x-button type="submit" variant="primary">Create Account</x-button>
    </div>

    <p style="text-align:center;font-size:.875rem;margin:0;">
        Already have an account? <a href="{{ route('login') }}" style="font-weight:600;">Sign In</a>
    </p>
</form>

@include('pages.auth.recaptcha')
@endsection

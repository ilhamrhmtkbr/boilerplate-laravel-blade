@extends('pages.auth.layout')

@section('title', 'Reset Password — '.config('app.name'))
@section('subtitle', 'Set your new password')

@section('card')
<form method="POST" action="{{ route('password.update') }}" data-recaptcha="reset_password" style="display:grid;gap:1rem;">
    @csrf
    <input type="hidden" name="token" value="{{ $token }}">

    <x-form-field name="email" label="Email" type="email" :value="old('email', $email)"
                  :error="$errors->first('email')"/>
    <x-form-field name="password" label="New Password" type="password"
                  placeholder="Min. 8 characters" :error="$errors->first('password')"/>
    <x-form-field name="password_confirmation" label="Confirm New Password" type="password"
                  placeholder="Re-enter new password" :error="$errors->first('password_confirmation')"/>

    <input type="hidden" name="recaptcha_token">

    <div style="display:grid;">
        <x-button type="submit" variant="primary">Reset Password</x-button>
    </div>
</form>

@include('pages.auth.recaptcha')
@endsection

@props([
    'src'     => '',
    'alt'     => '',
    'rounded' => false,
    'class'   => '',
])

{{--
    Usage:
    <x-image src="/images/photo.jpg" alt="Profile photo" :rounded="true"/>
--}}

<div class="picture-default {{ $rounded ? 'rounded' : '' }} {{ $class }}">
    <img src="{{ $src }}" alt="{{ $alt }}">
</div>

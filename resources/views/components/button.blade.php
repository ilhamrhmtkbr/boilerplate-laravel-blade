@props([
    'variant' => 'primary',   // {{-- primary | warning | success | danger --}}
    'style'   => 'solid',     // {{-- solid | outline | ghost | rounded-outline --}}
    'type'    => 'button',
    'href'    => null,
])

{{--
    Usage:
    <x-button variant="primary">Save</x-button>
    <x-button variant="danger" style="outline">Delete</x-button>
    <x-button variant="success" href="/go">Link Button</x-button>
--}}

@php
    $classes = match($style) {
        'outline'         => "button badge-{$variant} text-{$variant}",
        'ghost'           => "button bg-{$variant}",
        'rounded-outline' => "button badge-{$variant} rounded text-{$variant}",
        default           => "button btn-{$variant}",
    };
@endphp

@if($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </button>
@endif

@props([
    'text' => '',
])

{{--
    Usage:
    <x-tooltip text="This is a tooltip">
        Hover over me
    </x-tooltip>
--}}

<span class="cursor-pointer" data-tooltip="{{ $text }}">
    {{ $slot }}
</span>

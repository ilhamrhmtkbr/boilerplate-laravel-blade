@props([
    'title'    => '',
    'subtitle' => '',
    'meta'     => '',
    'time'     => '',
    'bordered' => false,
])

{{--
    Usage:
    <x-card title="Ilham Rahmat Akbar" subtitle="Fullstack Dev" meta="Jakarta" time="5 min ago">
        <x-slot name="actions">
            <a class="text-primary">Hire</a>
            <a class="text-success">Contact</a>
        </x-slot>
    </x-card>
--}}

<div class="card-wrapper {{ $bordered ? 'replace-shadow-with-border' : '' }}">
    <div>
        @if($title)
            <div class="card-wrapper-title">{{ $title }}</div>
        @endif
        @if($subtitle)
            <p>{{ $subtitle }}</p>
        @endif
        @if($meta)
            <small>{{ $meta }}</small>
        @endif
        {{ $slot }}
    </div>

    @isset($actions)
        <div class="card-wrapper-actions">
            {{ $actions }}
        </div>
    @endisset

    @if($time)
        <p class="card-wrapper-date-time">{{ $time }}</p>
    @endif
</div>

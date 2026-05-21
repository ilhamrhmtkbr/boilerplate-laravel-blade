@props([
    'variant'  => 'primary',   // {{-- primary | warning | success | danger --}}
    'size'     => 'normal',    // {{-- normal | small --}}
    'closable' => false,
    'text'     => 'Message',
])

{{--
    Usage:
    <x-badge variant="success" :closable="true">Done</x-badge>
    <x-badge variant="danger" size="small">Error</x-badge>
--}}

@if($size === 'small')
    <div class="badge badge-small bg-{{ $variant }}">
        <p>{{ $slot->isEmpty() ? $text : $slot }}</p>
    </div>
@else
    <div class="badge badge-close badge-{{ $variant }}">
        <p>{{ $slot->isEmpty() ? $text : $slot }}</p>
        @if($closable)
            <div class="badge-button-close">
                <svg xmlns="http://www.w3.org/2000/svg" width="35.52" height="35.52"
                     viewBox="0 0 27 27" shape-rendering="geometricPrecision"
                     image-rendering="optimizeQuality" fill-rule="evenodd">
                    <path d="M8 1l5 6 6-6c2-1 5-1 6 0 2 2 2 5 0 7l-5 5 5 6c2 2 2 5 0 6-1 2-4
                             2-6 0l-6-5-5 5c-2 2-5 2-7 0-1-1-1-4 0-6l6-6-6-5C0 6 0 3 1 1c2-1
                             5-1 7 0z"/>
                </svg>
            </div>
        @endif
    </div>
@endif

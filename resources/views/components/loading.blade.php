@props([
    'type'   => 'spinner',  // {{-- spinner | bar | pulse --}}
    'width'  => '',
    'height' => '',
])

{{--
    Usage:
    <x-loading type="spinner"/>
    <x-loading type="bar"/>
    <x-loading type="pulse" width="111px" height="111px"/>
--}}

@if($type === 'spinner')
    <div class="loading-spinner"></div>

@elseif($type === 'bar')
    <div class="loading-bar max-width-500">
        <div class="loading-bar-progress with-animation-progress"></div>
    </div>

@elseif($type === 'pulse')
    <div class="loading-pulse"
         @if($width || $height)
             style="{{ $width ? "width:{$width};" : '' }}{{ $height ? "height:{$height};" : '' }} border-radius: 12px"
         @endif
    ></div>
@endif

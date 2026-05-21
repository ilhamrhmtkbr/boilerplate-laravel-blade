@props([
    'action' => '',
    'method' => 'POST',
    'title'  => '',
])

{{--
    Usage:
    <x-form action="/login" method="POST" title="Login">
        ... fields ...
        <x-slot name="footer">
            <x-button variant="primary" type="submit">Submit</x-button>
        </x-slot>
    </x-form>
--}}

<div class="display-grid">
    <form class="card-wrapper replace-shadow-with-border"
          action="{{ $action }}"
          method="{{ strtoupper($method) === 'GET' ? 'GET' : 'POST' }}">

        @if(strtoupper($method) !== 'GET' && strtoupper($method) !== 'POST')
            @method($method)
        @endif

        @csrf

        @if($title)
            <h3 class="text-center">{{ $title }}</h3>
        @endif

        {{ $slot }}

        @isset($footer)
            {{ $footer }}
        @endisset
    </form>
</div>

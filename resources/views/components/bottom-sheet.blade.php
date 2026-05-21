@props([
    'triggerId' => 'bottom-sheet-' . uniqid(),
    'title'     => '',
])

{{--
    Usage:
    <x-bottom-sheet trigger-id="my-sheet" title="Options">
        <p>Sheet content here</p>
    </x-bottom-sheet>
--}}

<div class="button bg-primary" onclick="toggleBottomSheet('{{ $triggerId }}')">
    {{ $trigger ?? 'Open' }}
</div>

<div class="bottom-sheet" id="{{ $triggerId }}">
    <div class="bottom-sheet-header" onclick="toggleBottomSheet('{{ $triggerId }}')">
        🖱
    </div>
    <div class="bottom-sheet-content">
        @if($title)
            <h1>{{ $title }}</h1>
        @endif
        {{ $slot }}
    </div>
</div>

@once
    @push('scripts')
    <script>
        function toggleBottomSheet(id) {
            const sheet = document.getElementById(id);
            if (sheet) sheet.classList.toggle('show');
        }
    </script>
    @endpush
@endonce

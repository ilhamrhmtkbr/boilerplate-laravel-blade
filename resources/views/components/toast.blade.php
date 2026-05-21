@props([
    'id'      => 'toast-' . uniqid(),
    'variant' => 'primary', //  {{-- primary | warning | success | danger --}}
    'message' => 'Message',
    'auto'    => false,     //  {{-- auto-show on page load --}}
    'delay'   => 3000,      //  {{-- ms before auto-hide --}}
])

{{--
    Usage:
    <x-toast id="save-toast" variant="success" message="Saved successfully!" :auto="true"/>

    Trigger manually:
    <div class="button btn-primary" onclick="showToast('save-toast')">Show Toast</div>

    Flash message pattern:
    @if(session('success'))
        <x-toast id="flash-toast" variant="success" message="{{ session('success') }}" :auto="true"/>
    @endif
--}}

<div class="toast display-none" id="{{ $id }}">
    <div class="bg-{{ $variant }}">
        <p>{{ $message }}</p>
        <div class="toast-button-close" onclick="hideToast('{{ $id }}')">
            <svg xmlns="http://www.w3.org/2000/svg" width="35.52" height="35.52"
                 viewBox="0 0 27 27" shape-rendering="geometricPrecision"
                 image-rendering="optimizeQuality" fill-rule="evenodd">
                <path d="M8 1l5 6 6-6c2-1 5-1 6 0 2 2 2 5 0 7l-5 5 5 6c2 2 2 5 0 6-1 2-4
                         2-6 0l-6-5-5 5c-2 2-5 2-7 0-1-1-1-4 0-6l6-6-6-5C0 6 0 3 1 1c2-1
                         5-1 7 0z"/>
            </svg>
        </div>
    </div>
</div>

@once
    @push('scripts')
    <script>
        function showToast(id, delay) {
            const toast = document.getElementById(id);
            if (!toast) return;
            toast.classList.remove('display-none');
            if (delay) setTimeout(() => hideToast(id), delay);
        }
        function hideToast(id) {
            const toast = document.getElementById(id);
            if (toast) toast.classList.add('display-none');
        }
    </script>
    @endpush
@endonce

@if($auto)
    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            showToast('{{ $id }}', {{ $delay }});
        });
    </script>
    @endpush
@endif

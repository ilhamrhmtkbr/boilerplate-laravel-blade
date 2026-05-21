@props([
    'id'    => 'modal-' . uniqid(),
    'title' => 'Modal Title',
])

{{--
    Usage:
    <x-modal id="confirm-delete" title="Confirm Delete">
        <x-slot name="content">
            <p>Are you sure you want to delete this?</p>
        </x-slot>
        <x-slot name="footer">
            <x-button variant="danger">Yes, Delete</x-button>
            <x-button variant="primary" style="outline">Cancel</x-button>
        </x-slot>
    </x-modal>

    Trigger from anywhere:
    <div class="button btn-primary" onclick="toggleModal('confirm-delete')">Open</div>
--}}

<div class="modal hide" id="{{ $id }}">
    <div class="modal-box">
        <div class="modal-header">
            <p>{{ $title }}</p>
            <div class="badge-button-close" onclick="toggleModal('{{ $id }}')">
                <svg xmlns="http://www.w3.org/2000/svg" width="35.52" height="35.52"
                     viewBox="0 0 27 27" shape-rendering="geometricPrecision"
                     image-rendering="optimizeQuality" fill-rule="evenodd">
                    <path d="M8 1l5 6 6-6c2-1 5-1 6 0 2 2 2 5 0 7l-5 5 5 6c2 2 2 5 0 6-1 2-4
                             2-6 0l-6-5-5 5c-2 2-5 2-7 0-1-1-1-4 0-6l6-6-6-5C0 6 0 3 1 1c2-1
                             5-1 7 0z"/>
                </svg>
            </div>
        </div>

        <div class="modal-content">
            {{ $content ?? $slot }}
        </div>

        @isset($footer)
            <div class="modal-footer">
                {{ $footer }}
            </div>
        @endisset
    </div>
</div>

@once
    @push('scripts')
    <script>
        function toggleModal(id) {
            const modal = document.getElementById(id);
            if (modal) modal.classList.toggle('hide');
        }
    </script>
    @endpush
@endonce

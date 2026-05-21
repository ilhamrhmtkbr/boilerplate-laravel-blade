@props([
    'id'       => 'accordion-' . uniqid(),
    'question' => 'Question title',
    'subtitle' => '',
])

{{--
    Usage:
    <x-accordion id="item1" question="What is Lorem Ipsum?" subtitle="Short summary here">
        <p>Full answer goes here...</p>
    </x-accordion>
--}}

<div class="accordion-item">
    <input type="checkbox" id="{{ $id }}" class="accordion-item-check"/>

    <label for="{{ $id }}" class="accordion-item-label">
        <div class="flex-aic-jcb">
            <p>{{ $question }}</p>
            <span>▼</span>
        </div>
        @if($subtitle)
            <div class="accordion-item-label-subtitle">{{ $subtitle }}</div>
        @endif
    </label>

    <div class="accordion-content">
        {{ $slot }}
    </div>
</div>

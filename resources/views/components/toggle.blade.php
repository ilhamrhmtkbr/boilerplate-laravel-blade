@props([
    'name'    => '',
    'label'   => '',
    'checked' => false,
    'value'   => '1',
])

{{--
    Usage:
    <x-toggle name="notifications" label="Enable notifications" :checked="true"/>
    <x-toggle name="dark_mode" label="Dark mode"/>
--}}

<div class="flex-aic-jcs gap-m">
    <label class="toggle">
        <input type="checkbox"
               class="toggle-check"
               name="{{ $name }}"
               value="{{ $value }}"
               {{ $checked ? 'checked' : '' }}>
        <span class="toggle-slider"></span>
    </label>
    @if($label)
        <span class="toggle-status">{{ $label }}</span>
    @endif
</div>

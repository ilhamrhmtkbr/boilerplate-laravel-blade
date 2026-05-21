@props([
    'name'        => '',
    'label'       => '',
    'type'        => 'text',    // {{-- text|password|email|date|file|select|textarea|radio|checkbox --}}
    'placeholder' => '',
    'error'       => '',
    'style'       => 'default', // {{-- default | google | fieldset --}}
    'options'     => [],        // {{-- for type=select|radio|checkbox: [['value'=>'a','label'=>'A']] --}}
    'value'       => '',
    'checked'     => false,
    'rows'        => 5,
    'accept'      => '',
])

{{--
    Usage:
    <x-form-field name="email" label="Email" type="email" style="google"/>
    <x-form-field name="role"  label="Role"  type="select" :options="[
        ['value'=>'admin','label'=>'Admin'],
        ['value'=>'user', 'label'=>'User'],
    ]"/>
    <x-form-field name="agree" label="I agree to the terms" type="checkbox"/>
--}}

<div class="max-width-500 display-grid">
    @if($style === 'fieldset')
        <fieldset class="ps-center">
            <legend>{{ $label }}</legend>
            <input type="{{ $type }}" name="{{ $name }}" id="{{ $name }}"
                   value="{{ old($name, $value) }}" placeholder="{{ $placeholder }}"/>
            <p class="text-error-msg">{{ $error }}</p>
        </fieldset>

    @elseif($style === 'google')
        <div class="form-like-google">
            <input class="form-like-google-input"
                   name="{{ $name }}" type="{{ $type }}"
                   id="{{ $name }}" placeholder=" "
                   value="{{ old($name, $value) }}"/>
            <label class="form-like-google-label" for="{{ $name }}">{{ $label }}</label>
        </div>
        <p class="text-error-msg">{{ $error }}</p>

    @elseif($type === 'select')
        <label for="{{ $name }}">{{ $label }}</label>
        <select name="{{ $name }}" id="{{ $name }}">
            <option value="" disabled>-- Pilih --</option>
            @foreach($options as $opt)
                <option value="{{ $opt['value'] }}"
                    {{ old($name, $value) == $opt['value'] ? 'selected' : '' }}>
                    {{ $opt['label'] }}
                </option>
            @endforeach
        </select>
        <p class="text-error-msg">{{ $error }}</p>

    @elseif($type === 'textarea')
        <label for="{{ $name }}">{{ $label }}</label>
        <textarea name="{{ $name }}" id="{{ $name }}" rows="{{ $rows }}"
                  placeholder="{{ $placeholder }}">{{ old($name, $value) }}</textarea>
        <p class="text-error-msg">{{ $error }}</p>

    @elseif($type === 'radio')
        <span style="font-weight:600;font-size:.875rem;text-transform:capitalize;">{{ $label }}</span>
        <div style="display:flex;flex-wrap:wrap;gap:16px;margin-top:4px;">
            @foreach($options as $opt)
                <label style="display:flex;align-items:center;gap:6px;cursor:pointer;font-size:.875rem;">
                    <input type="radio" name="{{ $name }}" value="{{ $opt['value'] }}"
                           {{ old($name, $value) == $opt['value'] ? 'checked' : '' }}>
                    {{ $opt['label'] }}
                </label>
            @endforeach
        </div>
        <p class="text-error-msg">{{ $error }}</p>

    @elseif($type === 'checkbox' && count($options))
        <span style="font-weight:600;font-size:.875rem;text-transform:capitalize;">{{ $label }}</span>
        <div style="display:flex;flex-wrap:wrap;gap:16px;margin-top:4px;">
            @foreach($options as $opt)
                <label style="display:flex;align-items:center;gap:6px;cursor:pointer;font-size:.875rem;">
                    @php
                        $oldVal = old($name, []);
                        $isChecked = is_array($oldVal) ? in_array($opt['value'], $oldVal) : ($opt['value'] == $value);
                    @endphp
                    <input type="checkbox" name="{{ $name }}[]" value="{{ $opt['value'] }}"
                           {{ $isChecked ? 'checked' : '' }}>
                    {{ $opt['label'] }}
                </label>
            @endforeach
        </div>
        <p class="text-error-msg">{{ $error }}</p>

    @elseif($type === 'checkbox')
        <label style="display:flex;align-items:center;gap:8px;cursor:pointer;font-size:.875rem;text-transform:capitalize;">
            <input type="checkbox" name="{{ $name }}" value="1"
                   {{ old($name, $checked) ? 'checked' : '' }}>
            {{ $label }}
        </label>
        <p class="text-error-msg">{{ $error }}</p>

    @elseif($type === 'file')
        <label for="{{ $name }}">{{ $label }}</label>
        <input type="file" name="{{ $name }}" id="{{ $name }}"
               accept="{{ $accept }}"/>
        <p class="text-error-msg">{{ $error }}</p>

    @else
        <label for="{{ $name }}">{{ $label }}</label>
        <input type="{{ $type }}" name="{{ $name }}" id="{{ $name }}"
               value="{{ old($name, $value) }}" placeholder="{{ $placeholder }}"/>
        <p class="text-error-msg">{{ $error }}</p>
    @endif
</div>

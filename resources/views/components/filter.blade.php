@props([
    'id'      => 'filter-' . uniqid(),
    'title'   => 'Sort By',
    'name'    => 'sort',     // {{-- query param name --}}
    'value'   => '',         // {{-- current selected value --}}
    'filters' => [],         // {{-- [['label'=>'A-Z','value'=>'name:asc']] or ['Ascending','Descending'] --}}
])

{{--
    Usage:
    <x-filter
        title="Sort By"
        name="sort"
        :value="request('sort', 'created_at:desc')"
        :filters="[
            ['label' => 'Newest',   'value' => 'created_at:desc'],
            ['label' => 'Oldest',   'value' => 'created_at:asc'],
            ['label' => 'Name A-Z', 'value' => 'name:asc'],
            ['label' => 'Name Z-A', 'value' => 'name:desc'],
        ]"
    />
--}}

@once
@push('styles')
<style>
.blade-filter-trigger {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    cursor: pointer;
    border: 1px solid var(--border-color, #dee2e6);
    border-radius: 4px;
    padding: 6px 16px;
    background: transparent;
    font-size: .875rem;
    font-weight: 500;
    color: var(--text-color, #212529);
    transition: border-color .15s, color .15s;
    white-space: nowrap;
}
.blade-filter-trigger:hover { border-color: var(--primary-color, #4f46e5); color: var(--primary-color, #4f46e5); }
.blade-filter-trigger svg { fill: currentColor; width: 14px; height: 14px; flex-shrink: 0; }

.blade-filter-overlay {
    display: none; position: fixed; inset: 0;
    background: rgba(33,37,41,.5);
    z-index: 200; align-items: center; justify-content: center;
}
.blade-filter-overlay.show { display: flex; }

.blade-filter-box {
    background: var(--bg-color, #fff);
    border-radius: 12px;
    box-shadow: 0 20px 40px rgba(0,0,0,.18);
    padding: 24px;
    width: 90vw; max-width: 360px;
    max-height: 80vh; overflow-y: auto;
    box-sizing: border-box;
}
.blade-filter-head {
    display: flex; align-items: center;
    justify-content: space-between;
    margin-bottom: 16px;
}
.blade-filter-head h3 { font-size: 1rem; font-weight: 600; margin: 0; }
.blade-filter-close {
    cursor: pointer; width: 24px; height: 24px;
    border-radius: 50%;
    border: 2px solid var(--danger-color,#dc2626);
    color: var(--danger-color,#dc2626);
    display: flex; align-items: center; justify-content: center;
    font-size: .75rem; background: transparent;
    transition: background .15s, color .15s;
}
.blade-filter-close:hover { background: var(--danger-color,#dc2626); color: #fff; }

.blade-filter-item {
    display: block;
    padding: 9px 14px;
    border-radius: 6px;
    border: 2px solid transparent;
    cursor: pointer;
    font-size: .875rem;
    font-weight: 500;
    color: var(--link-color, #6b7280);
    background: var(--sidebar-color, #f5f6ff);
    margin-bottom: 6px;
    transition: border-color .15s, color .15s;
    text-decoration: none;
}
.blade-filter-item:hover,
.blade-filter-item.active {
    border-color: var(--primary-color, #4f46e5);
    color: var(--primary-color, #4f46e5);
}
</style>
@endpush
@endonce

@php
    $currentLabel = $title;
    foreach ($filters as $f) {
        $fVal = is_array($f) ? $f['value'] : $f;
        $fLbl = is_array($f) ? $f['label'] : $f;
        if ($fVal === $value) { $currentLabel = $fLbl; break; }
    }
@endphp

{{-- Trigger --}}
<div class="blade-filter-trigger" onclick="document.getElementById('{{ $id }}').classList.add('show')">
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
        <path fill-rule="evenodd" d="M2 5a3 3 0 0 1 3-3h14a3 3 0 0 1 3 3v1.172a3 3 0 0 1-.879 2.121l-5.828 5.828a1 1 0 0 0-.293.707v2.343a3 3 0 0 1-.879 2.121l-2.202 2.202C10.842 22.572 9 21.809 9 20.286v-5.457a1 1 0 0 0-.293-.707L2.879 8.293A3 3 0 0 1 2 6.172V5z"/>
    </svg>
    <span>{{ $currentLabel }}</span>
</div>

{{-- Modal --}}
<div class="blade-filter-overlay" id="{{ $id }}" onclick="if(event.target===this)this.classList.remove('show')">
    <div class="blade-filter-box">
        <div class="blade-filter-head">
            <h3>{{ $title }}</h3>
            <button class="blade-filter-close" type="button" onclick="document.getElementById('{{ $id }}').classList.remove('show')">✕</button>
        </div>

        @foreach($filters as $filter)
            @php
                $fVal = is_array($filter) ? $filter['value'] : $filter;
                $fLbl = is_array($filter) ? $filter['label'] : $filter;
                $isActive = $fVal === $value;
            @endphp
            <a href="#"
               class="blade-filter-item {{ $isActive ? 'active' : '' }}"
               onclick="bladeFilterSelect('{{ $id }}', '{{ $name }}', {{ json_encode($fVal) }}); return false;">
                {{ $fLbl }}
            </a>
        @endforeach
    </div>
</div>

@once
@push('scripts')
<script>
function bladeFilterSelect(modalId, paramName, value) {
    document.getElementById(modalId).classList.remove('show');
    var url = new URL(window.location.href);
    url.searchParams.set(paramName, value);
    url.searchParams.set('page', '1');
    window.location.href = url.toString();
}
</script>
@endpush
@endonce

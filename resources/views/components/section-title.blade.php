@props([
    'text' => 'Title',
])

{{--
    Usage:
    <x-section-title text="Dashboard"/>
    <x-section-title text="Daftar Produk"/>
--}}

@once
@push('styles')
<style>
.blade-section-title {
    text-transform: capitalize;
    font-size: var(--x, 1.5rem);
    font-family: 'Medium', sans-serif;
    margin-bottom: var(--m, 1rem);
    color: var(--text-color, #212529);
}
.blade-section-title::first-letter {
    background-color: var(--primary-color, #4f46e5);
    color: #fff;
    padding: 2px var(--xxs, .475rem);
    border-radius: var(--radius-s, .275rem);
}
</style>
@endpush
@endonce

<h1 class="blade-section-title">{{ $text }}</h1>

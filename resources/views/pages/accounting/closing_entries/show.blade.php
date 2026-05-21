@extends('layout')

@section('title', 'Closing Entries Detail')

@section('content')

@php $d = is_object($closingEntry) && method_exists($closingEntry, 'toArray') ? $closingEntry->toArray() : (array)$closingEntry; @endphp

<div style="display:grid;gap:.5rem;margin-bottom:1rem;">
    <x-section-title text="Closing Entries: {{ $d['name'] ?? '' }}"/>
    <x-breadcrumb :items="[
        ['label' => 'Home',            'url' => '/'],
        ['label' => 'Closing Entries',          'url' => route('accounting.closing-entries.index')],
        ['label' => $d['name'] ?? '', 'url' => null],
    ]"/>
</div>

{{-- Flash Toast --}}
@if(session('success'))
    <x-toast id="toast-success" variant="success" message="{{ session('success') }}" :auto="true"/>
@endif

{{-- Action Buttons --}}
<div style="display:flex;flex-wrap:wrap;gap:.75rem;margin-bottom:1rem;">
    <a href="{{ route('accounting.closing-entries.edit', $d['id']) }}">
        <x-button variant="success">Edit</x-button>
    </a>
    <a href="{{ route('accounting.closing-entries.pdf', $d['id']) }}" target="_blank">
        <x-button variant="primary" style="outline">Download PDF</x-button>
    </a>
    <x-button variant="danger" style="outline"
              onclick="document.getElementById('delete-modal').classList.remove('hide')">
        Delete
    </x-button>
    <a href="{{ route('accounting.closing-entries.index') }}">
        <x-button variant="primary" style="outline">Back to List</x-button>
    </a>
</div>

{{-- Detail Card --}}
<x-card title="Closing Entries Details">
    <x-data :rows="[
        ['key' => 'ID',         'value' => $d['id']         ?? '-'],
        ['key' => 'Name',       'value' => $d['name']       ?? '-'],
        {{-- TODO: tambahkan field sesuai entitas --}}
        ['key' => 'Created At', 'value' => $d['created_at'] ?? '-'],
        ['key' => 'Updated At', 'value' => $d['updated_at'] ?? '-'],
    ]"/>
</x-card>

{{-- Delete Confirmation Modal --}}
<x-modal id="delete-modal" title="Confirm Delete">
    <x-slot name="content">
        <div style="text-align:center;display:grid;gap:1rem;">
            <div style="font-size:2rem;">🗑️</div>
            <p style="font-weight:600;">
                Delete <span style="color:var(--danger-color,#dc2626);font-weight:bold;">{{ $d['name'] ?? '' }}</span>?
            </p>
            <p style="font-size:.875rem;color:var(--link-color,#6b7280);">This action cannot be undone.</p>
            <div style="display:flex;justify-content:center;gap:1rem;margin-top:.5rem;">
                <x-button variant="primary" style="outline"
                          onclick="toggleModal('delete-modal')">Cancel</x-button>
                <form method="POST" action="{{ route('accounting.closing-entries.destroy', $d['id']) }}">
                    @csrf
                    @method('DELETE')
                    <x-button type="submit" variant="danger">Yes, Delete</x-button>
                </form>
            </div>
        </div>
    </x-slot>
</x-modal>

@endsection

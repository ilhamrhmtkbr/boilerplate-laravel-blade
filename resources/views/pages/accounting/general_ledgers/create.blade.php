@extends('layout')

@section('title', 'Create General Ledgers')

@section('content')

<div style="display:grid;gap:.5rem;margin-bottom:1rem;">
    <x-section-title text="Create General Ledgers"/>
    <x-breadcrumb :items="[
        ['label' => 'Home',     'url'  => '/'],
        ['label' => 'General Ledgers',   'url'  => route('accounting.general-ledgers.index')],
        ['label' => 'Create',  'url'  => null],
    ]"/>
</div>

@if($errors->has('general'))
    <x-toast id="toast-error" variant="danger" message="{{ $errors->first('general') }}" :auto="true"/>
@endif

<x-card>
    <div class="card-wrapper-title" style="font-size:1.1rem;">New General Ledgers</div>
    <p style="font-size:.875rem;color:var(--link-color,#6b7280);">Fill in the details to create a new record.</p>

    <x-form action="{{ route('accounting.general-ledgers.store') }}" method="POST">
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:1rem;">
            <x-form-field
                name="name"
                label="Name"
                type="text"
                :value="old('name')"
                :error="$errors->first('name')"
            />
            {{-- TODO: tambahkan form-field sesuai entitas --}}
        </div>

        <x-slot name="footer">
            <div style="display:flex;gap:.75rem;margin-top:1rem;flex-wrap:wrap;">
                <x-button type="submit" variant="primary">Save General Ledgers</x-button>
                <a href="{{ route('accounting.general-ledgers.index') }}">
                    <x-button variant="primary" style="outline">Cancel</x-button>
                </a>
            </div>
        </x-slot>
    </x-form>
</x-card>

@endsection

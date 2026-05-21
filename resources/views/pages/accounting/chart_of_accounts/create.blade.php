@extends('layout')

@section('title', 'Create Chart Of Accounts')

@section('content')

<div style="display:grid;gap:.5rem;margin-bottom:1rem;">
    <x-section-title text="Create Chart Of Accounts"/>
    <x-breadcrumb :items="[
        ['label' => 'Home',     'url'  => '/'],
        ['label' => 'Chart Of Accounts',   'url'  => route('accounting.chart-of-accounts.index')],
        ['label' => 'Create',  'url'  => null],
    ]"/>
</div>

@if($errors->has('general'))
    <x-toast id="toast-error" variant="danger" message="{{ $errors->first('general') }}" :auto="true"/>
@endif

<x-card>
    <div class="card-wrapper-title" style="font-size:1.1rem;">New Chart Of Accounts</div>
    <p style="font-size:.875rem;color:var(--link-color,#6b7280);">Fill in the details to create a new record.</p>

    <x-form action="{{ route('accounting.chart-of-accounts.store') }}" method="POST">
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
                <x-button type="submit" variant="primary">Save Chart Of Accounts</x-button>
                <a href="{{ route('accounting.chart-of-accounts.index') }}">
                    <x-button variant="primary" style="outline">Cancel</x-button>
                </a>
            </div>
        </x-slot>
    </x-form>
</x-card>

@endsection

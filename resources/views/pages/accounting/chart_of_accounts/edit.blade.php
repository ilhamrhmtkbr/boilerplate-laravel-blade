@extends('layout')

@section('title', 'Edit Chart Of Accounts')

@section('content')

@php $d = is_object($chartOfAccount) && method_exists($chartOfAccount, 'toArray') ? $chartOfAccount->toArray() : (array)$chartOfAccount; @endphp

<div style="display:grid;gap:.5rem;margin-bottom:1rem;">
    <x-section-title text="Edit Chart Of Accounts: {{ $d['name'] ?? '' }}"/>
    <x-breadcrumb :items="[
        ['label' => 'Home',            'url'  => '/'],
        ['label' => 'Chart Of Accounts',          'url'  => route('accounting.chart-of-accounts.index')],
        ['label' => $d['name'] ?? '', 'url'  => route('accounting.chart-of-accounts.show', $d['id'])],
        ['label' => 'Edit',            'url'  => null],
    ]"/>
</div>

@if($errors->has('general'))
    <x-toast id="toast-error" variant="danger" message="{{ $errors->first('general') }}" :auto="true"/>
@endif

<x-card>
    <div class="card-wrapper-title" style="font-size:1.1rem;">Edit Chart Of Accounts</div>
    <p style="font-size:.875rem;color:var(--link-color,#6b7280);">Update the information below.</p>

    <x-form action="{{ route('accounting.chart-of-accounts.update', $d['id']) }}" method="PUT">
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:1rem;">
            <x-form-field
                name="name"
                label="Name"
                type="text"
                :value="old('name', $d['name'] ?? '')"
                :error="$errors->first('name')"
            />
            {{-- TODO: tambahkan form-field sesuai entitas --}}
        </div>

        <x-slot name="footer">
            <div style="display:flex;gap:.75rem;margin-top:1rem;flex-wrap:wrap;">
                <x-button type="submit" variant="primary">Update Chart Of Accounts</x-button>
                <a href="{{ route('accounting.chart-of-accounts.show', $d['id']) }}">
                    <x-button variant="primary" style="outline">View Detail</x-button>
                </a>
                <a href="{{ route('accounting.chart-of-accounts.index') }}">
                    <x-button variant="primary" style="outline">Back to List</x-button>
                </a>
            </div>
        </x-slot>
    </x-form>
</x-card>

@endsection

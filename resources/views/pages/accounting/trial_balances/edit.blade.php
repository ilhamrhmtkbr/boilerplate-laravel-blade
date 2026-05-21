@extends('layout')

@section('title', 'Edit Trial Balances')

@section('content')

@php $d = is_object($trialBalance) && method_exists($trialBalance, 'toArray') ? $trialBalance->toArray() : (array)$trialBalance; @endphp

<div style="display:grid;gap:.5rem;margin-bottom:1rem;">
    <x-section-title text="Edit Trial Balances: {{ $d['name'] ?? '' }}"/>
    <x-breadcrumb :items="[
        ['label' => 'Home',            'url'  => '/'],
        ['label' => 'Trial Balances',          'url'  => route('accounting.trial-balances.index')],
        ['label' => $d['name'] ?? '', 'url'  => route('accounting.trial-balances.show', $d['id'])],
        ['label' => 'Edit',            'url'  => null],
    ]"/>
</div>

@if($errors->has('general'))
    <x-toast id="toast-error" variant="danger" message="{{ $errors->first('general') }}" :auto="true"/>
@endif

<x-card>
    <div class="card-wrapper-title" style="font-size:1.1rem;">Edit Trial Balances</div>
    <p style="font-size:.875rem;color:var(--link-color,#6b7280);">Update the information below.</p>

    <x-form action="{{ route('accounting.trial-balances.update', $d['id']) }}" method="PUT">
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
                <x-button type="submit" variant="primary">Update Trial Balances</x-button>
                <a href="{{ route('accounting.trial-balances.show', $d['id']) }}">
                    <x-button variant="primary" style="outline">View Detail</x-button>
                </a>
                <a href="{{ route('accounting.trial-balances.index') }}">
                    <x-button variant="primary" style="outline">Back to List</x-button>
                </a>
            </div>
        </x-slot>
    </x-form>
</x-card>

@endsection

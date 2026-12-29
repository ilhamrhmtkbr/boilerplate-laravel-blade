@extends('pages.layouts.app')

@section('title', 'Create Chart Of Account')

@section('content')
    @include('pages.partials.flash')

    <div style="display:grid;gap:.5rem;margin-bottom:1rem;">
        <x-section-title text="Create Chart Of Account"/>
        <x-breadcrumb :items="[
            ['label' => 'Home', 'url' => route('dashboard')],
            ['label' => 'Chart Of Accounts', 'url' => route('accounting.chart-of-accounts.index')],
            ['label' => 'Create', 'url' => null],
        ]"/>
    </div>

    <x-form :action="route('accounting.chart-of-accounts.store')" method="POST">
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:1rem;">
            <x-form-field name="name" label="Name" :value="old('name')" :error="$errors->first('name')"/>
            {{-- TODO: tambahkan form-field sesuai entitas --}}
        </div>

        <x-slot name="footer">
            <div style="display:flex;gap:.75rem;margin-top:1rem;flex-wrap:wrap;">
                <x-button type="submit" variant="primary">Save Chart Of Account</x-button>
                <x-button variant="primary" style="outline" :href="route('accounting.chart-of-accounts.index')">Cancel</x-button>
            </div>
        </x-slot>
    </x-form>
@endsection

@extends('pages.layouts.app')

@section('title', 'Edit Chart Of Account')

@section('content')
    @include('pages.partials.flash')

    <div style="display:grid;gap:.5rem;margin-bottom:1rem;">
        <x-section-title :text="'Edit Chart Of Account: '.$record['name']"/>
        <x-breadcrumb :items="[
            ['label' => 'Home', 'url' => route('dashboard')],
            ['label' => 'Chart Of Accounts', 'url' => route('accounting.chart-of-accounts.index')],
            ['label' => 'Edit', 'url' => null],
        ]"/>
    </div>

    <x-form :action="route('accounting.chart-of-accounts.update', $record['id'])" method="PUT">
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:1rem;">
            <x-form-field name="name" label="Name" :value="old('name', $record['name'])" :error="$errors->first('name')"/>
            {{-- TODO: tambahkan form-field sesuai entitas --}}
        </div>

        <x-slot name="footer">
            <div style="display:flex;gap:.75rem;margin-top:1rem;flex-wrap:wrap;">
                <x-button type="submit" variant="primary">Update Chart Of Account</x-button>
                <x-button variant="primary" style="outline" :href="route('accounting.chart-of-accounts.index')">Back to List</x-button>
            </div>
        </x-slot>
    </x-form>
@endsection

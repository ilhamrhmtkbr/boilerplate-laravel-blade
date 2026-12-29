@extends('pages.layouts.app')

@section('title', 'Chart Of Account Detail')

@section('content')
    @include('pages.partials.flash')

    <div style="display:grid;gap:.5rem;margin-bottom:1rem;">
        <x-section-title :text="'Chart Of Account: '.$record['name']"/>
        <x-breadcrumb :items="[
            ['label' => 'Home', 'url' => route('dashboard')],
            ['label' => 'Chart Of Accounts', 'url' => route('accounting.chart-of-accounts.index')],
            ['label' => $record['name'], 'url' => null],
        ]"/>
    </div>

    <div style="display:flex;flex-wrap:wrap;gap:.75rem;margin-bottom:1rem;">
        @can('accounting.chart-of-accounts.update')
            <x-button variant="success" :href="route('accounting.chart-of-accounts.edit', $record['id'])">Edit</x-button>
        @endcan
        <x-button variant="primary" style="outline" :href="route('accounting.chart-of-accounts.pdf', $record['id'])">Download PDF</x-button>
        @can('accounting.chart-of-accounts.delete')
            <x-button variant="danger" style="outline" onclick="toggleModal('delete-modal')">Delete</x-button>
        @endcan
        <x-button variant="primary" style="outline" :href="route('accounting.chart-of-accounts.index')">Back to List</x-button>
    </div>

    <x-card title="Chart Of Account Details">
        <x-data :rows="[
            ['key' => 'ID', 'value' => $record['id']],
            ['key' => 'Name', 'value' => $record['name']],
            ['key' => 'Created At', 'value' => $record['created_at'] ?? '-'],
            ['key' => 'Updated At', 'value' => $record['updated_at'] ?? '-'],
        ]"/>
    </x-card>

    @can('accounting.chart-of-accounts.delete')
        <x-modal id="delete-modal" title="Confirm Delete">
            <x-slot name="content">
                <div style="text-align:center;display:grid;gap:1rem;">
                    <p style="font-weight:600;">Delete <span class="text-danger">{{ $record['name'] }}</span>?</p>
                    <div style="display:flex;justify-content:center;gap:1rem;">
                        <x-button variant="primary" style="outline" onclick="toggleModal('delete-modal')">Cancel</x-button>
                        <form method="POST" action="{{ route('accounting.chart-of-accounts.destroy', $record['id']) }}">
                            @csrf
                            @method('DELETE')
                            <x-button type="submit" variant="danger">Yes, Delete</x-button>
                        </form>
                    </div>
                </div>
            </x-slot>
        </x-modal>
    @endcan
@endsection

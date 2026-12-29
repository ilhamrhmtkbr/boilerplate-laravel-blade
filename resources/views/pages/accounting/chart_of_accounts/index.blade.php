@extends('pages.layouts.app')

@section('title', 'Chart Of Accounts')

@section('content')
    @include('pages.partials.flash')

    <div class="flex-aic-jcb" style="flex-wrap:wrap;gap:1rem;margin-bottom:1rem;">
        <x-section-title text="Chart Of Accounts"/>
        @can('accounting.chart-of-accounts.create')
            <x-button variant="primary" :href="route('accounting.chart-of-accounts.create')">+ Add Chart Of Account</x-button>
        @endcan
    </div>

    <div style="display:flex;flex-wrap:wrap;align-items:center;gap:1rem;margin-bottom:1rem;">
        <form method="GET" action="{{ route('accounting.chart-of-accounts.index') }}" style="display:flex;gap:8px;align-items:center;">
            <input type="search" name="search" value="{{ request('search') }}" placeholder="Search Chart Of Accounts..."
                   style="border:1px solid var(--border-color,#dee2e6);border-radius:4px;padding:6px 14px;font-size:.875rem;background:var(--bg-color,#fff);color:var(--text-color,#212529);">
            <input type="hidden" name="sort" value="{{ request('sort', 'created_at:desc') }}">
            <input type="hidden" name="per_page" value="{{ $paginator->perPage() }}">
            <x-button type="submit" variant="primary" style="outline">Search</x-button>
        </form>

        <x-filter title="Sort By" name="sort" :value="request('sort', 'created_at:desc')" :filters="[
            ['label' => 'Name A–Z', 'value' => 'name:asc'],
            ['label' => 'Name Z–A', 'value' => 'name:desc'],
            ['label' => 'Newest', 'value' => 'created_at:desc'],
            ['label' => 'Oldest', 'value' => 'created_at:asc'],
        ]"/>

        @can('accounting.chart-of-accounts.export')
            <x-export :pdf-url="route('accounting.chart-of-accounts.export.pdf')" :excel-url="route('accounting.chart-of-accounts.export.excel')"/>
            @include('pages.partials.export-filter')
        @endcan
    </div>

    @if ($paginator->total() > 0)
        <x-table :headers="['No.', 'Name', 'Created At', 'Actions']">
            @foreach ($paginator as $item)
                <tr>
                    <td style="text-align:center;">{{ $paginator->firstItem() + $loop->index }}.</td>
                    <td class="fit" style="font-weight:600;min-width:175px;">
                        <a href="{{ route('accounting.chart-of-accounts.show', $item['id']) }}">{{ $item['name'] }}</a>
                    </td>
                    <td style="white-space:nowrap;">{{ $item['created_at'] ?? '-' }}</td>
                    <td class="action" style="white-space:nowrap;">
                        <a href="{{ route('accounting.chart-of-accounts.show', $item['id']) }}" class="text-primary">View</a>
                        @can('accounting.chart-of-accounts.update')
                            <a href="{{ route('accounting.chart-of-accounts.edit', $item['id']) }}" class="text-success">Edit</a>
                        @endcan
                        @can('accounting.chart-of-accounts.delete')
                            <form method="POST" action="{{ route('accounting.chart-of-accounts.destroy', $item['id']) }}"
                                  style="display:inline;" onsubmit="return confirm('Delete this record?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-danger"
                                        style="background:none;border:none;cursor:pointer;padding:0;">Delete</button>
                            </form>
                        @endcan
                    </td>
                </tr>
            @endforeach
        </x-table>

        <x-pagination :paginator="$paginator"/>
    @else
        <x-no-data :message="request('search') ? 'No Chart Of Accounts found matching &quot;'.request('search').'&quot;.' : 'No Chart Of Accounts found.'"/>
    @endif
@endsection

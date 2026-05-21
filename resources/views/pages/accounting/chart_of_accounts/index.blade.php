@extends('layout')

@section('title', 'Chart Of Accounts')

@section('content')

{{-- Flash Toast --}}
@if(session('success'))
    <x-toast id="toast-success" variant="success" message="{{ session('success') }}" :auto="true"/>
@endif
@if(session('error'))
    <x-toast id="toast-error" variant="danger" message="{{ session('error') }}" :auto="true"/>
@endif

{{-- Page Header --}}
<div class="flex-aic-jcb" style="flex-wrap:wrap;gap:1rem;margin-bottom:1rem;">
    <x-section-title text="Chart Of Accounts"/>
    <a href="{{ route('accounting.chart-of-accounts.create') }}">
        <x-button variant="primary">+ Add Chart Of Accounts</x-button>
    </a>
</div>

{{-- Toolbar --}}
<div style="display:flex;flex-wrap:wrap;align-items:center;gap:1rem;margin-bottom:1rem;">
    <form method="GET" action="{{ route('accounting.chart-of-accounts.index') }}" style="display:flex;gap:8px;align-items:center;">
        <input type="search" name="search" value="{{ request('search') }}"
               placeholder="Search Chart Of Accounts..."
               style="border:1px solid var(--border-color,#dee2e6);border-radius:4px;padding:6px 14px;font-size:.875rem;outline:none;background:var(--bg-color,#fff);color:var(--text-color,#212529);">
        <input type="hidden" name="sort"     value="{{ request('sort', 'created_at') }}">
        <input type="hidden" name="order"    value="{{ request('order', 'desc') }}">
        <input type="hidden" name="per_page" value="{{ request('per_page', 15) }}">
        <x-button type="submit" variant="primary" style="outline">Search</x-button>
    </form>

    <x-filter
        title="Sort By"
        name="sort"
        :value="request('sort', 'created_at') . ':' . request('order', 'desc')"
        :filters="[
            ['label' => 'Name A–Z',  'value' => 'name:asc'],
            ['label' => 'Name Z–A',  'value' => 'name:desc'],
            ['label' => 'Newest',    'value' => 'created_at:desc'],
            ['label' => 'Oldest',    'value' => 'created_at:asc'],
        ]"
    />

    <x-export
        pdf-url="{{ route('accounting.chart-of-accounts.export.pdf') }}"
        excel-url="{{ route('accounting.chart-of-accounts.export.excel') }}"
    />
</div>

{{-- Table --}}
@if($paginator->total() > 0)
    <x-table :headers="['No.', 'Name', 'Created At', 'Actions']">
        @foreach($paginator as $index => $item)
            @php $d = is_object($item) && method_exists($item, 'toArray') ? $item->toArray() : (array)$item; @endphp
            <tr>
                <td style="text-align:center;font-size:.875rem;">
                    {{ ($paginator->currentPage() - 1) * $paginator->perPage() + $index + 1 }}.
                </td>
                <td class="fit" style="font-weight:600;min-width:175px;">
                    <a href="{{ route('accounting.chart-of-accounts.show', $d['id']) }}"
                       style="color:var(--primary-color,#4f46e5);text-decoration:none;">
                        {{ $d['name'] ?? '-' }}
                    </a>
                </td>
                <td style="font-size:.875rem;color:var(--link-color,#6b7280);white-space:nowrap;">
                    {{ $d['created_at'] ?? '-' }}
                </td>
                <td class="action" style="white-space:nowrap;">
                    <a href="{{ route('accounting.chart-of-accounts.show', $d['id']) }}"
                       style="color:var(--primary-color,#4f46e5);font-weight:600;font-size:.8rem;">View</a>
                    <a href="{{ route('accounting.chart-of-accounts.edit', $d['id']) }}"
                       style="color:var(--success-color,#16a34a);font-weight:600;font-size:.8rem;">Edit</a>
                    <form method="POST" action="{{ route('accounting.chart-of-accounts.destroy', $d['id']) }}"
                          style="display:inline;"
                          onsubmit="return confirm('Delete {{ addslashes($d['name'] ?? '') }}?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                style="background:none;border:none;cursor:pointer;color:var(--danger-color,#dc2626);font-weight:600;font-size:.8rem;padding:0;">
                            Delete
                        </button>
                    </form>
                </td>
            </tr>
        @endforeach
    </x-table>

    <x-pagination :paginator="$paginator"/>
@else
    <x-no-data message="No Chart Of Accounts found{{ request('search') ? ' matching &quot;' . request('search') . '&quot;' : '' }}."/>
@endif

@endsection

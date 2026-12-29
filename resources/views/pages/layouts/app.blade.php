{{-- resources/views/layout.blade.php dibuat oleh generate-components.sh --}}
@extends('layout')

@section('sidebar-menu')
    <a class="sidebar-menu-item" href="{{ route('dashboard') }}"><span>Dashboard</span></a>

    @foreach (config('ddd-modules.modules', []) as $module => $entities)
        @php
            $allowed = collect($entities)->filter(fn ($meta, $entity) => auth()->user()
                ->can('viewAny', "App\\Infrastructure\\{$module}\\{$entity}\\Models\\{$entity}Model"));
        @endphp

        @if ($allowed->isNotEmpty())
            <details @if (request()->is($allowed->first()['module_slug'].'/*')) open @endif>
                <summary class="sidebar-menu-item"><span>{{ $module }}</span></summary>
                @foreach ($allowed as $entity => $meta)
                    <a class="sidebar-menu-item" href="{{ route($meta['module_slug'].'.'.$meta['slug'].'.index') }}">
                        <span>{{ \Illuminate\Support\Str::headline($meta['table']) }}</span>
                    </a>
                @endforeach
            </details>
        @endif
    @endforeach
@endsection

@section('header-nav')
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <x-button type="submit" variant="danger" style="outline">Logout ({{ auth()->user()->name }})</x-button>
    </form>
@endsection

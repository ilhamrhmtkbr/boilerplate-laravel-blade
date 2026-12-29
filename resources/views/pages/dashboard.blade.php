@extends('pages.layouts.app')

@section('title', 'Dashboard')

@section('content')
    @include('pages.partials.flash')

    <x-section-title text="Dashboard"/>

    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:1rem;">
        <x-card title="Welcome back">
            <p style="font-size:1.75rem;font-weight:bold;margin:.5rem 0 0;">{{ auth()->user()->name }}</p>
            <p style="font-size:.875rem;color:var(--link-color,#6b7280);margin:4px 0 0;">{{ auth()->user()->email }}</p>
        </x-card>

        {{-- TODO: stat cards, charts, recent activity --}}
    </div>
@endsection

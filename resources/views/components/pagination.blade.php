@props([
    'paginator'    => null,    // {{-- Laravel LengthAwarePaginator instance --}}
    'perPageKey'   => 'per_page',
    'perPageOpts'  => [5, 10, 15],
    'currentPage'  => 1,
    'lastPage'     => 1,
])

{{--
    Usage (with Eloquent paginator):
    <x-pagination :paginator="$users"/>

    Usage (manual):
    <x-pagination :current-page="3" :last-page="10" :per-page-opts="[10, 25, 50]"/>
--}}

@php
    $current  = $paginator ? $paginator->currentPage() : $currentPage;
    $last     = $paginator ? $paginator->lastPage()    : $lastPage;
    $prev     = max(1, $current - 1);
    $next     = min($last, $current + 1);
    $window   = range(max(1, $current - 1), min($last, $current + 1));
@endphp

<div class="flex-aic-jcb gap-x">
    <div class="pagination">
        <div class="pagination-elements">

            {{-- Prev --}}
            @if($paginator)
                <a href="{{ $paginator->previousPageUrl() ?? '#' }}"
                   class="pagination-item {{ $current <= 1 ? 'disabled' : '' }}">&lt;</a>
            @else
                <div class="pagination-item {{ $current <= 1 ? 'disabled' : '' }}">&lt;</div>
            @endif

            {{-- Page numbers --}}
            @foreach($window as $page)
                @if($paginator)
                    <a href="{{ $paginator->url($page) }}"
                       class="pagination-item {{ $page === $current ? 'active' : '' }}">
                        {{ $page }}
                    </a>
                @else
                    <div class="pagination-item {{ $page === $current ? 'active' : '' }}">
                        {{ $page }}
                    </div>
                @endif
            @endforeach

            {{-- Next --}}
            @if($paginator)
                <a href="{{ $paginator->nextPageUrl() ?? '#' }}"
                   class="pagination-item {{ $current >= $last ? 'disabled' : '' }}">&gt;</a>
            @else
                <div class="pagination-item {{ $current >= $last ? 'disabled' : '' }}">&gt;</div>
            @endif

        </div>
    </div>

    <div class="pagination-per-page">
        <span>Per Page : </span>
        <select onchange="window.location.href = updateQueryParam('{{ $perPageKey }}', this.value)">
            @foreach($perPageOpts as $opt)
                <option {{ ($paginator ? $paginator->perPage() : 10) == $opt ? 'selected' : '' }}>
                    {{ $opt }}
                </option>
            @endforeach
        </select>
    </div>
</div>

@once
    @push('scripts')
    <script>
        function updateQueryParam(key, value) {
            const url = new URL(window.location.href);
            url.searchParams.set(key, value);
            url.searchParams.set('page', 1);
            return url.toString();
        }
    </script>
    @endpush
@endonce

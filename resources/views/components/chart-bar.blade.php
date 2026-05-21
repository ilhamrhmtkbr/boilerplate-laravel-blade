@props([
    'id'    => 'chart-bar-' . uniqid(),
    'name'  => 'Bar Chart',
    'stats' => [],   // {{-- [['label' => 'Jan', 'value' => 450], ...] --}}
])

{{--
    Usage:
    <x-chart-bar name="Revenue Bulanan" :stats="[
        ['label' => 'Jan', 'value' => 450],
        ['label' => 'Feb', 'value' => 590],
        ['label' => 'Mar', 'value' => 800],
    ]"/>

    NOTE: Chart.js dimuat otomatis via CDN — tidak perlu npm.
--}}

@once
@push('styles')
<style>
.blade-chart-card {
    background: var(--bg-color, #fff);
    border-radius: 12px;
    box-shadow: var(--box-shadow, 0 1px 3px rgba(0,0,0,.08));
    border: 1px solid var(--border-color, #dee2e6);
    padding: 24px;
    width: 100%;
    max-width: 500px;
    box-sizing: border-box;
}
.blade-chart-header {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 24px;
}
.blade-chart-icon {
    display: grid;
    place-items: center;
    width: 36px; height: 36px;
    border-radius: 8px;
    background: var(--transprimary-color, rgba(79,70,229,.08));
    flex-shrink: 0;
}
.blade-chart-icon svg { fill: var(--primary-color, #4f46e5); }
.blade-chart-title {
    font-size: 1.05rem;
    font-weight: bold;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
    color: var(--text-color, #212529);
}
.blade-chart-canvas-wrap { height: 288px; width: 100%; }
.blade-chart-empty {
    display: flex; align-items: center; justify-content: center;
    height: 288px;
    font-size: .875rem;
    color: var(--link-color, #6b7280);
    font-style: italic;
}
</style>
@endpush
@endonce

<div class="blade-chart-card">
    <div class="blade-chart-header">
        <span class="blade-chart-icon">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24">
                <path fill-rule="evenodd" d="M7 2a5 5 0 0 0-5 5v10a5 5 0 0 0 5 5h10a5 5 0 0 0 5-5V7a5 5 0 0 0-5-5H7zm6 6a1 1 0 1 0-2 0v8a1 1 0 1 0 2 0V8zm-5 2a1 1 0 0 1 1 1v5a1 1 0 1 1-2 0v-5a1 1 0 0 1 1-1zm8 2a1 1 0 0 1 1 1v3a1 1 0 1 1-2 0v-3a1 1 0 0 1 1-1z"/>
            </svg>
        </span>
        <h3 class="blade-chart-title">{{ $name }}</h3>
    </div>

    @if(count($stats))
        <div class="blade-chart-canvas-wrap">
            <canvas id="{{ $id }}"></canvas>
        </div>
    @else
        <div class="blade-chart-empty">Memuat data...</div>
    @endif
</div>

@if(count($stats))
@push('scripts')
<script>
(function () {
    var canvasId = '{{ $id }}';
    var labels   = {!! json_encode(array_column($stats, 'label')) !!};
    var values   = {!! json_encode(array_column($stats, 'value')) !!};
    var name     = {{ json_encode($name) }};

    function init() {
        var ctx = document.getElementById(canvasId);
        if (!ctx || ctx._bladeChart) return;
        var primary = getComputedStyle(document.documentElement)
            .getPropertyValue('--primary-color').trim() || '#4f46e5';
        ctx._bladeChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: name,
                    data: values,
                    backgroundColor: primary,
                    hoverBackgroundColor: primary,
                    borderRadius: 8,
                    borderSkipped: false,
                    barThickness: 32,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: { padding: 12, backgroundColor: '#1f2937', cornerRadius: 8 },
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid:  { color: 'rgba(156,163,175,0.15)' },
                        ticks: { color: '#9ca3af', font: { size: 11 } },
                    },
                    x: {
                        grid:  { display: false },
                        ticks: { color: '#6b7280', font: { size: 12, weight: '500' } },
                    },
                },
                animation: { duration: 1200, easing: 'easeInOutQuart' },
            }
        });
    }

    /* Lazy-load Chart.js CDN — hanya satu kali meski banyak chart di halaman */
    if (typeof Chart !== 'undefined') {
        init();
    } else if (window.__chartjsLoading) {
        (window.__chartjsQueue = window.__chartjsQueue || []).push(init);
    } else {
        window.__chartjsLoading = true;
        (window.__chartjsQueue = window.__chartjsQueue || []).push(init);
        var s = document.createElement('script');
        s.src = 'https://cdn.jsdelivr.net/npm/chart.js@4/dist/chart.umd.min.js';
        s.onload = function () {
            (window.__chartjsQueue || []).forEach(function (fn) { fn(); });
            window.__chartjsQueue = [];
        };
        document.head.appendChild(s);
    }
})();
</script>
@endpush
@endif

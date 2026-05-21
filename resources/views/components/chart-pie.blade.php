@props([
    'id'    => 'chart-pie-' . uniqid(),
    'name'  => 'Pie Chart',
    'stats' => [],   // {{-- [['label'=>'Elektronik','value'=>500,'color'=>'#6366f1'], ...] --}}
])

{{--
    Usage:
    <x-chart-pie name="Distribusi Kategori" :stats="[
        ['label' => 'Elektronik', 'value' => 500, 'color' => '#6366f1'],
        ['label' => 'Fashion',    'value' => 320, 'color' => '#f59e0b'],
        ['label' => 'Makanan',    'value' => 180],
    ]"/>
--}}

<div class="blade-chart-card" style="max-width:420px;">
    <div class="blade-chart-header">
        <span class="blade-chart-icon">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 32 32" style="fill:var(--primary-color,#4f46e5)">
                <path d="M15 0v17.3l15.947 4.784C31.568 20.543 32 18.688 32 16.571 32 7.419 23.453 0 15 0h0zm-2 3c-6.971.728-13 7.026-13 14.5C0 25.508 6.492 32 14.5 32c5.897 0 10.963-3.526 13.229-8.582L13 19V3h0z" fill-rule="evenodd"/>
            </svg>
        </span>
        <h3 class="blade-chart-title">{{ $name }}</h3>
    </div>

    @if(count($stats))
        <div style="height:256px;width:100%;display:flex;align-items:center;justify-content:center;">
            <canvas id="{{ $id }}"></canvas>
        </div>
    @else
        <div class="blade-chart-empty">Belum ada data</div>
    @endif
</div>

@if(count($stats))
@push('scripts')
<script>
(function () {
    var canvasId = '{{ $id }}';
    var DEFAULTS = ['#6366f1','#f59e0b','#10b981','#f43f5e','#3b82f6','#8b5cf6','#14b8a6','#fb923c'];
    var raw    = {!! json_encode($stats) !!};
    var labels = raw.map(function(i){ return i.label; });
    var values = raw.map(function(i){ return i.value; });
    var colors = raw.map(function(i, idx){ return i.color || DEFAULTS[idx % DEFAULTS.length]; });

    function init() {
        var ctx = document.getElementById(canvasId);
        if (!ctx || ctx._bladeChart) return;
        ctx._bladeChart = new Chart(ctx, {
            type: 'pie',
            data: { labels: labels, datasets: [{ data: values, backgroundColor: colors, borderWidth: 0, hoverOffset: 0 }] },
            options: {
                responsive: true, maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { usePointStyle: true, pointStyle: 'circle', padding: 20, font: { size: 12 } },
                    },
                    tooltip: {
                        backgroundColor: '#1f2937', padding: 12, cornerRadius: 8,
                        callbacks: {
                            label: function(ctx){ return '  ' + (ctx.label ? ctx.label + ': ' : '') + ctx.parsed + ' unit'; }
                        },
                    },
                },
                animation: { duration: 1200, easing: 'easeInOutQuart' },
            }
        });
    }

    if (typeof Chart !== 'undefined') { init(); }
    else if (window.__chartjsLoading) { (window.__chartjsQueue = window.__chartjsQueue || []).push(init); }
    else {
        window.__chartjsLoading = true;
        (window.__chartjsQueue = window.__chartjsQueue || []).push(init);
        var s = document.createElement('script');
        s.src = 'https://cdn.jsdelivr.net/npm/chart.js@4/dist/chart.umd.min.js';
        s.onload = function(){ (window.__chartjsQueue||[]).forEach(function(fn){fn();}); window.__chartjsQueue=[]; };
        document.head.appendChild(s);
    }
})();
</script>
@endpush
@endif

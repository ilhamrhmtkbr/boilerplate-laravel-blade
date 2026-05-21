@props([
    'id'    => 'chart-doughnut-' . uniqid(),
    'name'  => 'Doughnut Chart',
    'stats' => [],   // {{-- [['label'=>'Sales','value'=>500,'color'=>'#6366f1'], ...] --}}
])

{{--
    Usage:
    <x-chart-doughnut name="Transaksi" :stats="[
        ['label' => 'Penjualan', 'value' => 500, 'color' => '#6366f1'],
        ['label' => 'Retur',     'value' => 20,  'color' => '#f59e0b'],
        ['label' => 'Pending',   'value' => 45],
    ]"/>

    NOTE: 'color' bersifat opsional — jika tidak diisi, warna otomatis.
--}}

@once
@push('styles')
<style>
.blade-chart-doughnut-wrap {
    position: relative;
    height: 224px;
    width: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
}
.blade-chart-doughnut-center {
    position: absolute;
    inset: 0;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    pointer-events: none;
}
.blade-chart-doughnut-total {
    font-size: 1.5rem;
    font-weight: bold;
    color: var(--text-color, #212529);
}
.blade-chart-doughnut-label {
    font-size: .625rem;
    text-transform: uppercase;
    letter-spacing: .1em;
    color: var(--link-color, #6b7280);
    margin-top: 2px;
}
</style>
@endpush
@endonce

@php
    $total = array_sum(array_column($stats, 'value'));
@endphp

<div class="blade-chart-card" style="max-width:420px;">
    <div class="blade-chart-header">
        <span class="blade-chart-icon">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 15 15" style="fill:var(--primary-color,#4f46e5)">
                <path d="M0 7.5A7.5 7.5 0 0 1 7 .016v4.019A3.5 3.5 0 0 0 7.5 11a3.48 3.48 0 0 0 2.096-.697l2.842 2.842A7.47 7.47 0 0 1 7.5 15 7.5 7.5 0 0 1 0 7.5zm13.145 4.938A7.47 7.47 0 0 0 15 7.5c0-1.034-.209-2.018-.587-2.914l-3.658 1.626A3.49 3.49 0 0 1 11 7.5a3.48 3.48 0 0 1-.697 2.096l2.842 2.842zM8 4.035V.016a7.5 7.5 0 0 1 5.963 3.675L10.254 5.34A3.5 3.5 0 0 0 8 4.035z"/>
            </svg>
        </span>
        <h3 class="blade-chart-title">{{ $name }}</h3>
    </div>

    @if(count($stats))
        <div class="blade-chart-doughnut-wrap">
            <canvas id="{{ $id }}"></canvas>
            <div class="blade-chart-doughnut-center">
                <span class="blade-chart-doughnut-total">{{ $total }}</span>
                <span class="blade-chart-doughnut-label">Total</span>
            </div>
        </div>
    @else
        <div class="blade-chart-empty">Data kosong</div>
    @endif
</div>

@if(count($stats))
@push('scripts')
<script>
(function () {
    var canvasId = '{{ $id }}';
    var DEFAULTS = ['#6366f1','#f59e0b','#10b981','#f43f5e','#3b82f6','#8b5cf6','#14b8a6','#fb923c'];
    var raw = {!! json_encode($stats) !!};
    var labels = raw.map(function(i){ return i.label; });
    var values = raw.map(function(i){ return i.value; });
    var colors = raw.map(function(i, idx){ return i.color || DEFAULTS[idx % DEFAULTS.length]; });

    function init() {
        var ctx = document.getElementById(canvasId);
        if (!ctx || ctx._bladeChart) return;
        ctx._bladeChart = new Chart(ctx, {
            type: 'doughnut',
            data: { labels: labels, datasets: [{ data: values, backgroundColor: colors, borderWidth: 0, hoverOffset: 6 }] },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '72%',
                plugins: {
                    legend: {
                        position: 'right',
                        labels: { usePointStyle: true, pointStyle: 'circle', boxWidth: 8, padding: 16, font: { size: 12 } },
                    },
                    tooltip: { backgroundColor: '#1f2937', padding: 12, cornerRadius: 8 },
                },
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

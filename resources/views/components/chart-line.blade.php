@props([
    'id'     => 'chart-line-' . uniqid(),
    'name'   => 'Line Chart',
    'stats'  => [],    // {{-- single: [['label'=>'Jan','value'=>120], ...] --}}
    'multi'  => [],    // {{-- multi:  [['label'=>'Revenue','color'=>'#6366f1','data'=>[['label'=>'Jan','value'=>400],...]], ...] --}}
    'smooth' => true,
])

{{--
    Usage — single line:
    <x-chart-line name="Pengunjung" :stats="[
        ['label' => 'Jan', 'value' => 120],
        ['label' => 'Feb', 'value' => 380],
    ]"/>

    Usage — multi line:
    <x-chart-line name="Revenue vs Expense" :multi="[
        ['label' => 'Revenue', 'color' => '#6366f1', 'data' => [['label'=>'Jan','value'=>400],['label'=>'Feb','value'=>600]]],
        ['label' => 'Expense', 'color' => '#f43f5e', 'data' => [['label'=>'Jan','value'=>200],['label'=>'Feb','value'=>350]]],
    ]"/>
--}}

@php $isMulti = count($multi) > 0; @endphp

<div class="blade-chart-card">
    <div class="blade-chart-header">
        <span class="blade-chart-icon">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                 stroke="var(--primary-color,#4f46e5)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/>
            </svg>
        </span>
        <h3 class="blade-chart-title">{{ $name }}</h3>
    </div>

    @if($isMulti || count($stats))
        <div class="blade-chart-canvas-wrap">
            <canvas id="{{ $id }}"></canvas>
        </div>
    @else
        <div class="blade-chart-empty">Memuat data...</div>
    @endif
</div>

@if($isMulti || count($stats))
@push('scripts')
<script>
(function () {
    var canvasId = '{{ $id }}';
    var isMulti  = {{ $isMulti ? 'true' : 'false' }};
    var smooth   = {{ $smooth ? 'true' : 'false' }};
    var statsRaw = {!! json_encode($stats) !!};
    var multiRaw = {!! json_encode($multi) !!};
    var name     = {{ json_encode($name) }};
    var COLORS   = ['#6366f1','#f43f5e','#10b981','#f59e0b','#3b82f6','#8b5cf6','#14b8a6','#fb923c'];

    function makeDataset(label, data, color, tension) {
        return {
            label: label, data: data.map(function(i){ return i.value; }),
            borderColor: color, backgroundColor: color + '22',
            borderWidth: 2.5, pointRadius: 4, pointHoverRadius: 6,
            pointBackgroundColor: color, tension: tension, fill: true,
        };
    }

    function init() {
        var ctx = document.getElementById(canvasId);
        if (!ctx || ctx._bladeChart) return;
        var tension = smooth ? 0.4 : 0;
        var chartData;
        if (isMulti) {
            chartData = {
                labels: multiRaw[0].data.map(function(i){ return i.label; }),
                datasets: multiRaw.map(function(s, idx){
                    return makeDataset(s.label, s.data, s.color || COLORS[idx % COLORS.length], tension);
                })
            };
        } else {
            chartData = {
                labels: statsRaw.map(function(i){ return i.label; }),
                datasets: [ makeDataset(name, statsRaw, COLORS[0], tension) ]
            };
        }
        ctx._bladeChart = new Chart(ctx, {
            type: 'line', data: chartData,
            options: {
                responsive: true, maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                plugins: {
                    legend: {
                        display: true, position: 'top', align: 'end',
                        labels: { usePointStyle: true, pointStyle: 'circle', boxWidth: 8, padding: 16, font: { size: 12 } },
                    },
                    tooltip: { backgroundColor: '#1f2937', padding: 12, cornerRadius: 8 },
                },
                scales: {
                    y: { beginAtZero: true, grid: { color: 'rgba(156,163,175,0.15)' }, ticks: { color: '#9ca3af', font: { size: 11 } } },
                    x: { grid: { display: false }, ticks: { color: '#6b7280', font: { size: 12, weight: '500' } } },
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

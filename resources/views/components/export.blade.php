@props([
    'id'       => 'export-' . uniqid(),
    'pdfUrl'   => '',   // {{-- route URL untuk export PDF --}}
    'excelUrl' => '',   // {{-- route URL untuk export Excel --}}
    'branches' => [],   // {{-- [['id'=>1,'name'=>'Cabang A'], ...] (opsional) --}}
])

{{--
    Usage:
    <x-export
        pdf-url="{{ route('finance.accounts.export.pdf') }}"
        excel-url="{{ route('finance.accounts.export.excel') }}"
    />

    With branch filter:
    <x-export
        pdf-url="{{ route('finance.accounts.export.pdf') }}"
        excel-url="{{ route('finance.accounts.export.excel') }}"
        :branches="$branches"
    />
--}}

@once
@push('styles')
<style>
.export-trigger {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    cursor: pointer;
    border: 1px solid var(--border-color, #dee2e6);
    border-radius: 4px;
    padding: 6px 16px;
    background: transparent;
    font-size: .875rem;
    color: var(--text-color, #212529);
    transition: border-color .15s, color .15s;
}
.export-trigger:hover { border-color: var(--primary-color, #4f46e5); color: var(--primary-color, #4f46e5); }
.export-trigger svg { fill: currentColor; width: 16px; height: 16px; }

.export-modal-overlay {
    display: none;
    position: fixed; inset: 0;
    background: rgba(33,37,41,.6);
    z-index: 200;
    align-items: center;
    justify-content: center;
}
.export-modal-overlay.show { display: flex; }

.export-modal-box {
    background: var(--bg-color, #fff);
    border-radius: 12px;
    box-shadow: 0 20px 40px rgba(0,0,0,.18);
    padding: 28px;
    width: 90vw;
    max-width: 560px;
    max-height: 90vh;
    overflow-y: auto;
    box-sizing: border-box;
}

.export-modal-head {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    padding-bottom: 16px;
    margin-bottom: 16px;
    border-bottom: 1px solid var(--border-color, #dee2e6);
}
.export-modal-head h3 { font-size: 1.1rem; font-weight: 600; color: var(--text-color,#212529); margin: 0 0 4px; }
.export-modal-head p  { font-size: .8rem; color: var(--link-color, #6b7280); margin: 0; }
.export-modal-close {
    cursor: pointer;
    width: 24px; height: 24px;
    border-radius: 50%;
    border: 2px solid var(--danger-color, #dc2626);
    color: var(--danger-color, #dc2626);
    display: flex; align-items: center; justify-content: center;
    font-size: .75rem; flex-shrink: 0;
    background: transparent;
    transition: background .15s, color .15s;
}
.export-modal-close:hover { background: var(--danger-color,#dc2626); color: #fff; }

.export-presets { padding: 12px 0; }
.export-presets p { font-weight: 600; margin: 0 0 8px; font-size: .875rem; }
.export-preset-list { display: flex; flex-wrap: wrap; gap: 6px; }
.export-preset-btn {
    padding: 4px 12px;
    border-radius: 999px;
    border: 1px solid var(--border-color,#dee2e6);
    font-size: .8rem;
    cursor: pointer;
    background: transparent;
    color: var(--link-color,#6b7280);
    transition: border-color .15s, color .15s, background .15s;
}
.export-preset-btn:hover { border-color: var(--primary-color,#4f46e5); color: var(--primary-color,#4f46e5); background: var(--transprimary-color,rgba(79,70,229,.08)); }

.export-form-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(130px, 1fr));
    gap: 12px;
    padding: 12px 0;
    border-bottom: 1px solid var(--border-color,#dee2e6);
    margin-bottom: 16px;
}
.export-form-group label { display: block; font-size: .8rem; font-weight: 600; margin-bottom: 4px; }
.export-form-group input,
.export-form-group select {
    width: 100%;
    border: 1px solid var(--border-color,#dee2e6);
    border-radius: 6px;
    padding: 6px 10px;
    font-size: .8rem;
    box-sizing: border-box;
    background: var(--bg-color,#fff);
    color: var(--text-color,#212529);
    cursor: pointer;
    outline: none;
    transition: border-color .15s;
}
.export-form-group input:focus,
.export-form-group select:focus { border-color: var(--primary-color,#4f46e5); }

.export-actions {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;
}
.export-btn-pdf {
    padding: 7px 18px; border-radius: 6px; cursor: pointer;
    border: 1px solid var(--border-color,#dee2e6);
    font-size: .8rem; font-weight: 600;
    background: transparent; color: var(--text-color,#212529);
    transition: border-color .15s, color .15s;
}
.export-btn-pdf:hover { border-color: var(--primary-color,#4f46e5); color: var(--primary-color,#4f46e5); }
.export-btn-excel {
    padding: 7px 18px; border-radius: 6px; cursor: pointer;
    border: 1px solid var(--border-color,#dee2e6);
    font-size: .8rem; font-weight: 600;
    background: transparent; color: var(--success-color,#16a34a);
    border-color: var(--success-color,#16a34a);
    transition: background .15s, color .15s;
}
.export-btn-excel:hover { background: var(--success-color,#16a34a); color: #fff; }
.export-note { font-size: .75rem; color: var(--link-color,#6b7280); margin-left: auto; }
</style>
@endpush
@endonce

{{-- ── Trigger Button ── --}}
<div class="export-trigger" onclick="document.getElementById('{{ $id }}').classList.add('show')">
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 459.636 459.636">
        <path d="M424.621 50.643H136.299c-19.307 0-35.015 15.707-35.015 35.014v52.272h41.669c12.94-31.165 53.868-39.785 78.182-15.461l73.448 73.448c18.737 18.736 18.741 49.064.001 67.802l-73.447 73.447c-24.303 24.307-65.232 15.735-78.184-15.458h-41.669v52.272c0 19.307 15.707 35.014 35.015 35.014h288.322c19.307 0 35.015-15.707 35.015-35.014V85.657c0-19.307-15.707-35.014-35.015-35.014zM171.254 303.266c0 14.182 17.221 21.362 27.281 11.3l73.449-73.449c6.241-6.241 6.242-16.359 0-22.6l-73.449-73.449c-10.038-10.043-27.281-2.903-27.281 11.3v13.522H15.981C7.155 169.891 0 177.046 0 185.872v87.891c0 8.826 7.155 15.981 15.981 15.981l155.273.001v13.521z"/>
    </svg>
    <span>Export</span>
</div>

{{-- ── Modal Overlay ── --}}
<div class="export-modal-overlay" id="{{ $id }}" onclick="if(event.target===this)this.classList.remove('show')">
    <div class="export-modal-box">

        {{-- Header --}}
        <div class="export-modal-head">
            <div>
                <h3>Export Laporan</h3>
                <p>Pilih filter lalu export dalam format yang diinginkan</p>
            </div>
            <button class="export-modal-close" onclick="document.getElementById('{{ $id }}').classList.remove('show')" type="button">✕</button>
        </div>

        {{-- Preset Periode --}}
        <div class="export-presets">
            <p>Preset Periode</p>
            <div class="export-preset-list" id="{{ $id }}-presets">
                <button class="export-preset-btn" data-preset="today"      type="button">Hari Ini</button>
                <button class="export-preset-btn" data-preset="this_week"  type="button">Minggu Ini</button>
                <button class="export-preset-btn" data-preset="this_month" type="button">Bulan Ini</button>
                <button class="export-preset-btn" data-preset="last_month" type="button">Bulan Lalu</button>
                <button class="export-preset-btn" data-preset="this_year"  type="button">Tahun Ini</button>
            </div>
        </div>

        {{-- Form Filter --}}
        <div class="export-form-grid">
            <div class="export-form-group">
                <label>Tanggal Mulai</label>
                <input type="date" id="{{ $id }}-start"/>
            </div>
            <div class="export-form-group">
                <label>Tanggal Akhir</label>
                <input type="date" id="{{ $id }}-end"/>
            </div>
            @if(count($branches))
            <div class="export-form-group">
                <label>Cabang</label>
                <select id="{{ $id }}-branch">
                    <option value="">Semua Cabang</option>
                    @foreach($branches as $branch)
                        <option value="{{ $branch['id'] }}">{{ $branch['name'] }}</option>
                    @endforeach
                </select>
            </div>
            @endif
            <div class="export-form-group">
                <label>Tampilkan per</label>
                <select id="{{ $id }}-groupby">
                    <option value="daily">Harian</option>
                    <option value="monthly">Bulanan</option>
                </select>
            </div>
        </div>

        {{-- Export Buttons --}}
        <div class="export-actions">
            <button class="export-btn-pdf"   type="button" onclick="doExport('{{ $id }}','pdf',   '{{ $pdfUrl }}')">Export PDF</button>
            <button class="export-btn-excel" type="button" onclick="doExport('{{ $id }}','excel', '{{ $excelUrl }}')">Export Excel</button>
            <span class="export-note">File akan ter-download otomatis</span>
        </div>

    </div>
</div>

@once
@push('scripts')
<script>
function doExport(id, type, baseUrl) {
    var start   = document.getElementById(id + '-start')?.value   || '';
    var end     = document.getElementById(id + '-end')?.value     || '';
    var branch  = document.getElementById(id + '-branch')?.value  || '';
    var groupby = document.getElementById(id + '-groupby')?.value || 'daily';
    var params  = new URLSearchParams();
    if (start)   params.set('start_date', start);
    if (end)     params.set('end_date',   end);
    if (branch)  params.set('branch_id',  branch);
    if (groupby) params.set('group_by',   groupby);
    window.open(baseUrl + (params.toString() ? '?' + params.toString() : ''), '_blank');
}

function exportSetPreset(id, preset) {
    var now   = new Date();
    var today = now.toISOString().split('T')[0];
    var map   = {
        today:      { start: today, end: today },
        this_week:  { start: (function(){ var d=new Date(now); d.setDate(d.getDate()-(d.getDay()||7)+1); return d.toISOString().split('T')[0]; })(), end: today },
        this_month: { start: now.getFullYear()+'-'+String(now.getMonth()+1).padStart(2,'0')+'-01', end: today },
        last_month: { start: (function(){ var d=new Date(now.getFullYear(),now.getMonth()-1,1); return d.toISOString().split('T')[0]; })(), end: (function(){ var d=new Date(now.getFullYear(),now.getMonth(),0); return d.toISOString().split('T')[0]; })() },
        this_year:  { start: now.getFullYear()+'-01-01', end: today },
    };
    if (!map[preset]) return;
    var s = document.getElementById(id+'-start'); if (s) s.value = map[preset].start;
    var e = document.getElementById(id+'-end');   if (e) e.value = map[preset].end;
}

document.querySelectorAll('[id$="-presets"] .export-preset-btn').forEach(function(btn) {
    btn.addEventListener('click', function() {
        var modalId = this.closest('.export-modal-overlay').id;
        exportSetPreset(modalId, this.dataset.preset);
    });
});

/* Init default date (bulan ini) */
document.addEventListener('DOMContentLoaded', function(){
    document.querySelectorAll('.export-modal-overlay').forEach(function(modal){
        exportSetPreset(modal.id, 'this_month');
    });
});
</script>
@endpush
@endonce

{{-- Disertakan SETELAH <x-export>: mengganti doExport() agar ?search dan ?sort ikut terkirim. --}}
@push('scripts')
<script>
    window.doExport = function (id, type, baseUrl) {
        const url = new URL(baseUrl, window.location.origin);
        const current = new URLSearchParams(window.location.search);

        ['search', 'sort'].forEach(function (key) {
            if (current.get(key)) url.searchParams.set(key, current.get(key));
        });

        const start = document.getElementById(id + '-start')?.value;
        const end = document.getElementById(id + '-end')?.value;
        if (start) url.searchParams.set('start_date', start);
        if (end) url.searchParams.set('end_date', end);

        window.open(url.toString(), '_blank');
    };
</script>
@endpush

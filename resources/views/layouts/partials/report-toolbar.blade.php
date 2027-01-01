{{-- Toolbar halaman hasil laporan. Parameter: $back (URL kembali ke form filter). Tidak ikut tercetak. --}}
<div class="report-toolbar d-flex justify-content-end gap-1 mb-3 d-print-none">
    <a href="{{ $back }}" class="btn btn-light btn-sm">
        <i class="mdi mdi-arrow-left me-1"></i> Ubah Filter
    </a>
    <button type="button" class="btn btn-primary btn-sm" onclick="window.print()">
        <i class="mdi mdi-printer me-1"></i> Cetak / Simpan PDF
    </button>
</div>

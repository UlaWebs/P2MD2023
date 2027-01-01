{{-- Gaya cetak laporan: sembunyikan kerangka aplikasi agar hanya isi laporan yang tercetak.
     Sertakan via @push('styles') @include('layouts.partials.print-styles') @endpush --}}
<style>
    @media print {
        .left-side-menu,
        .navbar-custom,
        .footer,
        .right-bar,
        .rightbar-overlay,
        .report-toolbar,
        .alert {
            display: none !important;
        }

        .content-page {
            margin-left: 0 !important;
            padding: 0 !important;
            margin-top: 0 !important;
        }

        .content-page .content {
            padding: 0 !important;
        }

        .card {
            box-shadow: none !important;
            border: 0 !important;
        }

        .table td,
        .table th {
            padding: .3rem .5rem !important;
        }

        body {
            background: #fff !important;
        }
    }

    .report-table td.report-indent {
        padding-left: 2rem;
    }
</style>

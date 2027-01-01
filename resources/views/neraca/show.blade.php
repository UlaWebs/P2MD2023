<x-app-layout>
    @section('title')
        {{ $title }}
    @endsection

    @push('styles')
        @include('layouts.partials.print-styles')
    @endpush

    @include('layouts.partials.report-toolbar', ['back' => route('neraca')])

    @php
        // Total dihitung sama seperti versi asli: menjumlah saldo seluruh baris (termasuk baris grup).
        $total_aktiva = collect($activa)->sum('saldo');
        $total_kewajiban = collect($kewajiban)->sum('saldo');
        $total_modal = collect($modal)->sum('saldo');
        $total_labarugi = collect($labarugi)->sum('saldo');
        $total_pasiva = $total_kewajiban + $total_modal + $total_labarugi;
    @endphp

    <div class="card">
        <div class="card-body">
            @include('layouts.partials.report-header', [
                'reportTitle' => $title,
                'periode' => 'Per ' . \Carbon\Carbon::parse($tgl)->format('d M Y'),
            ])

            <div class="row">
                {{-- AKTIVA --}}
                <div class="col-md-6">
                    <table class="table table-sm table-borderless report-table mb-0" width="100%">
                        <thead class="table-light">
                            <tr>
                                <th colspan="2">Aktiva</th>
                            </tr>
                        </thead>
                        <tbody>
                            @include('layouts.partials.report-account-rows', ['rows' => $activa])
                        </tbody>
                        <tfoot>
                            <tr class="table-light border-top border-2">
                                <th>Total Aktiva</th>
                                <th class="text-end">{{ number_format($total_aktiva, 2, ',', '.') }}</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                {{-- PASIVA --}}
                <div class="col-md-6">
                    <table class="table table-sm table-borderless report-table mb-0" width="100%">
                        <thead class="table-light">
                            <tr>
                                <th colspan="2">Pasiva</th>
                            </tr>
                        </thead>
                        <tbody>
                            @include('layouts.partials.report-account-rows', ['rows' => $kewajiban])
                            @include('layouts.partials.report-account-rows', ['rows' => $modal])
                            @foreach ($labarugi as $p)
                                <tr>
                                    <td class="fw-bold">Laba/Rugi Berjalan</td>
                                    <td class="text-end">{{ number_format($p->saldo, 2, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="table-light border-top border-2">
                                <th>Total Pasiva</th>
                                <th class="text-end">{{ number_format($total_pasiva, 2, ',', '.') }}</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            @if (round($total_aktiva, 2) != round($total_pasiva, 2))
                <div class="alert alert-warning mt-3 mb-0 d-print-none">
                    <i class="mdi mdi-alert-outline me-1"></i>
                    Total Aktiva dan Total Pasiva tidak seimbang (selisih
                    {{ number_format($total_aktiva - $total_pasiva, 2, ',', '.') }}).
                </div>
            @endif
        </div>
    </div>
</x-app-layout>

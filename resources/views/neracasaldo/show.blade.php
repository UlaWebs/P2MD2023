<x-app-layout>
    @section('title')
        {{ $title }}
    @endsection

    @push('styles')
        @include('layouts.partials.print-styles')
    @endpush

    @include('layouts.partials.report-toolbar', ['back' => route('neracasaldo')])

    @php
        // Urutan & sisi saldo sama seperti versi asli. D = kolom Debet, K = kolom Kredit.
        // Hanya akun non-grup (is_group == 0) yang ditampilkan dan dijumlah.
        $sections = [
            [$activa, 'D'],
            [$kewajiban, 'K'],
            [$modal, 'K'],
            [$pendapatan, 'K'],
            [$hpp, 'D'],
            [$beban, 'D'],
            [$pendapatan_lain, 'K'],
        ];
        $total_aktiva = 0; // total kolom Debet
        $total_pasiva = 0; // total kolom Kredit
    @endphp

    <div class="card">
        <div class="card-body">
            @include('layouts.partials.report-header', [
                'reportTitle' => $title,
                'periode' => 'Per ' . \Carbon\Carbon::parse($tgl)->format('d M Y'),
            ])

            <div class="table-responsive">
                <table class="table table-sm table-bordered table-hover mb-0" width="100%">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 15%;">Kode Akun</th>
                            <th>Nama Akun</th>
                            <th class="text-end" style="width: 20%;">Debet</th>
                            <th class="text-end" style="width: 20%;">Kredit</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($sections as [$rows, $side])
                            @foreach ($rows as $p)
                                @if ($p->is_group == 0)
                                    <tr>
                                        <td>{{ $p->kode_akun }}</td>
                                        <td>{{ $p->nama_akun }}</td>
                                        @if ($side == 'D')
                                            <td class="text-end">{{ number_format($p->saldo, 2, ',', '.') }}</td>
                                            <td></td>
                                            @php $total_aktiva = $total_aktiva + $p->saldo; @endphp
                                        @else
                                            <td></td>
                                            <td class="text-end">{{ number_format($p->saldo, 2, ',', '.') }}</td>
                                            @php $total_pasiva = $total_pasiva + $p->saldo; @endphp
                                        @endif
                                    </tr>
                                @endif
                            @endforeach
                        @endforeach
                    </tbody>
                    <tfoot class="table-light">
                        <tr>
                            <th colspan="2">Total</th>
                            <th class="text-end">{{ number_format($total_aktiva, 2, ',', '.') }}</th>
                            <th class="text-end">{{ number_format($total_pasiva, 2, ',', '.') }}</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>

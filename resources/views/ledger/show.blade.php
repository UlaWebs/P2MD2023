<x-app-layout>
    @section('title')
        {{ $title }}
    @endsection

    @push('styles')
        @include('layouts.partials.print-styles')
    @endpush

    @include('layouts.partials.report-toolbar', ['back' => route('ledger')])

    <div class="card">
        <div class="card-body">
            @include('layouts.partials.report-header', [
                'reportTitle' => $title,
                'periode' =>
                    \Carbon\Carbon::parse($tgl1)->format('d M Y') .
                    ' - ' .
                    \Carbon\Carbon::parse($tgl2)->format('d M Y'),
            ])

            @foreach ($data_akun as $akun)
                @php
                    $saldo = $akun->saldo_awal;
                    $is_debit_account = $akun->posisi == 'D';
                @endphp
                <div class="table-responsive mb-4">
                    <table class="table table-sm table-bordered mb-0" width="100%">
                        <thead>
                            <tr class="table-primary">
                                <th colspan="4">{{ $akun->kode_akun }} &mdash; {{ $akun->nama_akun }}</th>
                            </tr>
                            <tr>
                                <td colspan="3" class="fw-bold">Saldo Awal</td>
                                <td class="text-end fw-bold">{{ number_format($akun->saldo_awal, 2, ',', '.') }}</td>
                            </tr>
                            <tr class="table-light">
                                <th style="width: 20%;">Tanggal</th>
                                <th>Keterangan</th>
                                <th class="text-end" style="width: 15%;">Debet</th>
                                <th class="text-end" style="width: 15%;">Kredit</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($data_transaksi as $transaksi)
                                @if ($transaksi->id_akun == $akun->id_akun)
                                    <tr>
                                        <td>{{ date_format(date_create($transaksi->tgl_jurnal), 'd F Y') }}</td>
                                        <td>{{ $transaksi->keterangan }}</td>
                                        <td class="text-end">{{ number_format($transaksi->debet, 2, ',', '.') }}</td>
                                        <td class="text-end">{{ number_format($transaksi->kredit, 2, ',', '.') }}</td>
                                    </tr>
                                    @php
                                        if ($is_debit_account) {
                                            // Akun bertambah di debet dan berkurang di kredit
                                            $saldo += $transaksi->debet;
                                            $saldo -= $transaksi->kredit;
                                        } else {
                                            // Akun bertambah di kredit dan berkurang di debet
                                            $saldo -= $transaksi->debet;
                                            $saldo += $transaksi->kredit;
                                        }
                                    @endphp
                                @endif
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="table-light">
                                <th colspan="3">Saldo Akhir</th>
                                <th class="text-end">{{ number_format($saldo, 2, ',', '.') }}</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            @endforeach
        </div>
    </div>
</x-app-layout>

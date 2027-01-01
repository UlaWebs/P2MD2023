<x-app-layout>
    @section('title')
        {{ $title }}
    @endsection

    @push('styles')
        @include('layouts.partials.print-styles')
    @endpush

    @include('layouts.partials.report-toolbar', ['back' => route('laporancashflow')])

    <div class="card">
        <div class="card-body">
            @include('layouts.partials.report-header', [
                'reportTitle' => $title,
                'periode' =>
                    \Carbon\Carbon::parse($tgl1)->format('d M Y') .
                    ' - ' .
                    \Carbon\Carbon::parse($tgl2)->format('d M Y'),
            ])

            <div class="table-responsive">
                <table class="table table-sm table-bordered mb-0" width="100%">
                    <thead class="table-light">
                        <tr>
                            <th>Keterangan</th>
                            <th class="text-end" style="width: 22%;">Kas Masuk</th>
                            <th class="text-end" style="width: 22%;">Kas Keluar</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ([['Aktivitas Operasi', $data], ['Aktivitas Investasi', $data2]] as [$label, $rows])
                            <tr class="table-primary">
                                <th colspan="3">{{ $label }}</th>
                            </tr>
                            @foreach ($rows as $p)
                                @php
                                    $keterangan_transaksi = explode('#', $p->keterangan_transaksi);
                                    $ket = $keterangan_transaksi[1];
                                @endphp
                                <tr>
                                    <td class="ps-4">{{ $ket }}</td>
                                    @if ($keterangan_transaksi[2] == 'd')
                                        <td class="text-end">@currency($p->total_debet)</td>
                                        <td></td>
                                    @else
                                        <td></td>
                                        <td class="text-end">@currency($p->total_kredit)</td>
                                    @endif
                                </tr>
                            @endforeach
                        @endforeach
                        <tr class="table-primary">
                            <th colspan="3">Aktivitas Pendanaan</th>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>

<x-app-layout>
    @section('title')
        {{ $title }}
    @endsection

    @push('styles')
        @include('layouts.partials.print-styles')
    @endpush

    @include('layouts.partials.report-toolbar', ['back' => route('labarugi')])

    @php
        // Kelompok akun laba rugi: [judul total, koleksi]
        $sections = [
            ['Total Pendapatan', $pendapatan],
            ['Total Harga Pokok Penjualan', $hpp],
            ['Total Beban', $beban],
            ['Total Pendapatan Lain', $pendapatan_lain],
        ];
        $totals = [];
    @endphp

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
                <table class="table table-sm table-borderless report-table mb-0" width="100%">
                    <tbody>
                        @foreach ($sections as [$label, $rows])
                            @php $subtotal = 0; @endphp
                            @foreach ($rows as $p)
                                <tr>
                                    @if ($p->is_group == 1)
                                        <td colspan="2" class="fw-bold pt-3">{{ $p->nama_akun }}</td>
                                    @else
                                        <td class="report-indent">{{ $p->nama_akun }}</td>
                                        <td class="text-end">{{ number_format($p->saldo, 2, ',', '.') }}</td>
                                    @endif
                                </tr>
                                @php $subtotal = $subtotal + $p->saldo; @endphp
                            @endforeach
                            <tr class="border-top">
                                <td class="fw-bold">{{ $label }}</td>
                                <td class="text-end fw-bold">{{ number_format($subtotal, 2, ',', '.') }}</td>
                            </tr>
                            @php $totals[] = $subtotal; @endphp
                        @endforeach
                    </tbody>
                    <tfoot>
                        @php
                            // Laba/Rugi = Pendapatan - HPP - Beban + Pendapatan Lain (sama dengan rumus asli)
                            $labaRugi = $totals[0] - $totals[1] - $totals[2] + $totals[3];
                        @endphp
                        <tr class="table-light border-top border-2">
                            <th class="fs-5">Laba / Rugi</th>
                            <th class="text-end fs-5 {{ $labaRugi < 0 ? 'text-danger' : 'text-success' }}">
                                {{ number_format($labaRugi, 2, ',', '.') }}
                            </th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>

<x-app-layout>
    @section('title')
        {{ $title }}
    @endsection

    @push('styles')
        @include('layouts.partials.print-styles')
    @endpush

    @include('layouts.partials.report-toolbar', ['back' => route('laporanproduksi')])

    @php
        $total_bbb = collect($bbb)->sum('total_bbb');
        $total_btk = collect($btk)->sum('total_biaya_tenaga_kerja');
        $total_bop = collect($bop)->sum('total_bop');
    @endphp

    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="card">
                <div class="card-body">
                    @include('layouts.partials.report-header', ['reportTitle' => $title, 'periode' => null])

                    <table class="table table-sm table-borderless report-table mb-0" width="100%">
                        <tbody>
                            <tr class="table-light">
                                <th colspan="2">Bahan Baku</th>
                            </tr>
                            @foreach ($bbb as $p)
                                <tr>
                                    <td class="report-indent">{{ $p->nama_item }}</td>
                                    <td class="text-end">{{ number_format($p->total_bbb, 2, ',', '.') }}</td>
                                </tr>
                            @endforeach
                            <tr class="border-top">
                                <td class="fw-bold">Total Bahan Baku</td>
                                <td class="text-end fw-bold">{{ number_format($total_bbb, 2, ',', '.') }}</td>
                            </tr>

                            <tr class="table-light">
                                <th colspan="2">Tenaga Kerja</th>
                            </tr>
                            @foreach ($btk as $p)
                                <tr>
                                    <td class="report-indent">{{ $p->nama_pekerja }}</td>
                                    <td class="text-end">{{ number_format($p->total_biaya_tenaga_kerja, 2, ',', '.') }}</td>
                                </tr>
                            @endforeach
                            <tr class="border-top">
                                <td class="fw-bold">Total Biaya Tenaga Kerja</td>
                                <td class="text-end fw-bold">{{ number_format($total_btk, 2, ',', '.') }}</td>
                            </tr>

                            <tr class="table-light">
                                <th colspan="2">Overhead</th>
                            </tr>
                            @foreach ($bop as $p)
                                <tr>
                                    <td class="report-indent">{{ $p->nama_item }}</td>
                                    <td class="text-end">{{ number_format($p->total_bop, 2, ',', '.') }}</td>
                                </tr>
                            @endforeach
                            <tr class="border-top">
                                <td class="fw-bold">Total Biaya Overhead</td>
                                <td class="text-end fw-bold">{{ number_format($total_bop, 2, ',', '.') }}</td>
                            </tr>
                        </tbody>
                        <tfoot>
                            <tr class="table-light border-top border-2">
                                <th class="fs-5">Total Biaya Produksi</th>
                                <th class="text-end fs-5">{{ number_format($total_btk + $total_bbb + $total_bop, 2, ',', '.') }}</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

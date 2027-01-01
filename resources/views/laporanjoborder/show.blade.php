<x-app-layout>
    @section('title')
        {{ $title }}
    @endsection

    @push('styles')
        @include('layouts.partials.print-styles')
        <style>
            @media print {
                .joborder-sheet {
                    page-break-after: always;
                }
            }
        </style>
    @endpush

    @include('layouts.partials.report-toolbar', ['back' => route('laporanjoborder')])

    @foreach ($header as $h)
        @php
            $kuantitas = 0;
            $produk = [];
            foreach ($output as $o) {
                if ($h->id_produksi_header == $o->id_produksi_header) {
                    $produk[] = $o;
                    $kuantitas = $kuantitas + $o->kuantitas;
                }
            }
            $rows_bbb = collect($bbb)->where('id_produksi_header', $h->id_produksi_header);
            $rows_btk = collect($btk)->where('id_produksi_header', $h->id_produksi_header);
            $rows_bop = collect($bop)->where('id_produksi_header', $h->id_produksi_header);
            $sum_bbb = $rows_bbb->sum('total_bbb');
            $sum_btk = $rows_btk->sum('total_biaya_tenaga_kerja');
            $sum_bop = $rows_bop->sum('total_bop');
            $sum_total = $sum_bbb + $sum_btk + $sum_bop;
            // Cegah pembagian nol jika produksi belum punya output
            $perUnit = fn($v) => $kuantitas > 0 ? $v / $kuantitas : 0;
            $costGroups = [
                ['Bahan Baku', $rows_bbb, 'nama_item', 'total_bbb', $sum_bbb],
                ['Tenaga Kerja', $rows_btk, 'nama_pekerja', 'total_biaya_tenaga_kerja', $sum_btk],
                ['Overhead Pabrik', $rows_bop, 'nama_item', 'total_bop', $sum_bop],
            ];
        @endphp

        <div class="card joborder-sheet">
            <div class="card-body">
                @include('layouts.partials.report-header', ['reportTitle' => $title, 'periode' => null])

                {{-- Identitas produksi --}}
                <div class="row mb-3">
                    <div class="col-md-6">
                        <dl class="row mb-0">
                            <dt class="col-5">No Produksi</dt>
                            <dd class="col-7 mb-1">{{ $h->no_produksi }}</dd>
                            @foreach ($produk as $o)
                                <dt class="col-5">Nama Produk</dt>
                                <dd class="col-7 mb-1">{{ $o->nama_item }}</dd>
                                <dt class="col-5">Jumlah Unit Dibuat</dt>
                                <dd class="col-7 mb-1">{{ $o->kuantitas }}</dd>
                            @endforeach
                        </dl>
                    </div>
                    <div class="col-md-6">
                        <dl class="row mb-0">
                            <dt class="col-5">Tanggal Mulai</dt>
                            <dd class="col-7 mb-1">{{ $h->tgl_produksi }}</dd>
                            <dt class="col-5">Tanggal Selesai</dt>
                            <dd class="col-7 mb-1">{{ $h->tgl_selesai }}</dd>
                        </dl>
                    </div>
                </div>

                <h5 class="text-center mb-3">Biaya yang Dikeluarkan dan Dibebankan</h5>
                <div class="row">
                    @foreach ($costGroups as [$label, $rows, $nameField, $valueField, $sum])
                        <div class="col-md-4">
                            <table class="table table-sm table-bordered" width="100%">
                                <thead class="table-light">
                                    <tr>
                                        <th>{{ $label }}</th>
                                        <th class="text-end">Biaya</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($rows as $r)
                                        <tr>
                                            <td>{{ $r->{$nameField} }}</td>
                                            <td class="text-end">{{ number_format($r->{$valueField}, 2, ',', '.') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr class="table-light">
                                        <th>Total</th>
                                        <th class="text-end">{{ number_format($sum, 2, ',', '.') }}</th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    @endforeach
                </div>

                <h5 class="text-center mb-3">Ringkasan Total Biaya dan Biaya Per Unit</h5>
                <div class="table-responsive">
                    <table class="table table-sm table-bordered mb-0" width="100%">
                        <thead class="table-light">
                            <tr>
                                <th></th>
                                <th class="text-end" style="width: 20%;">Total Biaya</th>
                                <th class="text-end" style="width: 20%;">Biaya Per Unit</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Biaya Bahan Baku</td>
                                <td class="text-end">{{ number_format($sum_bbb, 2, ',', '.') }}</td>
                                <td class="text-end">{{ number_format($perUnit($sum_bbb), 2, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <td>Biaya Tenaga Kerja</td>
                                <td class="text-end">{{ number_format($sum_btk, 2, ',', '.') }}</td>
                                <td class="text-end">{{ number_format($perUnit($sum_btk), 2, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <td>Biaya Overhead Pabrik</td>
                                <td class="text-end">{{ number_format($sum_bop, 2, ',', '.') }}</td>
                                <td class="text-end">{{ number_format($perUnit($sum_bop), 2, ',', '.') }}</td>
                            </tr>
                        </tbody>
                        <tfoot>
                            <tr class="table-light">
                                <th>Biaya Barang Jadi yang Diproduksi</th>
                                <th class="text-end">{{ number_format($sum_total, 2, ',', '.') }}</th>
                                <th class="text-end">{{ number_format($perUnit($sum_total), 2, ',', '.') }}</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    @endforeach
</x-app-layout>

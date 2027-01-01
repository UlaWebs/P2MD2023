<x-app-layout>
    @section('title')
        {{ $title }}
    @endsection

    @push('styles')
        @include('layouts.partials.print-styles')
    @endpush

    @include('layouts.partials.report-toolbar', ['back' => route('laporanpenjualan')])

    <div class="card">
        <div class="card-body">
            @include('layouts.partials.report-header', [
                'reportTitle' => $title,
                'periode' => $jenis == 'k' ? 'Penjualan Kredit' : 'Penjualan Tunai',
            ])

            @if ($jenis == 'k')
                @foreach ($data_header as $header)
                    <div class="border rounded p-3 mb-4">
                        <div class="row mb-2">
                            <div class="col-md-6">
                                <dl class="row mb-0">
                                    <dt class="col-5">Tanggal</dt>
                                    <dd class="col-7 mb-1">{{ date_format(date_create($header->tgl_pengiriman), 'd F Y') }}</dd>
                                    <dt class="col-5">No. Referensi</dt>
                                    <dd class="col-7 mb-1">{{ $header->no_pengiriman }}</dd>
                                </dl>
                            </div>
                            <div class="col-md-6">
                                <dl class="row mb-0">
                                    <dt class="col-5">Pelanggan</dt>
                                    <dd class="col-7 mb-1">{{ $header->nama_pelanggan }}</dd>
                                    <dt class="col-5">Keterangan</dt>
                                    <dd class="col-7 mb-1">{{ $header->keterangan }}</dd>
                                </dl>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered mb-0" width="100%">
                                <thead class="table-light">
                                    <tr>
                                        <th>Item</th>
                                        <th class="text-end" style="width: 15%;">Dikirim</th>
                                        <th class="text-end" style="width: 15%;">Dipesan</th>
                                        <th class="text-end" style="width: 15%;">Harga Satuan</th>
                                        <th class="text-end" style="width: 15%;">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $total_penjualan = 0;
                                    @endphp
                                    @foreach ($data_detail as $detail)
                                        @if ($header->id_pengiriman_header == $detail->id_pengiriman_header)
                                            <tr>
                                                <td>{{ $detail->nama_item }}</td>
                                                <td class="text-end">{{ number_format($detail->kuantitas, 2, ',', '.') }}</td>
                                                <td class="text-end">{{ number_format($detail->kuantitas_pengiriman, 2, ',', '.') }}</td>
                                                <td class="text-end">{{ number_format($detail->harga_satuan, 2, ',', '.') }}</td>
                                                <td class="text-end">{{ number_format($detail->harga_satuan * $detail->kuantitas, 2, ',', '.') }}</td>
                                            </tr>
                                            @php
                                                $total_penjualan = $total_penjualan + $detail->harga_satuan * $detail->kuantitas;
                                            @endphp
                                        @endif
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th colspan="4" class="text-end">Total</th>
                                        <th class="text-end">{{ number_format($total_penjualan, 2, ',', '.') }}</th>
                                    </tr>
                                    <tr>
                                        <td colspan="4" class="text-end">Pembayaran</td>
                                        <td class="text-end">{{ number_format($header->total_pelunasan, 2, ',', '.') }}</td>
                                    </tr>
                                    <tr class="table-light">
                                        <th colspan="4" class="text-end">Saldo</th>
                                        <th class="text-end">{{ number_format($total_penjualan - $header->total_pelunasan, 2, ',', '.') }}</th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                @endforeach
            @else
                @foreach ($data_header as $header)
                    <div class="border rounded p-3 mb-4">
                        <div class="row mb-2">
                            <div class="col-md-6">
                                <dl class="row mb-0">
                                    <dt class="col-5">Tanggal</dt>
                                    <dd class="col-7 mb-1">{{ date_format(date_create($header->tgl_penjualan), 'd F Y') }}</dd>
                                    <dt class="col-5">No. Referensi</dt>
                                    <dd class="col-7 mb-1">{{ $header->no_penjualan_header }}</dd>
                                </dl>
                            </div>
                            <div class="col-md-6">
                                <dl class="row mb-0">
                                    <dt class="col-5">Pelanggan</dt>
                                    <dd class="col-7 mb-1">{{ $header->nama_pelanggan }}</dd>
                                    <dt class="col-5">Keterangan</dt>
                                    <dd class="col-7 mb-1">{{ $header->keterangan }}</dd>
                                </dl>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered mb-0" width="100%">
                                <thead class="table-light">
                                    <tr>
                                        <th>Item</th>
                                        <th class="text-end" style="width: 15%;">Kuantitas</th>
                                        <th class="text-end" style="width: 15%;">Harga Satuan</th>
                                        <th class="text-end" style="width: 15%;">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $total_penjualan = 0;
                                    @endphp
                                    @foreach ($data_detail as $detail)
                                        @if ($header->id_penjualan_tunai_header == $detail->id_penjualan_tunai_header)
                                            <tr>
                                                <td>{{ $detail->nama_item }}</td>
                                                <td class="text-end">{{ number_format($detail->kuantitas, 2, ',', '.') }}</td>
                                                <td class="text-end">{{ number_format($detail->harga_jual, 2, ',', '.') }}</td>
                                                <td class="text-end">{{ number_format($detail->harga_jual * $detail->kuantitas, 2, ',', '.') }}</td>
                                            </tr>
                                            @php
                                                $total_penjualan = $total_penjualan + $detail->harga_jual * $detail->kuantitas;
                                            @endphp
                                        @endif
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th colspan="3" class="text-end">Total</th>
                                        <th class="text-end">{{ number_format($total_penjualan, 2, ',', '.') }}</th>
                                    </tr>
                                    <tr>
                                        <td colspan="3" class="text-end">Pembayaran</td>
                                        <td class="text-end">{{ number_format($total_penjualan, 2, ',', '.') }}</td>
                                    </tr>
                                    <tr class="table-light">
                                        <th colspan="3" class="text-end">Saldo</th>
                                        <th class="text-end">{{ number_format($total_penjualan - $total_penjualan, 2, ',', '.') }}</th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                @endforeach
            @endif
        </div>
    </div>
</x-app-layout>

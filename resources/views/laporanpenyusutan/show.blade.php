<x-app-layout>
    @section('title')
        {{ $title }}
    @endsection

    @push('styles')
        @include('layouts.partials.print-styles')
    @endpush

    @include('layouts.partials.report-toolbar', ['back' => route('laporanpenyusutan')])

    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="card">
                <div class="card-body">
                    @include('layouts.partials.report-header', ['reportTitle' => $title, 'periode' => null])

                    <div class="table-responsive">
                        <table class="table table-sm table-bordered mb-0" width="100%">
                            <thead class="table-light">
                                <tr>
                                    <th>Bulan & Tahun</th>
                                    <th class="text-end">Penyusutan</th>
                                    <th class="text-end">Akumulasi Penyusutan</th>
                                    <th class="text-end">Nilai Sisa</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if ($data->isNotEmpty())
                                    <tr class="table-light">
                                        <td class="fw-bold">Harga Perolehan</td>
                                        <td colspan="3" class="text-end fw-bold">
                                            Rp. {{ number_format($data[0]->harga_perolehan, 2, ',', '.') }}</td>
                                    </tr>
                                    @php
                                        $akumulasiPenyusutan = 0;
                                        $hargaPerolehan = $data[0]->harga_perolehan;
                                    @endphp
                                    @foreach ($data as $item)
                                        @php
                                            $akumulasiPenyusutan += $item->nominal_depresiasi;
                                            $nilaiSisa = $hargaPerolehan - $akumulasiPenyusutan;
                                        @endphp
                                        <tr>
                                            <td>{{ \Carbon\Carbon::parse($item->tgl_depresiasi_aset)->format('Y - F') }}</td>
                                            <td class="text-end">Rp. {{ number_format($item->nominal_depresiasi, 2, ',', '.') }}</td>
                                            <td class="text-end">Rp. {{ number_format($akumulasiPenyusutan, 2, ',', '.') }}</td>
                                            <td class="text-end">Rp. {{ number_format($nilaiSisa, 2, ',', '.') }}</td>
                                        </tr>
                                    @endforeach
                                @else
                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-3">
                                            Belum ada data penyusutan untuk aset ini.
                                        </td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

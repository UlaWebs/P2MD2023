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
            @include('layouts.partials.report-header', ['reportTitle' => $title, 'periode' => null])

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
                        <tr>
                            <td>Pembelian Tunai</td>
                            <td></td>
                            <td class="text-end">
                                @foreach ($pembelian_tunai as $p)
                                    @currency($p->total)
                                @endforeach
                            </td>
                        </tr>
                        <tr>
                            <td class="fw-bold">Pembayaran Ke Supplier</td>
                            <td></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td class="ps-4">Uang Muka Pesanan</td>
                            <td></td>
                            <td class="text-end">
                                @foreach ($uang_muka as $p)
                                    @currency($p->total)
                                @endforeach
                            </td>
                        </tr>
                        <tr>
                            <td class="ps-4">Pelunasan</td>
                            <td></td>
                            <td class="text-end">
                                @foreach ($pelunasan_pembelian as $p)
                                    @currency($p->total)
                                @endforeach
                            </td>
                        </tr>
                        <tr>
                            <td>Pembayaran Upah Produksi</td>
                            <td></td>
                            <td class="text-end">
                                @foreach ($upah as $p)
                                    @currency($p->total)
                                @endforeach
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>

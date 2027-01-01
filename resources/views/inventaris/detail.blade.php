<x-app-layout>
    @section('title')
        {{ $title }}
    @endsection

    @push('styles')
        @include('layouts.partials.datatables-styles')
    @endpush

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex flex-row align-items-center justify-content-between">
                    <h4 class="header-title mb-0">Data {{ $title }}</h4>
                    <a href="{{ route('inventaris') }}" class="btn btn-light btn-sm">
                        <i class="mdi mdi-arrow-left me-1"></i> Kembali
                    </a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover table-centered dt-responsive nowrap mb-0"
                            id="dataTable" width="100%">
                            <thead class="table-light">
                                <tr>
                                    <th>Nama Aset</th>
                                    <th>Kode</th>
                                    <th>Tanggal</th>
                                    <th>Keterangan</th>
                                    <th class="text-end">Harga Perolehan</th>
                                    <th class="text-end">Nilai Residu</th>
                                    <th class="text-end">Stok Masuk</th>
                                    <th class="text-end">Stok Keluar</th>
                                    <th class="text-end">Stok Tersedia</th>
                                    <th class="text-end">Nilai Stok</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($data as $row)
                                    <tr>
                                        <td>{{ $row->nama_aset }}</td>
                                        <td>{{ $row->kode_inventaris }}</td>
                                        <td>{{ $row->tgl_perolehan_inventaris }}</td>
                                        <td>{{ $row->keterangan }}</td>
                                        <td align="right">@currency($row->harga_perolehan)</td>
                                        <td align="right">@currency($row->nilai_residu)</td>
                                        <td class="text-end">{{ $row->kuantitas }}</td>
                                        <td class="text-end">{{ $row->total_pengeluaran }}</td>
                                        <td class="text-end">{{ $row->kuantitas - $row->total_pengeluaran }}</td>
                                        <td align="right">@currency(($row->kuantitas - $row->total_pengeluaran) * $row->harga_perolehan)</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        @include('layouts.partials.datatables-scripts')
        <script>
            $(document).ready(function() {
                $('#dataTable').DataTable({
                    responsive: true
                });
            });
        </script>
    @endpush
</x-app-layout>

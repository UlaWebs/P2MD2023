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
                <div class="card-header">
                    <h4 class="header-title mb-0">Data {{ $title }}</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover table-centered dt-responsive nowrap mb-0"
                            id="dataTable" width="100%">
                            <thead class="table-light">
                                <tr>
                                    <th>Nama Aset</th>
                                    <th>Kategori Aset</th>
                                    <th class="text-end">Total Inventaris</th>
                                    <th class="text-end">Total Pengeluaran</th>
                                    <th class="text-end">Stok Tersedia</th>
                                    <th class="text-end">Nilai Inventaris</th>
                                    <th class="text-center" style="width: 120px;">Detail</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($data as $row)
                                    <tr>
                                        <td>{{ $row->nama_aset }}</td>
                                        <td>{{ $row->nama_kategori_aset }}</td>
                                        <td class="text-end">{{ $row->total_inventaris }}</td>
                                        <td class="text-end">{{ $row->total_pengeluaran }}</td>
                                        <td class="text-end">{{ $row->total_inventaris - $row->total_pengeluaran }}</td>
                                        <td align="right">@currency($row->nilai_inventaris)</td>
                                        <td class="text-center">
                                            <div class="d-flex justify-content-center gap-1 flex-nowrap">
                                                <a href="{{ route('inventaris.detail', $row->id_aset) }}"
                                                    class="btn btn-sm btn-warning" title="Kartu Stok Inventaris">
                                                    <i class="mdi mdi-format-list-bulleted"></i>
                                                </a>
                                                <a href="{{ route('inventaris.detail2', $row->id_aset) }}"
                                                    class="btn btn-sm btn-primary" title="Penyusutan">
                                                    <i class="mdi mdi-chart-line"></i>
                                                </a>
                                            </div>
                                        </td>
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

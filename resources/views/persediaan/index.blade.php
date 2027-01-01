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
                                    <th>Nama Item</th>
                                    <th>Jenis Item</th>
                                    <th>Satuan</th>
                                    <th class="text-end">Stok Tersedia</th>
                                    <th class="text-end">Nilai Stok</th>
                                    <th class="text-center" style="width: 120px;">Detail</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($data as $row)
                                    <tr>
                                        <td>{{ $row->nama_item }}</td>
                                        <td>{{ $row->jenis_item }}</td>
                                        <td>{{ $row->satuan }}</td>
                                        <td class="text-end">{{ $row->total_persediaan - $row->total_pengambilan }}</td>
                                        <td align="right">{{ number_format($row->nilai_persediaan, 2, ',', '.') }}</td>
                                        <td class="text-center">
                                            <div class="d-flex justify-content-center gap-1 flex-nowrap">
                                                <a href="{{ route('persediaan.detail', $row->id_item) }}"
                                                    class="btn btn-sm btn-warning" title="Kartu Stok">
                                                    <i class="mdi mdi-format-list-bulleted"></i>
                                                </a>
                                                <a href="{{ route('persediaan.excel', $row->id_item) }}"
                                                    class="btn btn-sm btn-outline-success" title="Ekspor Excel">
                                                    <i class="mdi mdi-file-excel"></i>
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

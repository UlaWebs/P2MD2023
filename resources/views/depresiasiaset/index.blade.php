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
                    <a href="{{ route('depresiasiaset.create') }}" class="btn btn-primary btn-sm">
                        <i class="mdi mdi-plus me-1"></i> Tambah Data
                    </a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover table-centered mb-0" id="dataTable"
                            width="100%" cellspacing="0">
                            <thead class="table-light">
                                <tr>
                                    <th>Tanggal Depresiasi</th>
                                    <th>Jumlah Depresiasi</th>
                                    <th>Nominal Depresiasi</th>
                                    <th>Jumlah Jurnal</th>
                                    <th class="text-center" style="width: 120px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($data as $row)
                                    <tr>
                                        <td>{{ $row->tgl_depresiasi_aset }}</td>
                                        <td>{{ $row->total_kuantitas }}</td>
                                        <td align="right">@currency($row->total_depresiasi)</td>
                                        <td>{{ $row->n_jurnal }}</td>
                                        <td class="text-center">
                                            <div class="d-flex justify-content-center gap-1 flex-nowrap">
                                                <a href="{{ route('depresiasiaset.detail', $row->tgl_depresiasi_aset) }}"
                                                    class="btn btn-sm btn-warning" title="Detail">
                                                    <i class="mdi mdi-format-list-bulleted"></i>
                                                </a>
                                                @if ($row->n_jurnal != $row->total_kuantitas)
                                                    <a onclick="deleteConfirm(this); return false;" href="#"
                                                        data-id="{{ $row->tgl_depresiasi_aset }}"
                                                        class="btn btn-sm btn-danger" title="Hapus">
                                                        <i class="mdi mdi-trash-can-outline"></i>
                                                    </a>
                                                @endif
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

    @include('layouts.partials.delete-modal')

    @push('scripts')
        @include('layouts.partials.datatables-scripts')
        <script>
            $(document).ready(function() {
                $('#dataTable').DataTable({
                    responsive: true
                });
            });
        </script>
        @include('layouts.partials.delete-script', ['destroyBase' => url('depresiasiaset/destroy')])
    @endpush
</x-app-layout>

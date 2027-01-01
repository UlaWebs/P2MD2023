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
                    <a href="{{ route('penutup.create') }}" class="btn btn-primary btn-sm">
                        <i class="mdi mdi-plus me-1"></i> Tambah Data
                    </a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover table-centered dt-responsive nowrap mb-0"
                            id="dataTable" width="100%">
                            <thead class="table-light">
                                <tr>
                                    <th>Nomor Jurnal</th>
                                    <th>Tanggal Jurnal</th>
                                    <th>Keterangan</th>
                                    <th>Jenis Transaksi</th>
                                    <th class="text-center" style="width: 150px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($dataheader as $row)
                                    <tr>
                                        <td>{{ $row->no_jurnal }}</td>
                                        <td>{{ $row->tgl_jurnal }}</td>
                                        <td>{{ $row->keterangan }}</td>
                                        <td><span class="badge bg-secondary">{{ $row->jenis_transaksi }}</span></td>
                                        <td class="text-center">
                                            <div class="d-flex justify-content-center gap-1 flex-nowrap">
                                                <a href="{{ route('penutup.detail', $row->id_jurnal_header) }}"
                                                    class="btn btn-sm btn-primary" title="Lihat Jurnal">
                                                    <i class="mdi mdi-eye-outline"></i>
                                                </a>
                                                @if ($row->id_transaksi == '')
                                                    <a href="{{ route('jurnal.detail', $row->id_jurnal_header) }}"
                                                        class="btn btn-sm btn-info" title="Ubah Baris Jurnal">
                                                        <i class="mdi mdi-format-list-bulleted"></i>
                                                    </a>
                                                @endif
                                                <a onclick="deleteConfirm(this); return false;" href="#"
                                                    data-id="{{ $row->id_jurnal_header }}"
                                                    class="btn btn-sm btn-danger" title="Hapus">
                                                    <i class="mdi mdi-trash-can-outline"></i>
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
        @include('layouts.partials.delete-script', ['destroyBase' => url('penutup/destroy')])
    @endpush
</x-app-layout>

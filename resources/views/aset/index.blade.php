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
                    <a href="{{ route('aset.create') }}" class="btn btn-primary btn-sm">
                        <i class="mdi mdi-plus me-1"></i> Tambah Data
                    </a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover table-centered mb-0" id="dataTable"
                            width="100%" cellspacing="0">
                            <thead class="table-light">
                                <tr>
                                    <th>Kode Aset</th>
                                    <th>Nama Aset</th>
                                    <th>Kategori Aset</th>
                                    <th>Metode Penyusutan</th>
                                    <th>Persentase Penyusutan (%)</th>
                                    <th class="text-center" style="width: 120px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($data2 as $row)
                                    <tr>
                                        <td>{{ $row->kode_aset }}</td>
                                        <td>{{ $row->nama_aset }}</td>
                                        <td>{{ $row->nama_kategori_aset }}</td>
                                        <td>{{ $row->metode_penyusutan }}</td>
                                        <td>{{ $row->tingkat_penyusutan }}</td>
                                        <td class="text-center">
                                            <div class="d-flex justify-content-center gap-1 flex-nowrap">
                                                <a href="{{ route('aset.edit', $row->id_aset) }}"
                                                    class="btn btn-sm btn-success" title="Ubah">
                                                    <i class="mdi mdi-pencil"></i>
                                            </a>
                                                <a onclick="deleteConfirm(this); return false;" href="#"
                                                    data-id="{{ $row->id_aset }}" class="btn btn-sm btn-danger"
                                                    title="Hapus">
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
        @include('layouts.partials.delete-script', ['destroyBase' => url('aset/destroy')])
    @endpush
</x-app-layout>

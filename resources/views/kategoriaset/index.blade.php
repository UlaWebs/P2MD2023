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
                    <a href="{{ route('kategori-aset.create') }}" class="btn btn-primary btn-sm">
                        <i class="mdi mdi-plus me-1"></i> Tambah Data
                    </a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="datatable" class="table table-bordered table-hover table-centered dt-responsive nowrap mb-0"
                            width="100%">
                            <thead class="table-light">
                                <tr>
                                    <th>Nama Kategori Aset</th>
                                    <th>Umur Ekonomis</th>
                                    <th>Metode Penyusutan</th>
                                    <th class="text-center" style="width: 120px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($data as $row)
                                    <tr>
                                        <td>{{ $row->nama_kategori_aset }}</td>
                                        <td>{{ $row->umur_ekonomis }}</td>
                                        <td>{{ $row->metode_penyusutan }}</td>
                                        <td class="text-center">
                                            <a href="{{ route('kategori-aset.edit', $row->id_kategori_aset) }}"
                                                class="btn btn-sm btn-success" title="Ubah">
                                                <i class="mdi mdi-pencil"></i>
                                            </a>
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
        <script src="{{ asset('src/assets/js/pages/datatables.init.js') }}"></script>
    @endpush
</x-app-layout>

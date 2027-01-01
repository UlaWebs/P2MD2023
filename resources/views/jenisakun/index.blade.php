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
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="datatable" class="table table-bordered table-hover table-centered dt-responsive nowrap mb-0"
                            width="100%">
                            <thead class="table-light">
                                <tr>
                                    <th>Kode Jenis Akun</th>
                                    <th>Nama Jenis Akun</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($data as $row)
                                    <tr>
                                        <td>{{ $row->kode_tipe_akun }}</td>
                                        <td>{{ $row->nama_jenis_akun }}</td>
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

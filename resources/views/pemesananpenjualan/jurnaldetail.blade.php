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
                    <a class="btn btn-light btn-sm" href="{{ route('pemesananpenjualan') }}">
                        <i class="mdi mdi-arrow-left me-1"></i> Kembali
                    </a>
                </div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-sm-3">No Jurnal</dt>
                        <dd class="col-sm-9">{{ $no_jurnal }}</dd>
                        <dt class="col-sm-3">Tanggal Jurnal</dt>
                        <dd class="col-sm-9">{{ $tgl_jurnal }}</dd>
                        <dt class="col-sm-3">Keterangan</dt>
                        <dd class="col-sm-9">{{ $keterangan }}</dd>
                        <dt class="col-sm-3">Jenis Transaksi</dt>
                        <dd class="col-sm-9">{{ $jenis_transaksi }}</dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover table-centered dt-responsive nowrap mb-0"
                            id="dataTable" width="100%">
                            <thead class="table-light">
                                <tr>
                                    <th>Kode Akun</th>
                                    <th>Nama Akun</th>
                                    <th>Debet</th>
                                    <th>Kredit</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($data as $row)
                                    <tr>
                                        <td>{{ $row->kode_akun }}</td>
                                        <td>{{ $row->nama_akun }}</td>
                                        <td align="right">{{ number_format($row->debet, 2, ',', '.') }}</td>
                                        <td align="right">{{ number_format($row->kredit, 2, ',', '.') }}</td>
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

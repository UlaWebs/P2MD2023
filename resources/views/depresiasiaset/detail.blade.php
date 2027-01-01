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
                    <div class="d-flex gap-1">
                        @if ($btnJurnal == 'T')
                            <a onclick="deleteConfirm(this); return false;" href="#"
                                data-id="{{ $tgl_depresiasi_aset }}" class="btn btn-primary btn-sm">
                                <i class="mdi mdi-book-edit-outline me-1"></i> Jurnal
                            </a>
                        @endif
                        <a href="{{ route('depresiasiaset') }}" class="btn btn-light btn-sm">
                            <i class="mdi mdi-arrow-left me-1"></i> Kembali
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover table-centered mb-0" id="dataTable"
                            width="100%" cellspacing="0">
                            <thead class="table-light">
                                <tr>
                                    <th>No Depresiasi</th>
                                    <th>Tanggal Depresiasi</th>
                                    <th>Nama Aset</th>
                                    <th>Kode Inventaris</th>
                                    <th>Nominal Depresiasi</th>
                                    <th>Jurnal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($data as $row)
                                    <tr>
                                        <td>{{ $row->no_depresiasi_aset }}</td>
                                        <td>{{ $row->tgl_depresiasi_aset }}</td>
                                        <td>{{ $row->nama_aset }}</td>
                                        <td>{{ $row->kode_inventaris }}</td>
                                        <td align="right">@currency($row->nominal_depresiasi)</td>
                                        <td>
                                            @if ($row->no_jurnal != '')
                                                <a class="btn btn-sm btn-primary"
                                                    href="{{ route('depresiasiaset.jurnaldetail', $row->id_jurnal_header) }}">
                                                    {{ $row->no_jurnal }}
                                                </a>
                                            @endif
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

    @include('layouts.partials.confirm-modal')

    @push('scripts')
        @include('layouts.partials.datatables-scripts')
        <script>
            $(document).ready(function() {
                $('#dataTable').DataTable({
                    responsive: true
                });
            });

            // Catatan: tombol "Jurnal" memakai nama fungsi lama deleteConfirm, tetapi mengarah ke URL jurnal.
            function deleteConfirm(e) {
                var id = e.getAttribute('data-id');
                document.getElementById('btn-delete').setAttribute('href', "{{ url('depresiasiaset/jurnal') }}" + '/' + id);
                document.getElementById('xid').innerHTML = 'Data dengan ID <b>' + id + '</b> akan dijurnal.';
                new bootstrap.Modal(document.getElementById('deleteModal'), { keyboard: false }).show();
            }
        </script>
    @endpush
</x-app-layout>

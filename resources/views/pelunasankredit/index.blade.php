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
                    <a href="{{ route('pelunasankredit.create') }}" class="btn btn-primary btn-sm">
                        <i class="mdi mdi-plus me-1"></i> Tambah Data
                    </a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover table-centered dt-responsive nowrap mb-0"
                            id="dataTable" width="100%">
                            <thead class="table-light">
                                <tr>
                                    <th>No Pelunasan</th>
                                    <th>Tanggal Pelunasan</th>
                                    <th>No Pengiriman</th>
                                    <th>Kas Masuk</th>
                                    <th>Keterangan</th>
                                    <th>Nominal</th>
                                    <th>Nomor Jurnal</th>
                                    <th class="text-center" style="width: 150px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($data as $row)
                                    <tr>
                                        <td>{{ $row->no_pelunasan_kredit }}</td>
                                        <td>{{ $row->tgl_pelunasan }}</td>
                                        <td>{{ $row->no_pengiriman }}</td>
                                        <td>{{ $row->nama_kas }}</td>
                                        <td>{{ $row->keterangan }}</td>
                                        <td align="right">@currency($row->nominal)</td>
                                        <td>
                                            @if ($row->no_jurnal != '')
                                                <a class="btn btn-sm btn-primary"
                                                    href="{{ route('pelunasankredit.jurnaldetail', $row->id_jurnal_header) }}">
                                                    {{ $row->no_jurnal }}
                                                </a>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <div class="d-flex justify-content-center gap-1 flex-nowrap">
                                                <a href="{{ route('pelunasankredit.edit', $row->id_pelunasan_kredit) }}"
                                                    class="btn btn-sm btn-success" title="Ubah">
                                                    <i class="mdi mdi-pencil"></i>
                                                </a>
                                                <a onclick="deleteConfirm(this); return false;" href="#"
                                                    data-id="{{ $row->id_pelunasan_kredit }}" class="btn btn-sm btn-danger"
                                                    title="Hapus">
                                                    <i class="mdi mdi-trash-can-outline"></i>
                                                </a>
                                                @if ($row->no_jurnal == '')
                                                    <a onclick="jurnalConfirm(this); return false;" href="#"
                                                        data-id="{{ $row->id_pelunasan_kredit }}" class="btn btn-sm btn-info"
                                                        title="Jurnal">
                                                        <i class="mdi mdi-book-edit-outline"></i>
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

    @include('layouts.partials.confirm-modal')

    @push('scripts')
        @include('layouts.partials.datatables-scripts')
        <script>
            $(document).ready(function() {
                $('#dataTable').DataTable({
                    responsive: true
                });
            });

            function showConfirm(base, el, verb) {
                var id = el.getAttribute('data-id');
                document.getElementById('btn-delete').setAttribute('href', base + '/' + id);
                document.getElementById('xid').innerHTML = 'Data dengan ID <b>' + id + '</b> akan ' + verb + '.';
                new bootstrap.Modal(document.getElementById('deleteModal'), { keyboard: false }).show();
            }

            function deleteConfirm(e) {
                showConfirm("{{ url('pelunasankredit/destroy') }}", e, 'dihapus');
            }

            function jurnalConfirm(e) {
                showConfirm("{{ url('pelunasankredit/jurnal') }}", e, 'dijurnal');
            }
        </script>
    @endpush
</x-app-layout>

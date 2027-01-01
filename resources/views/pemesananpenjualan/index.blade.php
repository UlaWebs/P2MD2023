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
                    <a href="{{ route('pemesananpenjualan.create') }}" class="btn btn-primary btn-sm">
                        <i class="mdi mdi-plus me-1"></i> Tambah Data
                    </a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover table-centered dt-responsive nowrap mb-0"
                            id="dataTable" width="100%">
                            <thead class="table-light">
                                <tr>
                                    <th>No Pemesanan</th>
                                    <th>Tanggal Pemesanan</th>
                                    <th>Keterangan</th>
                                    <th>Nama Pelanggan</th>
                                    <th>Status</th>
                                    <th>Tanggal Jatuh Tempo</th>
                                    <th>Total</th>
                                    <th>Nomor Jurnal</th>
                                    <th class="text-center" style="width: 180px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($data as $row)
                                    <tr>
                                        <td>{{ $row->no_pemesanan_penjualan_header }}</td>
                                        <td>{{ $row->tgl_pemesanan }}</td>
                                        <td>{{ $row->keterangan }}</td>
                                        <td>{{ $row->nama_pelanggan }}</td>
                                        <td><span class="badge bg-secondary">{{ $row->status }}</span></td>
                                        <td>{{ $row->tgl_jatuh_tempo }}</td>
                                        <td align="right">{{ number_format($row->subtotal_pemesanan, 2, ',', '.') }}</td>
                                        <td>
                                            @if ($row->no_jurnal != '')
                                                <a class="btn btn-sm btn-primary"
                                                    href="{{ route('pemesananpenjualan.jurnaldetail', $row->id_jurnal_header) }}">
                                                    {{ $row->no_jurnal }}
                                                </a>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <div class="d-flex justify-content-center gap-1 flex-nowrap">
                                                <a href="{{ route('pemesananpenjualan.edit', $row->id_pemesanan_penjualan_header) }}"
                                                    class="btn btn-sm btn-success" title="Ubah">
                                                    <i class="mdi mdi-pencil"></i>
                                                </a>
                                                <a href="{{ route('pemesananpenjualan.detail', $row->id_pemesanan_penjualan_header) }}"
                                                    class="btn btn-sm btn-warning" title="Detail">
                                                    <i class="mdi mdi-format-list-bulleted"></i>
                                                </a>
                                                <a onclick="deleteConfirm(this); return false;" href="#"
                                                    data-id="{{ $row->id_pemesanan_penjualan_header }}"
                                                    class="btn btn-sm btn-danger" title="Hapus">
                                                    <i class="mdi mdi-trash-can-outline"></i>
                                                </a>
                                                @if ($row->no_jurnal == '')
                                                    <a onclick="jurnalConfirm(this); return false;" href="#"
                                                        data-id="{{ $row->id_pemesanan_penjualan_header }}"
                                                        class="btn btn-sm btn-info" title="Jurnal">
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
                showConfirm("{{ url('pemesananpenjualan/destroy') }}", e, 'dihapus');
            }

            function jurnalConfirm(e) {
                showConfirm("{{ url('pemesananpenjualan/jurnal') }}", e, 'dijurnal');
            }
        </script>
    @endpush
</x-app-layout>

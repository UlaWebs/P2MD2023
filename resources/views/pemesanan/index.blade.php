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
                    <a href="{{ route('pemesanan.create') }}" class="btn btn-primary btn-sm">
                        <i class="mdi mdi-plus me-1"></i> Tambah Data
                    </a>
                </div>
                <div class="card-body">
                    {{-- Keterangan status penerimaan --}}
                    <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                        <span class="text-muted me-1">Keterangan status:</span>
                        <span class="badge bg-warning">Belum Diterima</span>
                        <span class="badge bg-info">Diterima Sebagian</span>
                        <span class="badge bg-success">Diterima Seluruhnya</span>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover table-centered dt-responsive nowrap mb-0"
                            id="dataTable" width="100%">
                            <thead class="table-light">
                                <tr>
                                    <th>No Pemesanan Pembelian</th>
                                    <th>Tanggal Pembelian</th>
                                    <th>Keterangan</th>
                                    <th>Supplier</th>
                                    <th>Status</th>
                                    <th>Tanggal Jatuh Tempo</th>
                                    <th>Uang Muka</th>
                                    <th>Total Pemesanan</th>
                                    <th>Total Penerimaan</th>
                                    <th>Nomor Jurnal</th>
                                    <th class="text-center" style="width: 210px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($data as $row)
                                    @php
                                        if ($row->status_penerimaan == 'Belum Diterima') {
                                            $badge = 'bg-warning';
                                            $rowClass = 'table-warning';
                                        } elseif ($row->status_penerimaan == 'Diterima Sebagian') {
                                            $badge = 'bg-info';
                                            $rowClass = 'table-info';
                                        } else {
                                            $badge = 'bg-success';
                                            $rowClass = '';
                                        }
                                    @endphp
                                    <tr class="{{ $rowClass }}">
                                        <td>{{ $row->no_pemesanan }}</td>
                                        <td>{{ $row->tgl_pemesanan }}</td>
                                        <td>{{ $row->keterangan }}</td>
                                        <td>{{ $row->nama_supplier }}</td>
                                        <td><span class="badge {{ $badge }}">{{ $row->status_penerimaan }}</span></td>
                                        <td>{{ $row->tgl_jatuh_tempo }}</td>
                                        <td align="right">@currency($row->nominal_uang_muka)</td>
                                        <td align="right">@currency($row->subtotal_pemesanan)</td>
                                        <td align="right">@currency($row->subtotal_penerimaan)</td>
                                        <td>
                                            @if ($row->no_jurnal != '')
                                                <a class="btn btn-sm btn-primary"
                                                    href="{{ route('pemesanan.jurnaldetail', $row->id_jurnal_header) }}">
                                                    {{ $row->no_jurnal }}
                                                </a>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <div class="d-flex justify-content-center gap-1 flex-nowrap">
                                                @if ($row->no_jurnal == '')
                                                    <a href="{{ route('pemesanan.edit', $row->id_pemesanan_header) }}"
                                                        class="btn btn-sm btn-success" title="Ubah">
                                                        <i class="mdi mdi-pencil"></i>
                                                    </a>
                                                    <a href="{{ route('pemesanan.detail', $row->id_pemesanan_header) }}"
                                                        class="btn btn-sm btn-warning" title="Detail">
                                                        <i class="mdi mdi-format-list-bulleted"></i>
                                                    </a>
                                                    <a onclick="deleteConfirm(this); return false;" href="#"
                                                        data-id="{{ $row->id_pemesanan_header }}"
                                                        class="btn btn-sm btn-danger" title="Hapus">
                                                        <i class="mdi mdi-trash-can-outline"></i>
                                                    </a>
                                                    <a onclick="jurnalConfirm(this); return false;" href="#"
                                                        data-id="{{ $row->id_pemesanan_header }}"
                                                        class="btn btn-sm btn-info" title="Jurnal">
                                                        <i class="mdi mdi-book-edit-outline"></i>
                                                    </a>
                                                @endif
                                                <a href="{{ route('pemesanan.excel', $row->id_pemesanan_header) }}"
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
                showConfirm("{{ url('pemesanan/destroy') }}", e, 'dihapus');
            }

            function jurnalConfirm(e) {
                showConfirm("{{ url('pemesanan/jurnal') }}", e, 'dijurnal');
            }
        </script>
    @endpush
</x-app-layout>

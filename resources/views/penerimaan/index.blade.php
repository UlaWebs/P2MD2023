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
                    <a href="{{ route('penerimaan.create') }}" class="btn btn-primary btn-sm">
                        <i class="mdi mdi-plus me-1"></i> Tambah Data
                    </a>
                </div>
                <div class="card-body">
                    <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                        <span class="text-muted me-1">Keterangan status:</span>
                        <span class="badge bg-warning">Belum Lunas</span>
                        <span class="badge bg-success">Lunas</span>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover table-centered dt-responsive nowrap mb-0"
                            id="dataTable" width="100%">
                            <thead class="table-light">
                                <tr>
                                    <th>No Penerimaan</th>
                                    <th>Tanggal Penerimaan</th>
                                    <th>No Pemesanan Pembelian</th>
                                    <th>No Faktur Pembelian</th>
                                    <th>Keterangan</th>
                                    <th>Total Penerimaan</th>
                                    <th>Total Pemesanan</th>
                                    <th>Total Pembayaran</th>
                                    <th>Saldo Utang</th>
                                    <th>Status</th>
                                    <th>Nomor Jurnal</th>
                                    <th class="text-center" style="width: 180px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($data as $row)
                                    @php
                                        $belumLunas = $row->subtotal_penerimaan - $row->nominal_uang_muka - $row->total_pembayaran > 0;
                                    @endphp
                                    <tr class="{{ $belumLunas ? 'table-warning' : '' }}">
                                        <td>{{ $row->no_penerimaan }}</td>
                                        <td>{{ $row->tgl_penerimaan }}</td>
                                        <td>{{ $row->no_pemesanan }}</td>
                                        <td>{{ $row->no_faktur_pembelian }}</td>
                                        <td>{{ $row->keterangan }}</td>
                                        <td align="right">@currency($row->subtotal_penerimaan)</td>
                                        <td align="right">@currency($row->subtotal_pemesanan)</td>
                                        <td align="right">@currency($row->total_pembayaran + $row->nominal_uang_muka)</td>
                                        <td align="right">@currency($row->subtotal_penerimaan - $row->nominal_uang_muka - $row->total_pembayaran)</td>
                                        <td>
                                            @if ($belumLunas)
                                                <span class="badge bg-warning">Belum Lunas</span>
                                            @else
                                                <span class="badge bg-success">Lunas</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if ($row->no_jurnal != '')
                                                <a class="btn btn-sm btn-primary"
                                                    href="{{ route('penerimaan.jurnaldetail', $row->id_jurnal_header) }}">
                                                    {{ $row->no_jurnal }}
                                                </a>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <div class="d-flex justify-content-center gap-1 flex-nowrap">
                                                <a href="{{ route('penerimaan.edit', $row->id_penerimaan_header) }}"
                                                    class="btn btn-sm btn-success" title="Ubah">
                                                    <i class="mdi mdi-pencil"></i>
                                                </a>
                                                <a href="{{ route('penerimaan.detail', $row->id_penerimaan_header) }}"
                                                    class="btn btn-sm btn-warning" title="Detail">
                                                    <i class="mdi mdi-format-list-bulleted"></i>
                                                </a>
                                                <a onclick="deleteConfirm(this); return false;" href="#"
                                                    data-id="{{ $row->id_penerimaan_header }}"
                                                    class="btn btn-sm btn-danger" title="Hapus">
                                                    <i class="mdi mdi-trash-can-outline"></i>
                                                </a>
                                                @if ($row->no_jurnal == '')
                                                    <a onclick="jurnalConfirm(this); return false;" href="#"
                                                        data-id="{{ $row->id_penerimaan_header }}"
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
                showConfirm("{{ url('penerimaan/destroy') }}", e, 'dihapus');
            }

            function jurnalConfirm(e) {
                showConfirm("{{ url('penerimaan/jurnal') }}", e, 'dijurnal');
            }
        </script>
    @endpush
</x-app-layout>

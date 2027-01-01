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
                    <a href="{{ route('pelepasanaset.create') }}" class="btn btn-primary btn-sm">
                        <i class="mdi mdi-plus me-1"></i> Tambah Data
                    </a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover table-centered dt-responsive nowrap mb-0"
                            id="dataTable" width="100%">
                            <thead class="table-light">
                                <tr>
                                    <th>No Pelepasan Aset</th>
                                    <th>Tanggal Pelepasan Aset</th>
                                    <th>Nama Aset</th>
                                    <th>Kode Inventaris</th>
                                    <th>Nama Kas</th>
                                    <th>Nominal Pelepasan Aset</th>
                                    <th>Kuantitas Pelepasan Aset</th>
                                    <th>Tipe</th>
                                    <th>Jurnal</th>
                                    <th class="text-center" style="width: 150px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($data as $row)
                                    <tr>
                                        <td>{{ $row->no_pelepasan_aset }}</td>
                                        <td>{{ $row->tgl_pelepasan_aset }}</td>
                                        <td>{{ $row->nama_aset }}</td>
                                        <td>{{ $row->kode_inventaris }}</td>
                                        <td>{{ $row->nama_kas }}</td>
                                        <td align="right">{{ number_format($row->nominal_pelepasan, 2, ',', '.') }}</td>
                                        <td>{{ $row->kuantitas_pelepasan_aset }}</td>
                                        <td>{{ $row->kategori_pelepasan }}</td>
                                        <td>
                                            @if ($row->no_jurnal != '')
                                                <a class="btn btn-sm btn-primary"
                                                    href="{{ route('pelepasanaset.jurnaldetail', $row->id_jurnal_header) }}">
                                                    {{ $row->no_jurnal }}
                                                </a>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            @if ($row->no_jurnal == '')
                                                <div class="d-flex justify-content-center gap-1 flex-nowrap">
                                                    <a href="{{ route('pelepasanaset.edit', $row->id_pelepasan_aset) }}"
                                                        class="btn btn-sm btn-success" title="Ubah">
                                                        <i class="mdi mdi-pencil"></i>
                                                    </a>
                                                    <a onclick="deleteConfirm(this); return false;" href="#"
                                                        data-id="{{ $row->id_pelepasan_aset }}"
                                                        class="btn btn-sm btn-danger" title="Hapus">
                                                        <i class="mdi mdi-trash-can-outline"></i>
                                                    </a>
                                                    <a onclick="jurnalConfirm(this); return false;" href="#"
                                                        data-id="{{ $row->id_pelepasan_aset }}"
                                                        class="btn btn-sm btn-info" title="Jurnal">
                                                        <i class="mdi mdi-book-edit-outline"></i>
                                                    </a>
                                                </div>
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

            function showConfirm(base, el, verb) {
                var id = el.getAttribute('data-id');
                document.getElementById('btn-delete').setAttribute('href', base + '/' + id);
                document.getElementById('xid').innerHTML = 'Data dengan ID <b>' + id + '</b> akan ' + verb + '.';
                new bootstrap.Modal(document.getElementById('deleteModal'), { keyboard: false }).show();
            }

            function deleteConfirm(e) {
                showConfirm("{{ url('pelepasanaset/destroy') }}", e, 'dihapus');
            }

            function jurnalConfirm(e) {
                showConfirm("{{ url('pelepasanaset/jurnal') }}", e, 'dijurnal');
            }
        </script>
    @endpush
</x-app-layout>

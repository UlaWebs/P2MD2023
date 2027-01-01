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
                    <a href="{{ route('pelunasanaset.create') }}" class="btn btn-primary btn-sm">
                        <i class="mdi mdi-plus me-1"></i> Tambah Data
                    </a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover table-centered mb-0" id="dataTable"
                            width="100%" cellspacing="0">
                            <thead class="table-light">
                                <tr>
                                    <th>No Pelunasan Aset</th>
                                    <th>Tanggal Pelunasan Aset</th>
                                    <th>No Perolehan Aset</th>
                                    <th>Nama Kas</th>
                                    <th>Nominal Pelunasan Aset</th>
                                    <th>Jurnal</th>
                                    <th class="text-center" style="width: 160px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($data as $row)
                                    <tr>
                                        <td>{{ $row->no_pelunasan_aset }}</td>
                                        <td>{{ $row->tgl_pelunasan_aset }}</td>
                                        <td>{{ $row->no_perolehan_aset }}</td>
                                        <td>{{ $row->nama_kas }}</td>
                                        <td align="right">@currency($row->nominal_pelunasan)</td>
                                        <td>
                                            @if ($row->no_jurnal != '')
                                                <a class="btn btn-sm btn-primary"
                                                    href="{{ route('pelunasanaset.jurnaldetail', $row->id_jurnal_header) }}">{{ $row->no_jurnal }}
                                                </a>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <div class="d-flex justify-content-center gap-1 flex-nowrap">
                                                @if ($row->no_jurnal == '')
                                                    <a href="{{ route('pelunasanaset.edit', $row->id_pelunasan_aset) }}"
                                                        class="btn btn-sm btn-success" title="Ubah">
                                                        <i class="mdi mdi-pencil"></i>
                                                    </a>
                                                    <a onclick="deleteConfirm(this); return false;" href="#"
                                                        data-id="{{ $row->id_pelunasan_aset }}"
                                                        class="btn btn-sm btn-danger" title="Hapus">
                                                        <i class="mdi mdi-trash-can-outline"></i>
                                                    </a>
                                                    <a onclick="jurnalConfirm(this); return false;" href="#"
                                                        data-id="{{ $row->id_pelunasan_aset }}"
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

    @include('layouts.partials.delete-modal')

    @push('scripts')
        @include('layouts.partials.datatables-scripts')
        <script>
            $(document).ready(function() {
                $('#dataTable').DataTable({
                    responsive: true
                });
            });

            function jurnalConfirm(e) {
                var tomboldelete = document.getElementById('btn-delete');
                var id = e.getAttribute('data-id');

                var base = "{{ url('pelunasanaset/jurnal') }}";
                tomboldelete.setAttribute("href", base + "/" + id);

                document.getElementById("xid").innerHTML = "Data dengan ID <b>" + id + "</b> akan dijurnal.";

                var myModal = new bootstrap.Modal(document.getElementById('deleteModal'), { keyboard: false });
                myModal.show();
            }
        </script>
        @include('layouts.partials.delete-script', ['destroyBase' => url('pelunasanaset/destroy')])
    @endpush
</x-app-layout>

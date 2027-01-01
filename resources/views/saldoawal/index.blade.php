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
                        <table class="table table-bordered table-hover table-centered mb-0" id="dataTable"
                            width="100%" cellspacing="0">
                            <thead class="table-light">
                                <tr>
                                    <th>Kode Akun</th>
                                    <th>Nama Akun</th>
                                    <th>Jenis Akun</th>
                                    <th>Debet</th>
                                    <th>Kredit</th>
                                    <th class="text-center" style="width: 120px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($data as $row)
                                    <tr>
                                        <td>{{ $row->kode_akun }}</td>
                                        <td>{{ $row->nama_akun }}</td>
                                        <td>{{ $row->nama_jenis_akun }}</td>
                                        @if ($row->posisi == 'D')
                                            <td align="right">@currency($row->saldo_awal)</td>
                                            <td></td>
                                        @else
                                            <td></td>
                                            <td align="right">@currency($row->saldo_awal)</td>
                                        @endif
                                        <td class="text-center">
                                            <div class="d-flex justify-content-center gap-1 flex-nowrap">
                                                <a href="{{ route('saldoawal.edit', $row->id_akun) }}"
                                                    class="btn btn-sm btn-success" title="Ubah">
                                                    <i class="mdi mdi-pencil"></i>
                                                </a>
                                                @if ($row->saldo_awal > 0)
                                                    <a onclick="deleteConfirm(this); return false;" href="#"
                                                        data-id="{{ $row->id_akun }}" class="btn btn-sm btn-danger"
                                                        title="Hapus">
                                                        <i class="mdi mdi-trash-can-outline"></i>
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
        </script>
        @include('layouts.partials.delete-script', ['destroyBase' => url('saldoawal/destroy')])
    @endpush
</x-app-layout>

<x-app-layout>
    @section('title')
        {{ $title }}
    @endsection

    {{-- Info header produksi --}}
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex flex-row align-items-center justify-content-between">
                    <h4 class="header-title mb-0">{{ $title }}</h4>
                    <a href="{{ route('produksi') }}" class="btn btn-light btn-sm">
                        <i class="mdi mdi-arrow-left me-1"></i> Kembali
                    </a>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <dl class="row mb-0">
                                <dt class="col-sm-5">No Produksi</dt>
                                <dd class="col-sm-7">{{ $no_produksi }}</dd>
                                <dt class="col-sm-5">Tanggal Produksi</dt>
                                <dd class="col-sm-7">{{ $tgl_produksi }}</dd>
                                <dt class="col-sm-5">Keterangan</dt>
                                <dd class="col-sm-7">{{ $keterangan }}</dd>
                            </dl>
                        </div>
                        <div class="col-md-6">
                            <dl class="row mb-0">
                                <dt class="col-sm-5">Status</dt>
                                <dd class="col-sm-7">
                                    <span class="badge {{ $status == 'done' ? 'bg-success' : 'bg-warning' }}">{{ $status }}</span>
                                </dd>
                                <dt class="col-sm-5">Tanggal Selesai</dt>
                                <dd class="col-sm-7">{{ $tgl_selesai }}</dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Sub menu detail produksi --}}
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="header-title mb-3">Sub Menu Detail Produksi</h4>

                    <ul class="nav nav-pills navtab-bg nav-justified">
                        <li class="nav-item">
                            <a href="#output" data-bs-toggle="tab" aria-expanded="true" class="nav-link active">
                                Detail Output
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="#bbb" data-bs-toggle="tab" aria-expanded="false" class="nav-link">
                                Detail BBB
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="#btk" data-bs-toggle="tab" aria-expanded="false" class="nav-link">
                                Detail BTK
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="#bop" data-bs-toggle="tab" aria-expanded="false" class="nav-link">
                                Detail BOP
                            </a>
                        </li>
                    </ul>

                    <div class="tab-content">
                        {{-- OUTPUT --}}
                        <div class="tab-pane show active" id="output">
                            @if ($status != 'done')
                                <form action="{{ route('produksi.storedetailoutput') }}" method="post" class="mb-3">
                                    @csrf
                                    <input type="hidden" name="id_produksi_header" id="id_produksi_header"
                                        value="{{ $id_produksi_header }}">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="id_item" class="form-label">Item <span class="text-danger">*</span></label>
                                                <select class="form-select" name="id_item" id="id_item">
                                                    <option value="">-- Pilih Nama Item--</option>
                                                    @foreach ($data_item_produk_jadi as $p)
                                                        <option value="{{ $p->id_item }}">{{ $p->nama_item }} ({{ $p->jenis_item }})</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="kuantitas" class="form-label">Kuantitas <span class="text-danger">*</span></label>
                                                <input class="form-control" id="kuantitas" name="kuantitas" type="text"
                                                    placeholder="Contoh: 2" value="{{ old('kuantitas') }}">
                                            </div>
                                        </div>
                                    </div>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="mdi mdi-content-save me-1"></i> Simpan
                                    </button>
                                    <a class="btn btn-success"
                                        href="{{ url('/produksi/finishproduksi/' . $id_produksi_header) }}"
                                        role="button">
                                        <i class="mdi mdi-check-all me-1"></i> Selesai
                                    </a>
                                </form>
                            @endif

                            <div class="table-responsive">
                                <table class="table table-bordered table-hover table-centered mb-0" id="table-output"
                                    width="100%">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Nama Item</th>
                                            <th class="text-end">Kuantitas</th>
                                            <th>Satuan</th>
                                            <th class="text-end">Harga Satuan</th>
                                            <th class="text-center" style="width: 90px;">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($data_output as $row)
                                            <tr>
                                                <td>{{ $row->nama_item }}</td>
                                                <td class="text-end">{{ number_format($row->kuantitas, 2, ',', '.') }}</td>
                                                <td>{{ $row->satuan }}</td>
                                                <td class="text-end">{{ number_format($row->harga_satuan, 2, ',', '.') }}</td>
                                                <td class="text-center">
                                                    @if ($status != 'done')
                                                        <a onclick="deleteConfirm(this); return false;" href="#"
                                                            data-id="{{ $row->id_produksi_detail_output }}"
                                                            class="btn btn-sm btn-danger" title="Hapus">
                                                            <i class="mdi mdi-trash-can-outline"></i>
                                                        </a>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        {{-- BBB --}}
                        <div class="tab-pane" id="bbb">
                            @if ($status != 'done')
                                <form action="{{ route('produksi.storedetailbbb') }}" method="post" class="mb-3">
                                    @csrf
                                    <input type="hidden" name="id_produksi_header" id="id_produksi_header"
                                        value="{{ $id_produksi_header }}">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="id_item" class="form-label">Item <span class="text-danger">*</span></label>
                                                <select class="form-select" name="id_item" id="id_item">
                                                    <option value="">-- Pilih Nama Item--</option>
                                                    @foreach ($data_item_bbb as $p)
                                                        <option value="{{ $p->id_item }}">{{ $p->nama_item }}
                                                            ({{ $p->jenis_item }}) ( {{ $p->stok . ' ' . $p->satuan }})</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="kuantitas" class="form-label">Kuantitas <span class="text-danger">*</span></label>
                                                <input class="form-control" id="kuantitas" name="kuantitas" type="text"
                                                    placeholder="Contoh: 2" value="{{ old('kuantitas') }}">
                                            </div>
                                        </div>
                                    </div>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="mdi mdi-content-save me-1"></i> Simpan
                                    </button>
                                    <a class="btn btn-light" href="{{ url('/produksi') }}" role="button">Batal</a>
                                </form>
                            @endif

                            <div class="table-responsive">
                                <table class="table table-bordered table-hover table-centered mb-0" id="table-bbb"
                                    width="100%">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Nama Item</th>
                                            <th class="text-end">Kuantitas</th>
                                            <th>Satuan</th>
                                            <th class="text-end">Harga Pengambilan</th>
                                            <th class="text-center" style="width: 90px;">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($data_bbb as $row)
                                            <tr>
                                                <td>{{ $row->nama_item }}</td>
                                                <td class="text-end">{{ number_format($row->kuantitas, 2, ',', '.') }}</td>
                                                <td>{{ $row->satuan }}</td>
                                                <td class="text-end">{{ number_format($row->harga_pengambilan, 2, ',', '.') }}</td>
                                                <td class="text-center">
                                                    @if ($status != 'done')
                                                        <a onclick="deleteConfirmBBB(this); return false;" href="#"
                                                            data-id="{{ $row->id_produksi_detail_bhn_baku }}"
                                                            class="btn btn-sm btn-danger" title="Hapus">
                                                            <i class="mdi mdi-trash-can-outline"></i>
                                                        </a>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        {{-- BTK --}}
                        <div class="tab-pane" id="btk">
                            @if ($status != 'done')
                                <form action="{{ route('produksi.storedetailbtk') }}" method="post" class="mb-3">
                                    @csrf
                                    <input type="hidden" name="id_produksi_header" id="id_produksi_header"
                                        value="{{ $id_produksi_header }}">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="id_pekerja" class="form-label">Pekerja <span class="text-danger">*</span></label>
                                                <select class="form-select" name="id_pekerja" id="id_pekerja">
                                                    <option value="">-- Pilih Nama Pekerja--</option>
                                                    @foreach ($data_pekerja as $p)
                                                        <option value="{{ $p->id_pekerja }}">{{ $p->nama_pekerja }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="biaya_tenaga_kerja" class="form-label">Biaya Tenaga Kerja <span class="text-danger">*</span></label>
                                                <input class="form-control" id="biaya_tenaga_kerja"
                                                    name="biaya_tenaga_kerja" type="text" placeholder="Contoh: 50000"
                                                    value="{{ old('biaya_tenaga_kerja') }}">
                                            </div>
                                        </div>
                                    </div>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="mdi mdi-content-save me-1"></i> Simpan
                                    </button>
                                    <a class="btn btn-light" href="{{ url('/produksi') }}" role="button">Kembali</a>
                                </form>
                            @endif

                            <div class="table-responsive">
                                <table class="table table-bordered table-hover table-centered mb-0" id="table-btk"
                                    width="100%">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Nama Pekerja</th>
                                            <th class="text-end">Biaya Tenaga Kerja</th>
                                            <th class="text-center" style="width: 90px;">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($data_detail_pekerja as $row)
                                            <tr>
                                                <td>{{ $row->nama_pekerja }}</td>
                                                <td class="text-end">{{ number_format($row->biaya_tenaga_kerja, 2, ',', '.') }}</td>
                                                <td class="text-center">
                                                    @if ($status != 'done')
                                                        <a onclick="deleteConfirmBTK(this); return false;" href="#"
                                                            data-id="{{ $row->id_produksi_detail_tenaga_kerja }}"
                                                            class="btn btn-sm btn-danger" title="Hapus">
                                                            <i class="mdi mdi-trash-can-outline"></i>
                                                        </a>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        {{-- BOP --}}
                        <div class="tab-pane" id="bop">
                            @if ($status != 'done')
                                <form action="{{ route('produksi.storedetailbop') }}" method="post" class="mb-3">
                                    @csrf
                                    <input type="hidden" name="id_produksi_header" id="id_produksi_header"
                                        value="{{ $id_produksi_header }}">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="id_item" class="form-label">Item <span class="text-danger">*</span></label>
                                                <select class="form-select" name="id_item" id="id_item">
                                                    <option value="">-- Pilih Nama Item--</option>
                                                    @foreach ($data_item_bop as $p)
                                                        <option value="{{ $p->id_item }}">{{ $p->nama_item }}
                                                            ({{ $p->jenis_item }}) ( {{ $p->stok . ' ' . $p->satuan }})</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="kuantitas" class="form-label">Kuantitas <span class="text-danger">*</span></label>
                                                <input class="form-control" id="kuantitas" name="kuantitas" type="text"
                                                    placeholder="Contoh: 2" value="{{ old('kuantitas') }}">
                                            </div>
                                        </div>
                                    </div>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="mdi mdi-content-save me-1"></i> Simpan
                                    </button>
                                    <a class="btn btn-light" href="{{ url('/produksi') }}" role="button">Batal</a>
                                </form>
                            @endif

                            <div class="table-responsive">
                                <table class="table table-bordered table-hover table-centered mb-0" id="table-bop"
                                    width="100%">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Nama Item</th>
                                            <th class="text-end">Kuantitas</th>
                                            <th>Satuan</th>
                                            <th class="text-end">Harga Pengambilan</th>
                                            <th class="text-center" style="width: 90px;">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($data_bop as $row)
                                            <tr>
                                                <td>{{ $row->nama_item }}</td>
                                                <td class="text-end">{{ number_format($row->kuantitas, 2, ',', '.') }}</td>
                                                <td>{{ $row->satuan }}</td>
                                                <td class="text-end">{{ number_format($row->harga_pengambilan, 2, ',', '.') }}</td>
                                                <td class="text-center">
                                                    @if ($status != 'done')
                                                        <a onclick="deleteConfirmBOP(this); return false;" href="#"
                                                            data-id="{{ $row->id_produksi_detail_bop }}"
                                                            class="btn btn-sm btn-danger" title="Hapus">
                                                            <i class="mdi mdi-trash-can-outline"></i>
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
        </div>
    </div>

    @include('layouts.partials.delete-modal')

    @push('scripts')
        <script>
            function setDeleteHref(base, el) {
                var id = el.getAttribute('data-id');
                document.getElementById('btn-delete').setAttribute('href', base + '/' + id);
                document.getElementById('xid').innerHTML = 'Data dengan ID <b>' + id + '</b> akan dihapus.';
                new bootstrap.Modal(document.getElementById('deleteModal'), { keyboard: false }).show();
            }

            function deleteConfirm(e) {
                setDeleteHref("{{ url('produksi/destroydetailoutput') }}", e);
            }

            function deleteConfirmBBB(e) {
                setDeleteHref("{{ url('produksi/destroydetailbbb') }}", e);
            }

            function deleteConfirmBTK(e) {
                setDeleteHref("{{ url('produksi/destroydetailbtk') }}", e);
            }

            function deleteConfirmBOP(e) {
                setDeleteHref("{{ url('produksi/destroydetailbop') }}", e);
            }
        </script>
    @endpush
</x-app-layout>

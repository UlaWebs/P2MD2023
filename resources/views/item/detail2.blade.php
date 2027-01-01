<x-app-layout>
    @section('title')
        {{ $title }}
    @endsection

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex flex-row align-items-center justify-content-between">
                    <h4 class="header-title mb-0">{{ $title }}</h4>
                    <a href="{{ url('/item') }}" class="btn btn-light btn-sm">
                        <i class="mdi mdi-arrow-left me-1"></i> Kembali
                    </a>
                </div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-sm-3">Nama Item</dt>
                        <dd class="col-sm-9">{{ $nama_item }}</dd>
                        <dt class="col-sm-3">Satuan</dt>
                        <dd class="col-sm-9">{{ $satuan }}</dd>
                        <dt class="col-sm-3">Jenis Item</dt>
                        <dd class="col-sm-9">{{ $jenis_item }}</dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="header-title mb-3">Sub Menu BOM</h4>

                    <ul class="nav nav-pills navtab-bg nav-justified">
                        <li class="nav-item">
                            <a href="#bbb" data-bs-toggle="tab" aria-expanded="false" class="nav-link active">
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
                        {{-- BBB FORM + TABLE --}}
                        <div class="tab-pane active" id="bbb">
                            <form action="{{ route('item.storedetail21') }}" method="post" class="mb-3">
                                @csrf
                                <input type="hidden" name="id_item" id="id_item" value="{{ $id_item }}">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="id_item_bbb" class="form-label">Item <span class="text-danger">*</span></label>
                                            <select class="form-select @error('id_item_bbb') is-invalid @enderror"
                                                name="id_item_bbb" id="id_item_bbb">
                                                <option value="">-- Pilih Nama Item--</option>
                                                @foreach ($data_item_bbb as $p)
                                                    <option value="{{ $p->id_item }}">{{ $p->nama_item }} ({{ $p->jenis_item }})</option>
                                                @endforeach
                                            </select>
                                            @error('id_item_bbb')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="kuantitas" class="form-label">Kuantitas <span class="text-danger">*</span></label>
                                            <input class="form-control @error('kuantitas') is-invalid @enderror"
                                                id="kuantitas" name="kuantitas" type="text" placeholder="Contoh: 2"
                                                value="{{ old('kuantitas') }}">
                                            @error('kuantitas')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-success">
                                    <i class="mdi mdi-content-save me-1"></i> Simpan
                                </button>
                                <a class="btn btn-light" href="{{ url('/item') }}" role="button">Batal</a>
                            </form>

                            <div class="table-responsive">
                                <table class="table table-bordered table-hover table-centered dt-responsive nowrap mb-0"
                                    id="datatable-bbb" width="100%">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Nama Item</th>
                                            <th>Kuantitas</th>
                                            <th>Satuan</th>
                                            <th class="text-center" style="width: 90px;">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($data_bbb as $row)
                                            <tr>
                                                <td>{{ $row->nama_item }}</td>
                                                <td>{{ $row->kuantitas }}</td>
                                                <td>{{ $row->satuan }}</td>
                                                <td class="text-center">
                                                    <a onclick="deleteConfirmBBB(this); return false;" href="#"
                                                        data-id="{{ $row->id_bom_bbb }}" class="btn btn-sm btn-danger"
                                                        title="Hapus">
                                                        <i class="mdi mdi-trash-can-outline"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        {{-- BTK FORM + TABLE --}}
                        <div class="tab-pane" id="btk">
                            <form action="{{ route('item.storedetail22') }}" method="post" class="mb-3">
                                @csrf
                                <input type="hidden" name="id_item" id="id_item" value="{{ $id_item }}">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="id_pekerja" class="form-label">Jenis Upah <span class="text-danger">*</span></label>
                                            <select class="form-select @error('id_pekerja') is-invalid @enderror"
                                                name="id_pekerja" id="id_pekerja">
                                                <option value="">-- Pilih Nama Jenis Upah--</option>
                                                @foreach ($data_item_btk as $p)
                                                    <option value="{{ $p->id_pekerja }}">{{ $p->nama_pekerja }}</option>
                                                @endforeach
                                            </select>
                                            @error('id_pekerja')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="biaya_tenaga_kerja" class="form-label">Biaya Tenaga Kerja <span class="text-danger">*</span></label>
                                            <input class="form-control @error('biaya_tenaga_kerja') is-invalid @enderror"
                                                id="biaya_tenaga_kerja" name="biaya_tenaga_kerja" type="text"
                                                placeholder="Contoh: 2" value="{{ old('biaya_tenaga_kerja') }}">
                                            @error('biaya_tenaga_kerja')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-success">
                                    <i class="mdi mdi-content-save me-1"></i> Simpan
                                </button>
                                <a class="btn btn-light" href="{{ url('/item') }}" role="button">Batal</a>
                            </form>

                            <div class="table-responsive">
                                <table class="table table-bordered table-hover table-centered dt-responsive nowrap mb-0"
                                    id="datatable-btk" width="100%">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Nama Jenis Upah</th>
                                            <th>Biaya Tenaga Kerja</th>
                                            <th class="text-center" style="width: 90px;">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($data_btk as $row)
                                            <tr>
                                                <td>{{ $row->nama_pekerja }}</td>
                                                <td>{{ $row->nominal }}</td>
                                                <td class="text-center">
                                                    <a onclick="deleteConfirmBTK(this); return false;" href="#"
                                                        data-id="{{ $row->id_bom_btk }}" class="btn btn-sm btn-danger"
                                                        title="Hapus">
                                                        <i class="mdi mdi-trash-can-outline"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        {{-- BOP FORM + TABLE --}}
                        <div class="tab-pane" id="bop">
                            <form action="{{ route('item.storedetail23') }}" method="post" class="mb-3">
                                @csrf
                                <input type="hidden" name="id_item" id="id_item" value="{{ $id_item }}">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label for="id_item_bop" class="form-label">Item <span class="text-danger">*</span></label>
                                            <select class="form-select @error('id_item_bop') is-invalid @enderror"
                                                name="id_item_bop" id="id_item_bop">
                                                <option value="">-- Pilih Nama Item--</option>
                                                @foreach ($data_item_bop as $p)
                                                    <option value="{{ $p->id_item }}">{{ $p->nama_item }} ({{ $p->jenis_item }})</option>
                                                @endforeach
                                            </select>
                                            @error('id_item_bop')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label for="kuantitas" class="form-label">Kuantitas <span class="text-danger">*</span></label>
                                            <input class="form-control @error('kuantitas') is-invalid @enderror"
                                                id="kuantitas" name="kuantitas" type="text" placeholder="Contoh: 2"
                                                value="{{ old('kuantitas') }}">
                                            @error('kuantitas')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label for="target_output" class="form-label">Jumlah Target <span class="text-danger">*</span></label>
                                            <input class="form-control @error('target_output') is-invalid @enderror"
                                                id="target_output" name="target_output" type="text"
                                                placeholder="Contoh: 2" value="{{ old('target_output') }}">
                                            @error('target_output')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-success">
                                    <i class="mdi mdi-content-save me-1"></i> Simpan
                                </button>
                                <a class="btn btn-light" href="{{ url('/item') }}" role="button">Batal</a>
                            </form>

                            <div class="table-responsive">
                                <table class="table table-bordered table-hover table-centered dt-responsive nowrap mb-0"
                                    id="datatable-bop" width="100%">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Nama Item</th>
                                            <th>Kuantitas</th>
                                            <th>Satuan</th>
                                            <th>Target Output</th>
                                            <th class="text-center" style="width: 90px;">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($data_bop as $row)
                                            <tr>
                                                <td>{{ $row->nama_item }}</td>
                                                <td>{{ $row->kuantitas }}</td>
                                                <td>{{ $row->satuan }}</td>
                                                <td>{{ $row->target_output }}</td>
                                                <td class="text-center">
                                                    <a onclick="deleteConfirmBOP(this); return false;" href="#"
                                                        data-id="{{ $row->id_bom_bop }}" class="btn btn-sm btn-danger"
                                                        title="Hapus">
                                                        <i class="mdi mdi-trash-can-outline"></i>
                                                    </a>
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

    @push('styles')
        @include('layouts.partials.datatables-styles')
    @endpush

    @push('scripts')
        @include('layouts.partials.datatables-scripts')
        <script>
            $(document).ready(function() {
                $('#datatable-bbb').DataTable({ responsive: true });
                $('#datatable-btk').DataTable({ responsive: true });
                $('#datatable-bop').DataTable({ responsive: true });
            });

            function setDeleteHref(base, el) {
                var id = el.getAttribute('data-id');
                document.getElementById('btn-delete').setAttribute('href', base + '/' + id);
                document.getElementById('xid').innerHTML = 'Data dengan ID <b>' + id + '</b> akan dihapus.';
                new bootstrap.Modal(document.getElementById('deleteModal'), { keyboard: false }).show();
            }

            function deleteConfirmBBB(e) {
                setDeleteHref("{{ url('item/destroydetail21') }}", e);
            }

            function deleteConfirmBTK(e) {
                setDeleteHref("{{ url('item/destroydetail22') }}", e);
            }

            function deleteConfirmBOP(e) {
                setDeleteHref("{{ url('item/destroydetail23') }}", e);
            }
        </script>
    @endpush
</x-app-layout>

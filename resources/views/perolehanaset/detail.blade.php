<x-app-layout>
    @section('title')
        {{ $title }}
    @endsection

    {{-- Info header perolehan aset --}}
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex flex-row align-items-center justify-content-between">
                    <h4 class="header-title mb-0">Data {{ $title }}</h4>
                    <a href="{{ route('perolehanaset') }}" class="btn btn-light btn-sm">
                        <i class="mdi mdi-arrow-left me-1"></i> Kembali
                    </a>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <dl class="row mb-0">
                                <dt class="col-sm-5">No Perolehan Aset</dt>
                                <dd class="col-sm-7">{{ $no_perolehan_aset }}</dd>
                                <dt class="col-sm-5">Tanggal Perolehan</dt>
                                <dd class="col-sm-7">{{ $tgl_perolehan_aset }}</dd>
                                <dt class="col-sm-5">Keterangan</dt>
                                <dd class="col-sm-7">{{ $keterangan }}</dd>
                            </dl>
                        </div>
                        <div class="col-md-6">
                            <dl class="row mb-0">
                                <dt class="col-sm-5">Nama Vendor</dt>
                                <dd class="col-sm-7">{{ $nama_vendor }}</dd>
                                <dt class="col-sm-5">Nama Kas</dt>
                                <dd class="col-sm-7">{{ $nama_kas }}</dd>
                                <dt class="col-sm-5">Nominal Uang Kas</dt>
                                <dd class="col-sm-7">@currency($nominal_kas)</dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Form tambah aset --}}
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="header-title mb-0">Tambah Aset</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('perolehanaset.storedetail') }}" method="post">
                        @csrf
                        <input type="hidden" name="id_perolehan_aset_header" id="id_perolehan_aset_header"
                            value="{{ $id_perolehan_aset_header }}">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="id_aset" class="form-label">Nama Aset <span class="text-danger">*</span></label>
                                    <select class="form-select @error('id_aset') is-invalid @enderror" name="id_aset"
                                        id="id_aset">
                                        <option value="">-- Pilih Nama Aset--</option>
                                        @foreach ($data_item as $p)
                                            <option value="{{ $p->id_aset }}"
                                                {{ old('id_aset') == $p->id_aset ? 'selected' : '' }}>
                                                {{ $p->nama_aset }}</option>
                                        @endforeach
                                    </select>
                                    @error('id_aset')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="mb-3">
                                    <label for="kuantitas" class="form-label">Kuantitas <span class="text-danger">*</span></label>
                                    <input class="form-control @error('kuantitas') is-invalid @enderror" id="kuantitas"
                                        name="kuantitas" type="text" placeholder="Contoh: 2"
                                        value="{{ old('kuantitas') }}">
                                    @error('kuantitas')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="mb-3">
                                    <label for="satuan" class="form-label">Satuan <span class="text-danger">*</span></label>
                                    <select class="form-select @error('satuan') is-invalid @enderror" name="satuan"
                                        id="satuan">
                                        <option value="">-- Pilih Satuan--</option>
                                        <option value="Pcs" {{ old('satuan') == 'Pcs' ? 'selected' : '' }}>Pcs</option>
                                        <option value="Buah" {{ old('satuan') == 'Buah' ? 'selected' : '' }}>Buah</option>
                                        <option value="Kg" {{ old('satuan') == 'Kg' ? 'selected' : '' }}>Kg</option>
                                    </select>
                                    @error('satuan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="mb-3">
                                    <label for="harga" class="form-label">Harga Perolehan <span class="text-danger">*</span></label>
                                    <input class="form-control @error('harga') is-invalid @enderror" id="harga"
                                        name="harga" type="number" placeholder="Contoh: 200000"
                                        value="{{ old('harga') }}">
                                    @error('harga')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="mb-3">
                                    <label for="nilai_residu" class="form-label">Perkiraan Residu</label>
                                    <input class="form-control @error('nilai_residu') is-invalid @enderror"
                                        id="nilai_residu" name="nilai_residu" type="text" placeholder="Contoh: 10000"
                                        value="{{ old('nilai_residu') }}">
                                    @error('nilai_residu')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="mt-1">
                            <button type="submit" class="btn btn-success">
                                <i class="mdi mdi-content-save me-1"></i> Simpan
                            </button>
                            <a class="btn btn-light" href="{{ url('/perolehanaset') }}" role="button">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- Daftar aset --}}
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover table-centered mb-0" id="dataTable"
                            width="100%">
                            <thead class="table-light">
                                <tr>
                                    <th>Nama Aset</th>
                                    <th class="text-center">Kuantitas Aset</th>
                                    <th class="text-end">Harga Perolehan</th>
                                    <th class="text-end">Total</th>
                                    <th class="text-center" style="width: 90px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $total = 0;
                                @endphp
                                @foreach ($data as $row)
                                    <tr>
                                        <td>{{ $row->nama_aset }}</td>
                                        <td class="text-center">{{ $row->kuantitas }}</td>
                                        <td align="right">@currency($row->harga_perolehan)</td>
                                        <td align="right">@currency($row->harga_perolehan * $row->kuantitas)</td>
                                        <td class="text-center">
                                            <a onclick="deleteConfirm(this); return false;" href="#"
                                                data-id="{{ $row->id_perolehan_aset_detail }}"
                                                class="btn btn-sm btn-danger" title="Hapus">
                                                <i class="mdi mdi-trash-can-outline"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    @php
                                        $total = $total + $row->harga_perolehan * $row->kuantitas;
                                    @endphp
                                @endforeach
                            </tbody>
                            <tfoot class="table-light">
                                <tr>
                                    <th colspan="3" class="text-end">Total Perolehan</th>
                                    <th class="text-end">@currency($total)</th>
                                    <th></th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('layouts.partials.delete-modal')

    @push('scripts')
        @include('layouts.partials.delete-script', ['destroyBase' => url('perolehanaset/destroydetail')])
    @endpush
</x-app-layout>

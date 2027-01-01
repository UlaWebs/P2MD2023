<x-app-layout>
    @section('title')
        {{ $title }}
    @endsection

    {{-- Info header transaksi --}}
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex flex-row align-items-center justify-content-between">
                    <h4 class="header-title mb-0">Data {{ $title }}</h4>
                    <a href="{{ route('penjualantunai') }}" class="btn btn-light btn-sm">
                        <i class="mdi mdi-arrow-left me-1"></i> Kembali
                    </a>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <dl class="row mb-0">
                                <dt class="col-sm-5">No Penjualan</dt>
                                <dd class="col-sm-7">{{ $no_penjualan_header }}</dd>
                                <dt class="col-sm-5">Tanggal Penjualan</dt>
                                <dd class="col-sm-7">{{ $tgl_penjualan }}</dd>
                                <dt class="col-sm-5">Keterangan</dt>
                                <dd class="col-sm-7">{{ $keterangan }}</dd>
                            </dl>
                        </div>
                        <div class="col-md-6">
                            <dl class="row mb-0">
                                <dt class="col-sm-5">Nama Pelanggan</dt>
                                <dd class="col-sm-7">{{ $nama_pelanggan }}</dd>
                                <dt class="col-sm-5">Nama Kas</dt>
                                <dd class="col-sm-7">{{ $nama_kas }}</dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Form tambah detail item --}}
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="header-title mb-0">Tambah Item</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('penjualantunai.storedetail') }}" method="post">
                        @csrf
                        <input type="hidden" name="id_penjualan_tunai_header" id="id_penjualan_tunai_header"
                            value="{{ $id_penjualan_tunai_header }}">
                        <input type="hidden" name="no_penjualan_header" id="no_penjualan_header"
                            value="{{ $no_penjualan_header }}">
                        <input type="hidden" name="tgl_penjualan" id="tgl_penjualan" value="{{ $tgl_penjualan }}">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="id_item" class="form-label">Item <span class="text-danger">*</span></label>
                                    <select class="form-select @error('id_item') is-invalid @enderror" name="id_item"
                                        id="id_item">
                                        <option value="">-- Pilih Nama Item--</option>
                                        @foreach ($data_item as $p)
                                            <option value="{{ $p->id_item }}">{{ $p->nama_item }} ({{ $p->stok }}
                                                {{ $p->satuan }})</option>
                                        @endforeach
                                    </select>
                                    @error('id_item')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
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
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label for="harga_jual" class="form-label">Harga Jual <span class="text-danger">*</span></label>
                                    <input class="form-control @error('harga_jual') is-invalid @enderror" id="harga_jual"
                                        name="harga_jual" type="text" placeholder="Contoh: 10000"
                                        value="{{ old('harga_jual') }}">
                                    @error('harga_jual')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="mt-1">
                            <button type="submit" class="btn btn-success">
                                <i class="mdi mdi-content-save me-1"></i> Simpan
                            </button>
                            <a class="btn btn-light" href="{{ url('/penjualantunai') }}" role="button">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- Daftar detail item --}}
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover table-centered mb-0" id="dataTable"
                            width="100%" cellspacing="0">
                            <thead class="table-light">
                                <tr>
                                    <th>Nama Item</th>
                                    <th class="text-center">Kuantitas</th>
                                    <th class="text-end">Harga Jual</th>
                                    <th class="text-end">Total</th>
                                    <th class="text-center" style="width: 90px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($data as $row)
                                    <tr>
                                        <td>{{ $row->nama_item }}</td>
                                        <td class="text-center">{{ $row->kuantitas }}</td>
                                        <td class="text-end">{{ number_format($row->harga_jual, 2, ',', '.') }}</td>
                                        <td class="text-end">{{ number_format($row->harga_jual * $row->kuantitas, 2, ',', '.') }}</td>
                                        <td class="text-center">
                                            <a onclick="deleteConfirm(this); return false;" href="#"
                                                data-id="{{ $row->id_penjualan_tunai_detail }}"
                                                class="btn btn-sm btn-danger" title="Hapus">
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

    @include('layouts.partials.delete-modal')

    @push('scripts')
        @include('layouts.partials.delete-script', ['destroyBase' => url('penjualantunai/destroydetail')])
    @endpush
</x-app-layout>

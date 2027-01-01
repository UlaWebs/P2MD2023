<x-app-layout>
    @section('title')
        {{ $title }}
    @endsection

    {{-- Info header pemesanan penjualan --}}
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex flex-row align-items-center justify-content-between">
                    <h4 class="header-title mb-0">{{ $title }}</h4>
                    <a href="{{ route('pemesananpenjualan') }}" class="btn btn-light btn-sm">
                        <i class="mdi mdi-arrow-left me-1"></i> Kembali
                    </a>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <dl class="row mb-0">
                                <dt class="col-sm-5">No Pemesanan Penjualan</dt>
                                <dd class="col-sm-7">{{ $no_pemesanan_penjualan_header }}</dd>
                                <dt class="col-sm-5">Tanggal Pemesanan</dt>
                                <dd class="col-sm-7">{{ $tgl_pemesanan }}</dd>
                                <dt class="col-sm-5">Keterangan</dt>
                                <dd class="col-sm-7">{{ $keterangan }}</dd>
                            </dl>
                        </div>
                        <div class="col-md-6">
                            <dl class="row mb-0">
                                <dt class="col-sm-5">Nama Pelanggan</dt>
                                <dd class="col-sm-7">{{ $nama_pelanggan }}</dd>
                                <dt class="col-sm-5">Status</dt>
                                <dd class="col-sm-7"><span class="badge bg-secondary">{{ $status }}</span></dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Form tambah item --}}
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="header-title mb-0">Tambah Item</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('pemesananpenjualan.storedetail') }}" method="post">
                        @csrf
                        <input type="hidden" name="id_pemesanan_penjualan_header" id="id_pemesanan_penjualan_header"
                            value="{{ $id_pemesanan_penjualan_header }}">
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
                                    <label for="harga_satuan" class="form-label">Harga Satuan <span class="text-danger">*</span></label>
                                    <input class="form-control @error('harga_satuan') is-invalid @enderror"
                                        id="harga_satuan" name="harga_satuan" type="text" placeholder="Contoh: 10000"
                                        value="{{ old('harga_satuan') }}">
                                    @error('harga_satuan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="mt-1">
                            <button type="submit" class="btn btn-success">
                                <i class="mdi mdi-content-save me-1"></i> Simpan
                            </button>
                            <a class="btn btn-light" href="{{ url('/pemesananpenjualan') }}" role="button">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- Daftar item --}}
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover table-centered mb-0" id="dataTable"
                            width="100%">
                            <thead class="table-light">
                                <tr>
                                    <th>Nama Item</th>
                                    <th class="text-center">Kuantitas</th>
                                    <th class="text-end">Harga Satuan</th>
                                    <th class="text-end">Total</th>
                                    <th class="text-center" style="width: 120px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($data as $row)
                                    <tr>
                                        <td>{{ $row->nama_item }}</td>
                                        <td class="text-center">{{ $row->kuantitas }}</td>
                                        <td class="text-end">{{ number_format($row->harga_satuan, 2, ',', '.') }}</td>
                                        <td class="text-end">{{ number_format($row->harga_satuan * $row->kuantitas, 2, ',', '.') }}</td>
                                        <td class="text-center">
                                            <div class="d-flex justify-content-center gap-1 flex-nowrap">
                                                <a href="{{ route('pemesananpenjualan.editdetail', $row->id_pemesanan_penjualan_detail) }}"
                                                    class="btn btn-sm btn-success" title="Ubah">
                                                    <i class="mdi mdi-pencil"></i>
                                                </a>
                                                <a onclick="deleteConfirm(this); return false;" href="#"
                                                    data-id="{{ $row->id_pemesanan_penjualan_detail }}"
                                                    class="btn btn-sm btn-danger" title="Hapus">
                                                    <i class="mdi mdi-trash-can-outline"></i>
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

    @include('layouts.partials.delete-modal')

    @push('scripts')
        @include('layouts.partials.delete-script', ['destroyBase' => url('pemesananpenjualan/destroydetail')])
    @endpush
</x-app-layout>

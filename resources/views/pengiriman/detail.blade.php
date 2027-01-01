<x-app-layout>
    @section('title')
        {{ $title }}
    @endsection

    {{-- Info header pengiriman --}}
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex flex-row align-items-center justify-content-between">
                    <h4 class="header-title mb-0">Data {{ $title }}</h4>
                    <a href="{{ route('pengiriman') }}" class="btn btn-light btn-sm">
                        <i class="mdi mdi-arrow-left me-1"></i> Kembali
                    </a>
                </div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-sm-3">No Pengiriman</dt>
                        <dd class="col-sm-9">{{ $no_pengiriman }}</dd>
                        <dt class="col-sm-3">Tanggal Pengiriman</dt>
                        <dd class="col-sm-9">{{ $tgl_pengiriman }}</dd>
                        <dt class="col-sm-3">No Pemesanan Penjualan</dt>
                        <dd class="col-sm-9">{{ $no_pemesanan_penjualan_header }}</dd>
                        <dt class="col-sm-3">Keterangan</dt>
                        <dd class="col-sm-9">{{ $keterangan }}</dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>

    {{-- Rincian pemesanan penjualan (SO) --}}
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="header-title mb-0">Rincian Pemesanan</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover table-centered mb-0" id="table-so" width="100%">
                            <thead class="table-light">
                                <tr>
                                    <th>Nama Item</th>
                                    <th class="text-center">Kuantitas</th>
                                    <th class="text-end">Harga Satuan</th>
                                    <th class="text-end">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($data_detail_so as $row)
                                    <tr>
                                        <td>{{ $row->nama_item }}</td>
                                        <td class="text-center">{{ $row->kuantitas }}</td>
                                        <td class="text-end">{{ number_format($row->harga_satuan, 2, ',', '.') }}</td>
                                        <td class="text-end">{{ number_format($row->harga_satuan * $row->kuantitas, 2, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Form kirim item --}}
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="header-title mb-0">Kirim Item</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('pengiriman.storedetail') }}" method="post">
                        @csrf
                        <input type="hidden" name="id_pengiriman_header" id="id_pengiriman_header"
                            value="{{ $id_pengiriman_header }}">
                        <input type="hidden" name="no_pengiriman" id="no_pengiriman" value="{{ $no_pengiriman }}">
                        <input type="hidden" name="tgl_pengiriman" id="tgl_pengiriman" value="{{ $tgl_pengiriman }}">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="id_item" class="form-label">Item <span class="text-danger">*</span></label>
                                    <select class="form-select @error('id_item') is-invalid @enderror" name="id_item"
                                        id="id_item">
                                        <option value="">-- Pilih Nama Item--</option>
                                        @foreach ($data_detail_so as $p)
                                            <option value="{{ $p->id_item }}">{{ $p->nama_item }}</option>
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
                            <a class="btn btn-light" href="{{ url('/pengiriman') }}" role="button">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- Item terkirim --}}
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="header-title mb-0">Item Terkirim</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover table-centered mb-0" id="table-kirim"
                            width="100%">
                            <thead class="table-light">
                                <tr>
                                    <th>Nama Item</th>
                                    <th class="text-center">Kuantitas</th>
                                    <th class="text-end">Harga Satuan</th>
                                    <th class="text-end">Total</th>
                                    <th class="text-center" style="width: 90px;">Aksi</th>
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
                                            <a onclick="deleteConfirm(this); return false;" href="#"
                                                data-id="{{ $row->id_pengiriman_detail }}"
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
        @include('layouts.partials.delete-script', ['destroyBase' => url('pengiriman/destroydetail')])
    @endpush
</x-app-layout>

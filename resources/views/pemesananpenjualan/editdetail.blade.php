<x-app-layout>
    @section('title')
        {{ $title }}
    @endsection

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex flex-row align-items-center justify-content-between">
                    <h4 class="header-title mb-0">Ubah Detail {{ $title }}</h4>
                    <a href="{{ url('/pemesananpenjualan/detail/' . $id_pemesanan_penjualan_header) }}"
                        class="btn btn-light btn-sm">
                        <i class="mdi mdi-arrow-left me-1"></i> Kembali
                    </a>
                </div>
                <div class="card-body">
                    <form action="{{ route('pemesananpenjualan.updatedetail') }}" method="post">
                        @csrf
                        <input type="hidden" name="id_pemesanan_penjualan_detail" id="id_pemesanan_penjualan_detail"
                            value="{{ $id_pemesanan_penjualan_detail }}">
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
                                            <option value="{{ $p->id_item }}"
                                                {{ $p->id_item == old('id_item', $id_item) ? 'selected' : '' }}>
                                                {{ $p->nama_item }}</option>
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
                                        name="kuantitas" type="text" value="{{ old('kuantitas', $kuantitas) }}">
                                    @error('kuantitas')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label for="harga_satuan" class="form-label">Harga Satuan <span class="text-danger">*</span></label>
                                    <input class="form-control @error('harga_satuan') is-invalid @enderror"
                                        id="harga_satuan" name="harga_satuan" type="text"
                                        value="{{ old('harga_satuan', $harga_satuan) }}">
                                    @error('harga_satuan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mt-2">
                            <button type="submit" class="btn btn-success">
                                <i class="mdi mdi-content-save me-1"></i> Simpan
                            </button>
                            <a class="btn btn-light"
                                href="{{ url('/pemesananpenjualan/detail/' . $id_pemesanan_penjualan_header) }}"
                                role="button">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

<x-app-layout>
    @section('title')
        {{ $title ?? 'Barang' }}
    @endsection

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex flex-row align-items-center justify-content-between">
                    <h4 class="header-title mb-0">Tambah Data Barang</h4>
                    <a href="{{ url('/item') }}" class="btn btn-light btn-sm">
                        <i class="mdi mdi-arrow-left me-1"></i> Kembali
                    </a>
                </div>
                <div class="card-body">
                    <form action="{{ route('item.store') }}" method="post">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="nama_item" class="form-label">Nama Item <span class="text-danger">*</span></label>
                                    <input class="form-control @error('nama_item') is-invalid @enderror" id="nama_item"
                                        name="nama_item" type="text" placeholder="Contoh: Kursi Rotan"
                                        value="{{ old('nama_item') }}">
                                    @error('nama_item')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="satuan" class="form-label">Satuan <span class="text-danger">*</span></label>
                                    <input class="form-control @error('satuan') is-invalid @enderror" id="satuan"
                                        name="satuan" type="text" placeholder="Contoh: Pcs" value="{{ old('satuan') }}">
                                    @error('satuan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="jenis_item" class="form-label">Jenis Item <span class="text-danger">*</span></label>
                                    <select class="form-select @error('jenis_item') is-invalid @enderror"
                                        name="jenis_item" id="jenis_item">
                                        <option value="">-- Pilih Nama Jenis Item --</option>
                                        <option value="Bahan Baku" {{ old('jenis_item') == 'Bahan Baku' ? 'selected' : '' }}>Bahan Baku</option>
                                        <option value="Bahan Penolong" {{ old('jenis_item') == 'Bahan Penolong' ? 'selected' : '' }}>Bahan Penolong</option>
                                        <option value="Barang Jadi" {{ old('jenis_item') == 'Barang Jadi' ? 'selected' : '' }}>Barang Jadi</option>
                                        <option value="Barang Dalam Proses" {{ old('jenis_item') == 'Barang Dalam Proses' ? 'selected' : '' }}>Barang Dalam Proses</option>
                                    </select>
                                    @error('jenis_item')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="id_akun_persediaan" class="form-label">Nama Akun Persediaan <span class="text-danger">*</span></label>
                                    <select class="form-select @error('id_akun_persediaan') is-invalid @enderror"
                                        name="id_akun_persediaan" id="id_akun_persediaan">
                                        <option value="">-- Pilih Nama Jenis Akun --</option>
                                        @foreach ($data as $p)
                                            <option value="{{ $p->id_akun }}"
                                                {{ old('id_akun_persediaan') == $p->id_akun ? 'selected' : '' }}>
                                                ({{ $p->kode_akun }}) {{ $p->nama_akun }}</option>
                                        @endforeach
                                    </select>
                                    @error('id_akun_persediaan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="id_akun_persediaan_dalam_perjalanan" class="form-label">Nama Akun Persediaan Perjalanan <span class="text-danger">*</span></label>
                                    <select class="form-select @error('id_akun_persediaan_dalam_perjalanan') is-invalid @enderror"
                                        name="id_akun_persediaan_dalam_perjalanan" id="id_akun_persediaan_dalam_perjalanan">
                                        <option value="">-- Pilih Nama Jenis Akun --</option>
                                        @foreach ($data as $p)
                                            <option value="{{ $p->id_akun }}"
                                                {{ old('id_akun_persediaan_dalam_perjalanan') == $p->id_akun ? 'selected' : '' }}>
                                                ({{ $p->kode_akun }}) {{ $p->nama_akun }}</option>
                                        @endforeach
                                    </select>
                                    @error('id_akun_persediaan_dalam_perjalanan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="id_akun_hpp" class="form-label">Nama Akun HPP <span class="text-danger">*</span></label>
                                    <select class="form-select @error('id_akun_hpp') is-invalid @enderror"
                                        name="id_akun_hpp" id="id_akun_hpp">
                                        <option value="">-- Pilih Nama Jenis Akun --</option>
                                        @foreach ($data as $p)
                                            <option value="{{ $p->id_akun }}"
                                                {{ old('id_akun_hpp') == $p->id_akun ? 'selected' : '' }}>
                                                ({{ $p->kode_akun }}) {{ $p->nama_akun }}</option>
                                        @endforeach
                                    </select>
                                    @error('id_akun_hpp')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="id_akun_penjualan" class="form-label">Nama Akun Penjualan <span class="text-danger">*</span></label>
                                    <select class="form-select @error('id_akun_penjualan') is-invalid @enderror"
                                        name="id_akun_penjualan" id="id_akun_penjualan">
                                        <option value="">-- Pilih Nama Jenis Akun --</option>
                                        @foreach ($data as $p)
                                            <option value="{{ $p->id_akun }}"
                                                {{ old('id_akun_penjualan') == $p->id_akun ? 'selected' : '' }}>
                                                ({{ $p->kode_akun }}) {{ $p->nama_akun }}</option>
                                        @endforeach
                                    </select>
                                    @error('id_akun_penjualan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mt-2">
                            <button type="submit" class="btn btn-success">
                                <i class="mdi mdi-content-save me-1"></i> Simpan
                            </button>
                            <a class="btn btn-light" href="{{ url('/item') }}" role="button">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

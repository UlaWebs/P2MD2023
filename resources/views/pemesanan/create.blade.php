<x-app-layout>
    @section('title')
        {{ $title ?? 'Pemesanan Pembelian' }}
    @endsection

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex flex-row align-items-center justify-content-between">
                    <h4 class="header-title mb-0">Tambah Data Pemesanan Pembelian</h4>
                    <a href="{{ route('pemesanan') }}" class="btn btn-light btn-sm">
                        <i class="mdi mdi-arrow-left me-1"></i> Kembali
                    </a>
                </div>
                <div class="card-body">
                    <form action="{{ route('pemesanan.store') }}" method="post">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="tgl_pemesanan" class="form-label">Tanggal Pemesanan <span class="text-danger">*</span></label>
                                    <input class="form-control @error('tgl_pemesanan') is-invalid @enderror"
                                        id="tgl_pemesanan" name="tgl_pemesanan" type="date"
                                        value="{{ old('tgl_pemesanan') }}">
                                    @error('tgl_pemesanan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="tgl_jatuh_tempo" class="form-label">Tanggal Jatuh Tempo <span class="text-danger">*</span></label>
                                    <input class="form-control @error('tgl_jatuh_tempo') is-invalid @enderror"
                                        id="tgl_jatuh_tempo" name="tgl_jatuh_tempo" type="date"
                                        value="{{ old('tgl_jatuh_tempo') }}">
                                    @error('tgl_jatuh_tempo')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="keterangan" class="form-label">Keterangan</label>
                                    <input class="form-control @error('keterangan') is-invalid @enderror" id="keterangan"
                                        name="keterangan" type="text" placeholder="Contoh: Pemesanan Bahan Baku"
                                        value="{{ old('keterangan') }}">
                                    @error('keterangan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="id_supplier" class="form-label">Nama Supplier <span class="text-danger">*</span></label>
                                    <select class="form-select @error('id_supplier') is-invalid @enderror"
                                        name="id_supplier" id="id_supplier">
                                        <option value="">-- Pilih Nama Supplier--</option>
                                        @foreach ($data as $p)
                                            <option value="{{ $p->id_supplier }}"
                                                {{ old('id_supplier') == $p->id_supplier ? 'selected' : '' }}>
                                                {{ $p->nama_supplier }} - {{ $p->jenis_supplier }}</option>
                                        @endforeach
                                    </select>
                                    @error('id_supplier')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="mb-3">
                                    <label for="alamat_pengiriman" class="form-label">Alamat</label>
                                    <input class="form-control @error('alamat_pengiriman') is-invalid @enderror"
                                        id="alamat_pengiriman" name="alamat_pengiriman" type="text"
                                        placeholder="Contoh: Jl. Raya Bandung" value="{{ old('alamat_pengiriman') }}">
                                    @error('alamat_pengiriman')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="id_kas" class="form-label">Kas</label>
                                    <select class="form-select @error('id_kas') is-invalid @enderror" name="id_kas"
                                        id="id_kas">
                                        <option value="">-- Pilih Nama Kas --</option>
                                        @foreach ($data_kas as $p)
                                            <option value="{{ $p->id_kas }}"
                                                {{ old('id_kas') == $p->id_kas ? 'selected' : '' }}>
                                                {{ $p->nama_kas }}</option>
                                        @endforeach
                                    </select>
                                    @error('id_kas')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="nominal_uang_muka" class="form-label">Nominal Uang Muka</label>
                                    <input class="form-control @error('nominal_uang_muka') is-invalid @enderror"
                                        id="nominal_uang_muka" name="nominal_uang_muka" type="text"
                                        placeholder="Contoh: 10000" value="{{ old('nominal_uang_muka') }}">
                                    @error('nominal_uang_muka')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mt-2">
                            <button type="submit" class="btn btn-success">
                                <i class="mdi mdi-content-save me-1"></i> Simpan
                            </button>
                            <a class="btn btn-light" href="{{ url('/pemesanan') }}" role="button">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

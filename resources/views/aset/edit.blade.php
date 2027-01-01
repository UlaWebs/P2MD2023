<x-app-layout>
    @section('title')
        {{ $title }} (Edit)
    @endsection

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex flex-row align-items-center justify-content-between">
                    <h4 class="header-title mb-0">Ubah Data {{ $title }}</h4>
                    <a href="{{ url('/aset') }}" class="btn btn-light btn-sm">
                        <i class="mdi mdi-arrow-left me-1"></i> Kembali
                    </a>
                </div>
                <div class="card-body">
                    <form action="{{ route('aset.update') }}" method="post">
                        @csrf
                        <input id="id_aset" name="id_aset" type="hidden" value="{{ $id_aset }}">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="kode_aset" class="form-label">Kode Aset <span class="text-danger">*</span></label>
                                    <input class="form-control @error('kode_aset') is-invalid @enderror" id="kode_aset"
                                        name="kode_aset" type="text" value="{{ old('kode_aset', $kode_aset) }}">
                                    @error('kode_aset')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="nama_aset" class="form-label">Nama Aset <span class="text-danger">*</span></label>
                                    <input class="form-control @error('nama_aset') is-invalid @enderror" id="nama_aset"
                                        name="nama_aset" value="{{ old('nama_aset', $nama_aset) }}">
                                    @error('nama_aset')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="tingkat_penyusutan" class="form-label">Tingkat Penyusutan (Per Tahun) <span class="text-danger">*</span></label>
                                    <input class="form-control @error('tingkat_penyusutan') is-invalid @enderror"
                                        id="tingkat_penyusutan" name="tingkat_penyusutan"
                                        value="{{ old('tingkat_penyusutan', $tingkat_penyusutan) }}">
                                    @error('tingkat_penyusutan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="id_kategori_aset" class="form-label">Nama Kategori Aset <span class="text-danger">*</span></label>
                                    <select class="form-select @error('id_kategori_aset') is-invalid @enderror"
                                        name="id_kategori_aset" id="id_kategori_aset">
                                        <option value="">-- Pilih Nama Kategori Aset --</option>
                                        @foreach ($data as $p)
                                            <option value="{{ $p->id_kategori_aset }}"
                                                {{ $p->id_kategori_aset == old('id_kategori_aset', $id_kategori_aset) ? 'selected' : '' }}>
                                                {{ $p->nama_kategori_aset }}</option>
                                        @endforeach
                                    </select>
                                    @error('id_kategori_aset')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="id_akun_aktiva_tetap" class="form-label">Nama Akun Aktiva Tetap <span class="text-danger">*</span></label>
                                    <select class="form-select @error('id_akun_aktiva_tetap') is-invalid @enderror"
                                        id="id_akun_aktiva_tetap" name="id_akun_aktiva_tetap">
                                        <option value="">-- Pilih Akun --</option>
                                        @foreach ($data2 as $p)
                                            <option value="{{ $p->id_akun }}"
                                                {{ $p->id_akun == old('id_akun_aktiva_tetap', $id_akun_aktiva_tetap) ? 'selected' : '' }}>
                                                ({{ $p->kode_akun }}) {{ $p->nama_akun }}</option>
                                        @endforeach
                                    </select>
                                    @error('id_akun_aktiva_tetap')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="id_akun_beban_penyusutan" class="form-label">Nama Akun Beban Penyusutan <span class="text-danger">*</span></label>
                                    <select class="form-select @error('id_akun_beban_penyusutan') is-invalid @enderror"
                                        id="id_akun_beban_penyusutan" name="id_akun_beban_penyusutan">
                                        <option value="">-- Pilih Akun --</option>
                                        @foreach ($data2 as $p)
                                            <option value="{{ $p->id_akun }}"
                                                {{ $p->id_akun == old('id_akun_beban_penyusutan', $id_akun_beban_penyusutan) ? 'selected' : '' }}>
                                                ({{ $p->kode_akun }}) {{ $p->nama_akun }}</option>
                                        @endforeach
                                    </select>
                                    @error('id_akun_beban_penyusutan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="id_akun_akumulasi_penyusutan" class="form-label">Nama Akun Akumulasi Penyusutan <span class="text-danger">*</span></label>
                                    <select class="form-select @error('id_akun_akumulasi_penyusutan') is-invalid @enderror"
                                        id="id_akun_akumulasi_penyusutan" name="id_akun_akumulasi_penyusutan">
                                        <option value="">-- Pilih Akun --</option>
                                        @foreach ($data2 as $p)
                                            <option value="{{ $p->id_akun }}"
                                                {{ $p->id_akun == old('id_akun_akumulasi_penyusutan', $id_akun_akumulasi_penyusutan) ? 'selected' : '' }}>
                                                ({{ $p->kode_akun }}) {{ $p->nama_akun }}</option>
                                        @endforeach
                                    </select>
                                    @error('id_akun_akumulasi_penyusutan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mt-2">
                            <button type="submit" class="btn btn-success">
                                <i class="mdi mdi-content-save me-1"></i> Simpan
                            </button>
                            <a class="btn btn-light" href="{{ url('/aset') }}" role="button">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

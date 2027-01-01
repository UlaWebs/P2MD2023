<x-app-layout>
    @section('title')
        {{ $title }}
    @endsection

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex flex-row align-items-center justify-content-between">
                    <h4 class="header-title mb-0">Tambah Data {{ $title }}</h4>
                    <a href="{{ url('/kategori-aset') }}" class="btn btn-light btn-sm">
                        <i class="mdi mdi-arrow-left me-1"></i> Kembali
                    </a>
                </div>
                <div class="card-body">
                    <form action="{{ route('kategori-aset.store') }}" method="post">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="nama_kategori_aset" class="form-label">Nama Kategori Aset <span class="text-danger">*</span></label>
                                    <input class="form-control @error('nama_kategori_aset') is-invalid @enderror"
                                        id="nama_kategori_aset" name="nama_kategori_aset" type="text"
                                        placeholder="Contoh: Aset Motor" value="{{ old('nama_kategori_aset') }}">
                                    @error('nama_kategori_aset')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="umur_ekonomis" class="form-label">Umur Ekonomis (Bulan) <span class="text-danger">*</span></label>
                                    <input class="form-control @error('umur_ekonomis') is-invalid @enderror"
                                        id="umur_ekonomis" name="umur_ekonomis" type="text" placeholder="Cth: 12"
                                        value="{{ old('umur_ekonomis') }}">
                                    @error('umur_ekonomis')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="metode_penyusutan" class="form-label">Metode Penyusutan <span class="text-danger">*</span></label>
                                    <select class="form-select @error('metode_penyusutan') is-invalid @enderror"
                                        name="metode_penyusutan" id="metode_penyusutan">
                                        <option value="">-- Pilih Metode Penyusutan Aset--</option>
                                        <option value="garislurus" {{ old('metode_penyusutan') == 'garislurus' ? 'selected' : '' }}>-- Garis Lurus--</option>
                                        <option value="saldomenurun" {{ old('metode_penyusutan') == 'saldomenurun' ? 'selected' : '' }}>-- Saldo Menurun--</option>
                                        <option value="angkatahun" {{ old('metode_penyusutan') == 'angkatahun' ? 'selected' : '' }}>-- Angka Tahun --</option>
                                    </select>
                                    @error('metode_penyusutan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mt-2">
                            <button type="submit" class="btn btn-success">
                                <i class="mdi mdi-content-save me-1"></i> Simpan
                            </button>
                            <a class="btn btn-light" href="{{ url('/kategori-aset') }}" role="button">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

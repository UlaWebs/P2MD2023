<x-app-layout>
    @section('title')
        Vendor (Edit)
    @endsection

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex flex-row align-items-center justify-content-between">
                    <h4 class="header-title mb-0">Ubah Data Vendor</h4>
                    <a href="{{ url('/vendor') }}" class="btn btn-light btn-sm">
                        <i class="mdi mdi-arrow-left me-1"></i> Kembali
                    </a>
                </div>
                <div class="card-body">
                    <form action="{{ route('vendor.update') }}" method="post">
                        @csrf
                        <input id="id_vendor" name="id_vendor" type="hidden" value="{{ $id_vendor }}">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="nama_vendor" class="form-label">Nama Vendor <span class="text-danger">*</span></label>
                                    <input class="form-control @error('nama_vendor') is-invalid @enderror" id="nama_vendor"
                                        name="nama_vendor" type="text" placeholder="Contoh: Fulan"
                                        value="{{ old('nama_vendor', $nama_vendor) }}">
                                    @error('nama_vendor')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="alamat_vendor" class="form-label">Alamat Vendor <span class="text-danger">*</span></label>
                                    <input class="form-control @error('alamat_vendor') is-invalid @enderror" id="alamat_vendor"
                                        name="alamat_vendor" type="text" placeholder="Contoh: Jl. Raya Bandung"
                                        value="{{ old('alamat_vendor', $alamat_vendor) }}">
                                    @error('alamat_vendor')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="no_telp_vendor" class="form-label">No Telepon Vendor <span class="text-danger">*</span></label>
                                    <input class="form-control @error('no_telp_vendor') is-invalid @enderror" id="no_telp_vendor"
                                        name="no_telp_vendor" type="text" placeholder="Contoh: 081222312222"
                                        value="{{ old('no_telp_vendor', $no_telp_vendor) }}">
                                    @error('no_telp_vendor')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="id_akun_hutang" class="form-label">Nama Akun Hutang <span class="text-danger">*</span></label>
                                    <select class="form-select @error('id_akun_hutang') is-invalid @enderror"
                                        name="id_akun_hutang" id="id_akun_hutang">
                                        <option value="">-- Pilih Nama Akun Hutang --</option>
                                        @foreach ($data as $p)
                                            <option value="{{ $p->id_akun }}"
                                                {{ $p->id_akun == old('id_akun_hutang', $id_akun_hutang) ? 'selected' : '' }}>
                                                {{ $p->nama_akun }}</option>
                                        @endforeach
                                    </select>
                                    @error('id_akun_hutang')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mt-2">
                            <button type="submit" class="btn btn-success">
                                <i class="mdi mdi-content-save me-1"></i> Simpan
                            </button>
                            <a class="btn btn-light" href="{{ url('/vendor') }}" role="button">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

<x-app-layout>
    @section('title')
        Pelanggan (Edit)
    @endsection

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex flex-row align-items-center justify-content-between">
                    <h4 class="header-title mb-0">Ubah Data Pelanggan</h4>
                    <a href="{{ url('/pelanggan') }}" class="btn btn-light btn-sm">
                        <i class="mdi mdi-arrow-left me-1"></i> Kembali
                    </a>
                </div>
                <div class="card-body">
                    <form action="{{ route('pelanggan.update') }}" method="post">
                        @csrf
                        <input id="id_pelanggan" name="id_pelanggan" type="hidden" value="{{ $id_pelanggan }}">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="nama_pelanggan" class="form-label">Nama Pelanggan <span class="text-danger">*</span></label>
                                    <input class="form-control @error('nama_pelanggan') is-invalid @enderror" id="nama_pelanggan"
                                        name="nama_pelanggan" type="text" value="{{ old('nama_pelanggan', $nama_pelanggan) }}">
                                    @error('nama_pelanggan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="alamat_pelanggan" class="form-label">Alamat Pelanggan <span class="text-danger">*</span></label>
                                    <input class="form-control @error('alamat_pelanggan') is-invalid @enderror" id="alamat_pelanggan"
                                        name="alamat_pelanggan" type="text" value="{{ old('alamat_pelanggan', $alamat_pelanggan) }}">
                                    @error('alamat_pelanggan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="no_telp_pelanggan" class="form-label">No Telepon Pelanggan <span class="text-danger">*</span></label>
                                    <input class="form-control @error('no_telp_pelanggan') is-invalid @enderror" id="no_telp_pelanggan"
                                        name="no_telp_pelanggan" type="text" value="{{ old('no_telp_pelanggan', $no_telp_pelanggan) }}">
                                    @error('no_telp_pelanggan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="id_akun_piutang" class="form-label">Nama Jenis Akun <span class="text-danger">*</span></label>
                                    <select class="form-select @error('id_akun_piutang') is-invalid @enderror"
                                        name="id_akun_piutang" id="id_akun_piutang">
                                        <option value="">-- Pilih Nama Jenis Akun --</option>
                                        @foreach ($data as $p)
                                            <option value="{{ $p->id_akun }}"
                                                {{ $p->id_akun == old('id_akun_piutang', $id_akun_piutang) ? 'selected' : '' }}>
                                                {{ $p->nama_akun }}</option>
                                        @endforeach
                                    </select>
                                    @error('id_akun_piutang')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mt-2">
                            <button type="submit" class="btn btn-success">
                                <i class="mdi mdi-content-save me-1"></i> Simpan
                            </button>
                            <a class="btn btn-light" href="{{ url('/pelanggan') }}" role="button">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

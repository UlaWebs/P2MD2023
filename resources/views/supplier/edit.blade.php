<x-app-layout>
    @section('title')
        Supplier (Edit)
    @endsection

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex flex-row align-items-center justify-content-between">
                    <h4 class="header-title mb-0">Ubah Data Supplier</h4>
                    <a href="{{ url('/supplier') }}" class="btn btn-light btn-sm">
                        <i class="mdi mdi-arrow-left me-1"></i> Kembali
                    </a>
                </div>
                <div class="card-body">
                    <form action="{{ route('supplier.update') }}" method="post">
                        @csrf
                        <input id="id_supplier" name="id_supplier" type="hidden" value="{{ $id_supplier }}">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="nama_supplier" class="form-label">Nama <span class="text-danger">*</span></label>
                                    <input class="form-control @error('nama_supplier') is-invalid @enderror" id="nama_supplier"
                                        name="nama_supplier" type="text" value="{{ old('nama_supplier', $nama_supplier) }}">
                                    @error('nama_supplier')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="alamat_supplier" class="form-label">Alamat Supplier <span class="text-danger">*</span></label>
                                    <input class="form-control @error('alamat_supplier') is-invalid @enderror" id="alamat_supplier"
                                        name="alamat_supplier" type="text" value="{{ old('alamat_supplier', $alamat_supplier) }}">
                                    @error('alamat_supplier')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="no_telp_supplier" class="form-label">No Telepon Supplier <span class="text-danger">*</span></label>
                                    <input class="form-control @error('no_telp_supplier') is-invalid @enderror" id="no_telp_supplier"
                                        name="no_telp_supplier" type="text" value="{{ old('no_telp_supplier', $no_telp_supplier) }}">
                                    @error('no_telp_supplier')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="id_akun_hutang" class="form-label">Nama Akun Hutang <span class="text-danger">*</span></label>
                                    <select class="form-select @error('id_akun_hutang') is-invalid @enderror"
                                        id="id_akun_hutang" name="id_akun_hutang">
                                        <option value="">-- Pilih Akun Hutang --</option>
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
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="id_akun_uang_muka_pembelian" class="form-label">Nama Akun Uang Muka Pembelian <span class="text-danger">*</span></label>
                                    <select class="form-select @error('id_akun_uang_muka_pembelian') is-invalid @enderror"
                                        id="id_akun_uang_muka_pembelian" name="id_akun_uang_muka_pembelian">
                                        <option value="">-- Pilih Akun Uang Muka Pembelian --</option>
                                        @foreach ($data as $p)
                                            <option value="{{ $p->id_akun }}"
                                                {{ $p->id_akun == old('id_akun_uang_muka_pembelian', $id_akun_uang_muka_pembelian) ? 'selected' : '' }}>
                                                {{ $p->nama_akun }}</option>
                                        @endforeach
                                    </select>
                                    @error('id_akun_uang_muka_pembelian')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="jenis_supplier" class="form-label">Jenis Supplier <span class="text-danger">*</span></label>
                                    <select class="form-select @error('jenis_supplier') is-invalid @enderror"
                                        id="jenis_supplier" name="jenis_supplier">
                                        <option value="">-- Pilih Jenis Supplier --</option>
                                        @foreach ($supplier_type as $p)
                                            <option value="{{ $p->supplier_type }}"
                                                {{ $p->supplier_type == old('jenis_supplier', $jenis_supplier) ? 'selected' : '' }}>
                                                {{ $p->supplier_type }}</option>
                                        @endforeach
                                    </select>
                                    @error('jenis_supplier')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mt-2">
                            <button type="submit" class="btn btn-success">
                                <i class="mdi mdi-content-save me-1"></i> Simpan
                            </button>
                            <a class="btn btn-light" href="{{ url('/supplier') }}" role="button">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

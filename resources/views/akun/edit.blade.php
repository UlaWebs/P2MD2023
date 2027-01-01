<x-app-layout>
    @section('title')
        {{ $title }} (Edit)
    @endsection

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex flex-row align-items-center justify-content-between">
                    <h4 class="header-title mb-0">Ubah Data {{ $title }}</h4>
                    <a href="{{ url('/akun') }}" class="btn btn-light btn-sm">
                        <i class="mdi mdi-arrow-left me-1"></i> Kembali
                    </a>
                </div>
                <div class="card-body">
                    <form action="{{ route('akun.update') }}" method="post">
                        @csrf
                        <input id="id_akun" name="id_akun" type="hidden" value="{{ $id_akun }}">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="kode_akun" class="form-label">Kode Akun <span class="text-danger">*</span></label>
                                    <input class="form-control @error('kode_akun') is-invalid @enderror" id="kode_akun"
                                        name="kode_akun" type="text" placeholder="Contoh: 111"
                                        value="{{ old('kode_akun', $kode_akun) }}">
                                    @error('kode_akun')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="nama_akun" class="form-label">Nama Akun <span class="text-danger">*</span></label>
                                    <input class="form-control @error('nama_akun') is-invalid @enderror" id="nama_akun"
                                        name="nama_akun" type="text" value="{{ old('nama_akun', $nama_akun) }}">
                                    @error('nama_akun')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="id_jenis_akun" class="form-label">Nama Jenis Akun <span class="text-danger">*</span></label>
                                    <select class="form-select @error('id_jenis_akun') is-invalid @enderror"
                                        name="id_jenis_akun" id="id_jenis_akun">
                                        <option value="">-- Pilih Nama Jenis Akun --</option>
                                        @foreach ($data as $p)
                                            <option value="{{ $p->id_jenis_akun }}"
                                                {{ $p->id_jenis_akun == old('id_jenis_akun', $id_jenis_akun) ? 'selected' : '' }}>
                                                {{ $p->nama_jenis_akun }}</option>
                                        @endforeach
                                    </select>
                                    @error('id_jenis_akun')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mt-2">
                            <button type="submit" class="btn btn-success">
                                <i class="mdi mdi-content-save me-1"></i> Simpan
                            </button>
                            <a class="btn btn-light" href="{{ url('/akun') }}" role="button">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

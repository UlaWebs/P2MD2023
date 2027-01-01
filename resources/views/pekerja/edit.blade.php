<x-app-layout>
    @section('title')
        {{ $title }} (Edit)
    @endsection

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex flex-row align-items-center justify-content-between">
                    <h4 class="header-title mb-0">Ubah Data Upah</h4>
                    <a href="{{ url('/pekerja') }}" class="btn btn-light btn-sm">
                        <i class="mdi mdi-arrow-left me-1"></i> Kembali
                    </a>
                </div>
                <div class="card-body">
                    <form action="{{ route('pekerja.update') }}" method="post">
                        @csrf
                        <input id="id_pekerja" name="id_pekerja" type="hidden" value="{{ $id_pekerja }}">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="nama_pekerja" class="form-label">Nama Jenis Upah <span class="text-danger">*</span></label>
                                    <input class="form-control @error('nama_pekerja') is-invalid @enderror" id="nama_pekerja"
                                        name="nama_pekerja" type="text" value="{{ old('nama_pekerja', $nama_pekerja) }}">
                                    @error('nama_pekerja')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="id_akun_biaya_upah" class="form-label">Nama Akun Biaya <span class="text-danger">*</span></label>
                                    <select class="form-select @error('id_akun_biaya_upah') is-invalid @enderror"
                                        name="id_akun_biaya_upah" id="id_akun_biaya_upah">
                                        <option value="">-- Pilih Akun --</option>
                                        @foreach ($data as $p)
                                            <option value="{{ $p->id_akun }}"
                                                {{ $p->id_akun == old('id_akun_biaya_upah', $id_akun_biaya_upah) ? 'selected' : '' }}>
                                                {{ $p->nama_akun }}</option>
                                        @endforeach
                                    </select>
                                    @error('id_akun_biaya_upah')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="id_akun_utang_upah" class="form-label">Nama Akun Utang Upah <span class="text-danger">*</span></label>
                                    <select class="form-select @error('id_akun_utang_upah') is-invalid @enderror"
                                        name="id_akun_utang_upah" id="id_akun_utang_upah">
                                        <option value="">-- Pilih Akun --</option>
                                        @foreach ($data as $p)
                                            <option value="{{ $p->id_akun }}"
                                                {{ $p->id_akun == old('id_akun_utang_upah', $id_akun_utang_upah) ? 'selected' : '' }}>
                                                {{ $p->nama_akun }}</option>
                                        @endforeach
                                    </select>
                                    @error('id_akun_utang_upah')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mt-2">
                            <button type="submit" class="btn btn-success">
                                <i class="mdi mdi-content-save me-1"></i> Simpan
                            </button>
                            <a class="btn btn-light" href="{{ url('/pekerja') }}" role="button">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

<x-app-layout>
    @section('title')
        {{ $title }} (Edit)
    @endsection

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex flex-row align-items-center justify-content-between">
                    <h4 class="header-title mb-0">Ubah Data Biaya</h4>
                    <a href="{{ url('/biaya') }}" class="btn btn-light btn-sm">
                        <i class="mdi mdi-arrow-left me-1"></i> Kembali
                    </a>
                </div>
                <div class="card-body">
                    <form action="{{ route('biaya.update') }}" method="post">
                        @csrf
                        <input id="id_biaya" name="id_biaya" type="hidden" value="{{ $id_biaya }}">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="nama_biaya" class="form-label">Nama Biaya <span class="text-danger">*</span></label>
                                    <input class="form-control @error('nama_biaya') is-invalid @enderror" id="nama_biaya"
                                        name="nama_biaya" type="text" value="{{ old('nama_biaya', $nama_biaya) }}">
                                    @error('nama_biaya')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="id_akun_biaya" class="form-label">Nama Akun <span class="text-danger">*</span></label>
                                    <select class="form-select @error('id_akun_biaya') is-invalid @enderror"
                                        name="id_akun_biaya" id="id_akun_biaya">
                                        <option value="">-- Pilih Akun --</option>
                                        @foreach ($data as $p)
                                            <option value="{{ $p->id_akun }}"
                                                {{ $p->id_akun == old('id_akun_biaya', $id_akun_biaya) ? 'selected' : '' }}>
                                                {{ $p->nama_akun }}</option>
                                        @endforeach
                                    </select>
                                    @error('id_akun_biaya')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mt-2">
                            <button type="submit" class="btn btn-success">
                                <i class="mdi mdi-content-save me-1"></i> Simpan
                            </button>
                            <a class="btn btn-light" href="{{ url('/biaya') }}" role="button">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

<x-app-layout>
    @section('title')
        {{ $title }} (Edit)
    @endsection

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex flex-row align-items-center justify-content-between">
                    <h4 class="header-title mb-0">Ubah Data Kas</h4>
                    <a href="{{ url('/kas') }}" class="btn btn-light btn-sm">
                        <i class="mdi mdi-arrow-left me-1"></i> Kembali
                    </a>
                </div>
                <div class="card-body">
                    <form action="{{ route('kas.update') }}" method="post">
                        @csrf
                        <input id="id_kas" name="id_kas" type="hidden" value="{{ $id_kas }}">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="nama_kas" class="form-label">Nama Kas <span class="text-danger">*</span></label>
                                    <input class="form-control @error('nama_kas') is-invalid @enderror" id="nama_kas"
                                        name="nama_kas" type="text" value="{{ old('nama_kas', $nama_kas) }}">
                                    @error('nama_kas')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="id_akun_kas" class="form-label">Nama Akun <span class="text-danger">*</span></label>
                                    <select class="form-select @error('id_akun_kas') is-invalid @enderror"
                                        name="id_akun_kas" id="id_akun_kas">
                                        <option value="">-- Pilih Akun --</option>
                                        @foreach ($data as $p)
                                            <option value="{{ $p->id_akun }}"
                                                {{ $p->id_akun == old('id_akun_kas', $id_akun_kas) ? 'selected' : '' }}>
                                                {{ $p->nama_akun }}</option>
                                        @endforeach
                                    </select>
                                    @error('id_akun_kas')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mt-2">
                            <button type="submit" class="btn btn-success">
                                <i class="mdi mdi-content-save me-1"></i> Simpan
                            </button>
                            <a class="btn btn-light" href="{{ url('/kas') }}" role="button">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

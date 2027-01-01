<x-app-layout>
    @section('title')
        {{ $title }} (Edit)
    @endsection

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex flex-row align-items-center justify-content-between">
                    <h4 class="header-title mb-0">Ubah Data {{ $title }}</h4>
                    <a href="{{ url('/saldoawal') }}" class="btn btn-light btn-sm">
                        <i class="mdi mdi-arrow-left me-1"></i> Kembali
                    </a>
                </div>
                <div class="card-body">
                    <form action="{{ route('saldoawal.update') }}" method="post">
                        @csrf
                        <input id="id_akun" name="id_akun" type="hidden" value="{{ $id_akun }}">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="nama_akun" class="form-label">Nama Akun</label>
                                    <input class="form-control @error('nama_akun') is-invalid @enderror" id="nama_akun"
                                        name="nama_akun" type="text" value="{{ old('nama_akun', $nama_akun) }}" readonly>
                                    @error('nama_akun')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="saldo_awal" class="form-label">Saldo Awal</label>
                                    <input class="form-control @error('saldo_awal') is-invalid @enderror" id="saldo_awal"
                                        name="saldo_awal" type="number" step="0.001"
                                        value="{{ old('saldo_awal', $saldo_awal) }}">
                                    @error('saldo_awal')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mt-2">
                            <button type="submit" class="btn btn-success">
                                <i class="mdi mdi-content-save me-1"></i> Simpan
                            </button>
                            <a class="btn btn-light" href="{{ url('/saldoawal') }}" role="button">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

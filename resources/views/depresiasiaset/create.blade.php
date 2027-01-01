<x-app-layout>
    @section('title')
        {{ $title ?? 'Depresiasi Aset' }}
    @endsection

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex flex-row align-items-center justify-content-between">
                    <h4 class="header-title mb-0">Tambah Data Depresiasi Aset</h4>
                    <a href="{{ route('depresiasiaset') }}" class="btn btn-light btn-sm">
                        <i class="mdi mdi-arrow-left me-1"></i> Kembali
                    </a>
                </div>
                <div class="card-body">
                    <form action="{{ route('depresiasiaset.store') }}" method="post">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="tgl_depresiasi" class="form-label">Tanggal Depresiasi Aset <span class="text-danger">*</span></label>
                                    <input class="form-control @error('tgl_depresiasi') is-invalid @enderror"
                                        id="tgl_depresiasi" name="tgl_depresiasi" type="date"
                                        value="{{ old('tgl_depresiasi') }}">
                                    @error('tgl_depresiasi')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mt-2">
                            <button type="submit" class="btn btn-success">
                                <i class="mdi mdi-content-save me-1"></i> Simpan
                            </button>
                            <a class="btn btn-light" href="{{ url('/depresiasiaset') }}" role="button">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

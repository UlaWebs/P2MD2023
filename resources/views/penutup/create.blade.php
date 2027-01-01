<x-app-layout>
    @section('title')
        {{ $title ?? 'Jurnal Penutup' }}
    @endsection

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex flex-row align-items-center justify-content-between">
                    <h4 class="header-title mb-0">Tambah Data Jurnal Penutup</h4>
                    <a href="{{ url('/penutup') }}" class="btn btn-light btn-sm">
                        <i class="mdi mdi-arrow-left me-1"></i> Kembali
                    </a>
                </div>
                <div class="card-body">
                    <form action="{{ route('penutup.store') }}" method="post">
                        @csrf
                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="tgl_jurnal" class="form-label">Tanggal <span class="text-danger">*</span></label>
                                    <input class="form-control @error('tgl_jurnal') is-invalid @enderror" id="tgl_jurnal"
                                        name="tgl_jurnal" type="date" value="{{ old('tgl_jurnal') }}">
                                    @error('tgl_jurnal')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="keterangan" class="form-label">Keterangan <span class="text-danger">*</span></label>
                                    <input class="form-control @error('keterangan') is-invalid @enderror" id="keterangan"
                                        name="keterangan" type="text" placeholder="Contoh: Penutupan tahun buku 2024"
                                        value="{{ old('keterangan') }}">
                                    @error('keterangan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="persentase" class="form-label">Persentase Laba Ditahan (%) <span class="text-danger">*</span></label>
                                    <input class="form-control @error('persentase') is-invalid @enderror" id="persentase"
                                        name="persentase" type="number" min="0" max="100"
                                        value="{{ old('persentase') }}">
                                    @error('persentase')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mt-2">
                            <button type="submit" class="btn btn-success">
                                <i class="mdi mdi-content-save me-1"></i> Simpan
                            </button>
                            <a class="btn btn-light" href="{{ url('/penutup') }}" role="button">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

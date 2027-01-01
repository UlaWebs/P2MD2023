<x-app-layout>
    @section('title')
        {{ $title ?? 'Pengeluaran Biaya' }} (Edit)
    @endsection

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex flex-row align-items-center justify-content-between">
                    <h4 class="header-title mb-0">Ubah Data Pengeluaran Biaya</h4>
                    <a href="{{ url('/pengeluaranbiaya') }}" class="btn btn-light btn-sm">
                        <i class="mdi mdi-arrow-left me-1"></i> Kembali
                    </a>
                </div>
                <div class="card-body">
                    <form action="{{ route('pengeluaranbiaya.update') }}" method="post">
                        @csrf
                        <input type="hidden" id="id_pengeluaran_biaya" name="id_pengeluaran_biaya"
                            value="{{ $id_pengeluaran_biaya }}">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="tgl_pengeluaran_biaya" class="form-label">Tanggal Pengeluaran Biaya <span class="text-danger">*</span></label>
                                    <input class="form-control @error('tgl_pengeluaran_biaya') is-invalid @enderror"
                                        id="tgl_pengeluaran_biaya" name="tgl_pengeluaran_biaya" type="date"
                                        value="{{ old('tgl_pengeluaran_biaya', $tgl_pengeluaran_biaya) }}">
                                    @error('tgl_pengeluaran_biaya')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="keterangan" class="form-label">Keterangan</label>
                                    <input class="form-control @error('keterangan') is-invalid @enderror" id="keterangan"
                                        name="keterangan" type="text" value="{{ old('keterangan', $keterangan) }}">
                                    @error('keterangan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="id_biaya" class="form-label">Biaya <span class="text-danger">*</span></label>
                                    <select class="form-select @error('id_biaya') is-invalid @enderror" name="id_biaya"
                                        id="id_biaya">
                                        <option value="">-- Pilih Biaya --</option>
                                        @foreach ($biaya as $p)
                                            <option value="{{ $p->id_biaya }}"
                                                {{ $p->id_biaya == old('id_biaya', $id_biaya) ? 'selected' : '' }}>
                                                {{ $p->nama_biaya }}</option>
                                        @endforeach
                                    </select>
                                    @error('id_biaya')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="id_kas" class="form-label">Kas <span class="text-danger">*</span></label>
                                    <select class="form-select @error('id_kas') is-invalid @enderror" name="id_kas"
                                        id="id_kas">
                                        <option value="">-- Pilih Kas --</option>
                                        @foreach ($kas as $p)
                                            <option value="{{ $p->id_kas }}"
                                                {{ $p->id_kas == old('id_kas', $id_kas) ? 'selected' : '' }}>
                                                {{ $p->nama_kas }}</option>
                                        @endforeach
                                    </select>
                                    @error('id_kas')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="nominal" class="form-label">Nominal <span class="text-danger">*</span></label>
                                    <input class="form-control @error('nominal') is-invalid @enderror" id="nominal"
                                        name="nominal" type="number" value="{{ old('nominal', $nominal) }}">
                                    @error('nominal')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mt-2">
                            <button type="submit" class="btn btn-success">
                                <i class="mdi mdi-content-save me-1"></i> Simpan
                            </button>
                            <a class="btn btn-light" href="{{ url('/pengeluaranbiaya') }}" role="button">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

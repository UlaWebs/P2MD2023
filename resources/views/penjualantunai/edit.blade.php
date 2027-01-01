<x-app-layout>
    @section('title')
        {{ $title ?? 'Penjualan Tunai' }} (Edit)
    @endsection

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex flex-row align-items-center justify-content-between">
                    <h4 class="header-title mb-0">Edit Data Penjualan Tunai</h4>
                    <a href="{{ route('penjualantunai') }}" class="btn btn-light btn-sm">
                        <i class="mdi mdi-arrow-left me-1"></i> Kembali
                    </a>
                </div>
                <div class="card-body">
                    <form action="{{ route('penjualantunai.update') }}" method="post">
                        @csrf
                        <input type="hidden" id="id_penjualan_tunai_header" name="id_penjualan_tunai_header"
                            value="{{ $id_penjualan_tunai_header }}">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="tgl_penjualan" class="form-label">Tanggal Penjualan Tunai <span class="text-danger">*</span></label>
                                    <input class="form-control @error('tgl_penjualan') is-invalid @enderror"
                                        id="tgl_penjualan" name="tgl_penjualan" type="date"
                                        value="{{ old('tgl_penjualan', $tgl_penjualan) }}">
                                    @error('tgl_penjualan')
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
                                    <label for="id_pelanggan" class="form-label">Nama Pelanggan <span class="text-danger">*</span></label>
                                    <select class="form-select @error('id_pelanggan') is-invalid @enderror"
                                        name="id_pelanggan" id="id_pelanggan">
                                        <option value="">-- Pilih Nama Pelanggan --</option>
                                        @foreach ($pelanggan as $p)
                                            <option value="{{ $p->id_pelanggan }}"
                                                {{ $p->id_pelanggan == old('id_pelanggan', $id_pelanggan) ? 'selected' : '' }}>
                                                {{ $p->nama_pelanggan }}</option>
                                        @endforeach
                                    </select>
                                    @error('id_pelanggan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="kas" class="form-label">Kas <span class="text-danger">*</span></label>
                                    <select class="form-select @error('kas') is-invalid @enderror" name="kas" id="kas">
                                        <option value="">-- Pilih Kas --</option>
                                        @foreach ($kas as $p)
                                            <option value="{{ $p->id_kas }}"
                                                {{ $p->id_kas == old('kas', $id_kas) ? 'selected' : '' }}>
                                                {{ $p->nama_kas }}</option>
                                        @endforeach
                                    </select>
                                    @error('kas')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mt-2">
                            <button type="submit" class="btn btn-success">
                                <i class="mdi mdi-content-save me-1"></i> Simpan
                            </button>
                            <a class="btn btn-light" href="{{ url('/penjualantunai') }}" role="button">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

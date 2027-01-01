<x-app-layout>
    @section('title')
        {{ $title ?? 'Pemesanan Penjualan' }} (Edit)
    @endsection

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex flex-row align-items-center justify-content-between">
                    <h4 class="header-title mb-0">Ubah Data Pemesanan Penjualan</h4>
                    <a href="{{ url('/pemesananpenjualan') }}" class="btn btn-light btn-sm">
                        <i class="mdi mdi-arrow-left me-1"></i> Kembali
                    </a>
                </div>
                <div class="card-body">
                    <form action="{{ route('pemesananpenjualan.update') }}" method="post">
                        @csrf
                        <input type="hidden" id="id_pemesanan_penjualan_header" name="id_pemesanan_penjualan_header"
                            value="{{ $id_pemesanan_penjualan_header }}">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="tgl_pemesanan" class="form-label">Tanggal Pemesanan <span class="text-danger">*</span></label>
                                    <input class="form-control @error('tgl_pemesanan') is-invalid @enderror"
                                        id="tgl_pemesanan" name="tgl_pemesanan" type="date"
                                        value="{{ old('tgl_pemesanan', $tgl_pemesanan) }}">
                                    @error('tgl_pemesanan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="tgl_jatuh_tempo" class="form-label">Tanggal Jatuh Tempo <span class="text-danger">*</span></label>
                                    <input class="form-control @error('tgl_jatuh_tempo') is-invalid @enderror"
                                        id="tgl_jatuh_tempo" name="tgl_jatuh_tempo" type="date"
                                        value="{{ old('tgl_jatuh_tempo', $tgl_jatuh_tempo) }}">
                                    @error('tgl_jatuh_tempo')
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
                                        @foreach ($data as $p)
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
                        </div>

                        <div class="mt-2">
                            <button type="submit" class="btn btn-success">
                                <i class="mdi mdi-content-save me-1"></i> Simpan
                            </button>
                            <a class="btn btn-light" href="{{ url('/pemesananpenjualan') }}" role="button">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

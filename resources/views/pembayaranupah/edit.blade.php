<x-app-layout>
    @section('title')
        {{ $title ?? 'Pembayaran Upah' }} (Edit)
    @endsection

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex flex-row align-items-center justify-content-between">
                    <h4 class="header-title mb-0">Ubah Pembayaran Upah</h4>
                    <a href="{{ url('/pembayaranupah') }}" class="btn btn-light btn-sm">
                        <i class="mdi mdi-arrow-left me-1"></i> Kembali
                    </a>
                </div>
                <div class="card-body">
                    <form action="{{ route('pembayaranupah.update') }}" method="post">
                        @csrf
                        <input type="hidden" id="id_pembayaran_upah" name="id_pembayaran_upah"
                            value="{{ $id_pembayaran_upah }}">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="tgl_pembayaran" class="form-label">Tanggal Pembayaran <span class="text-danger">*</span></label>
                                    <input class="form-control @error('tgl_pembayaran') is-invalid @enderror"
                                        id="tgl_pembayaran" name="tgl_pembayaran" type="date"
                                        value="{{ old('tgl_pembayaran', $tgl_pembayaran) }}">
                                    @error('tgl_pembayaran')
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
                                    <label for="id_produksi_detail_tenaga_kerja" class="form-label">Produksi Detail Tenaga Kerja <span class="text-danger">*</span></label>
                                    <select class="form-select @error('id_produksi_detail_tenaga_kerja') is-invalid @enderror"
                                        name="id_produksi_detail_tenaga_kerja" id="id_produksi_detail_tenaga_kerja">
                                        <option value="">-- Pilih No Produksi / Tenaga Kerja --</option>
                                        @foreach ($produksi_detail_tenaga_kerja as $p)
                                            <option value="{{ $p->id_produksi_detail_tenaga_kerja }}"
                                                {{ $p->id_produksi_detail_tenaga_kerja == old('id_produksi_detail_tenaga_kerja', $id_produksi_detail_tenaga_kerja) ? 'selected' : '' }}>
                                                {{ $p->no_produksi }} - @currency($p->biaya_tenaga_kerja) -
                                                {{ $p->nama_pekerja }} - {{ $p->tgl_produksi }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('id_produksi_detail_tenaga_kerja')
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
                                    <label for="nominal" class="form-label">Nominal Pembayaran Upah <span class="text-danger">*</span></label>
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
                            <a class="btn btn-light" href="{{ url('/pembayaranupah') }}" role="button">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

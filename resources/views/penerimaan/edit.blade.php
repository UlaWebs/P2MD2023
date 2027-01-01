<x-app-layout>
    @section('title')
        {{ $title ?? 'Penerimaan Bahan' }} (Edit)
    @endsection

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex flex-row align-items-center justify-content-between">
                    <h4 class="header-title mb-0">Ubah Data Penerimaan</h4>
                    <a href="{{ route('penerimaan') }}" class="btn btn-light btn-sm">
                        <i class="mdi mdi-arrow-left me-1"></i> Kembali
                    </a>
                </div>
                <div class="card-body">
                    <form action="{{ route('penerimaan.update') }}" method="post">
                        @csrf
                        <input id="id_penerimaan_header" name="id_penerimaan_header" type="hidden"
                            value="{{ $id_penerimaan_header }}">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="no_penerimaan" class="form-label">No Penerimaan</label>
                                    <input class="form-control @error('no_penerimaan') is-invalid @enderror"
                                        id="no_penerimaan" name="no_penerimaan" type="text"
                                        value="{{ old('no_penerimaan', $no_penerimaan) }}">
                                    @error('no_penerimaan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="tgl_penerimaan" class="form-label">Tanggal Penerimaan <span class="text-danger">*</span></label>
                                    <input class="form-control @error('tgl_penerimaan') is-invalid @enderror"
                                        id="tgl_penerimaan" name="tgl_penerimaan" type="date"
                                        value="{{ old('tgl_penerimaan', $tgl_penerimaan) }}">
                                    @error('tgl_penerimaan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="id_pemesanan_header" class="form-label">No Pemesanan <span class="text-danger">*</span></label>
                                    <select class="form-select @error('id_pemesanan_header') is-invalid @enderror"
                                        name="id_pemesanan_header" id="id_pemesanan_header">
                                        <option value="">-- Pilih No Pemesanan --</option>
                                        @foreach ($data as $p)
                                            <option value="{{ $p->id_pemesanan_header }}"
                                                {{ $p->id_pemesanan_header == old('id_pemesanan_header', $id_pemesanan_header) ? 'selected' : '' }}>
                                                {{ $p->no_pemesanan }}</option>
                                        @endforeach
                                    </select>
                                    @error('id_pemesanan_header')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="no_faktur_pembelian" class="form-label">No Faktur Pembelian</label>
                                    <input class="form-control @error('no_faktur_pembelian') is-invalid @enderror"
                                        id="no_faktur_pembelian" name="no_faktur_pembelian" type="text"
                                        value="{{ old('no_faktur_pembelian', $no_faktur_pembelian) }}">
                                    @error('no_faktur_pembelian')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="mb-3">
                                    <label for="keterangan" class="form-label">Keterangan</label>
                                    <input class="form-control @error('keterangan') is-invalid @enderror" id="keterangan"
                                        name="keterangan" type="text" value="{{ old('keterangan', $keterangan) }}">
                                    @error('keterangan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mt-2">
                            <button type="submit" class="btn btn-success">
                                <i class="mdi mdi-content-save me-1"></i> Simpan
                            </button>
                            <a class="btn btn-light" href="{{ url('/penerimaan') }}" role="button">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

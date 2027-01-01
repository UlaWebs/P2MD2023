<x-app-layout>
    @section('title')
        {{ $title ?? 'Pengiriman' }} (Edit)
    @endsection

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex flex-row align-items-center justify-content-between">
                    <h4 class="header-title mb-0">Ubah Data Pengiriman</h4>
                    <a href="{{ url('/pengiriman') }}" class="btn btn-light btn-sm">
                        <i class="mdi mdi-arrow-left me-1"></i> Kembali
                    </a>
                </div>
                <div class="card-body">
                    <form action="{{ route('pengiriman.update') }}" method="post">
                        @csrf
                        <input id="id_pengiriman_header" name="id_pengiriman_header" type="hidden"
                            value="{{ $id_pengiriman_header }}">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="no_pengiriman" class="form-label">No Pengiriman</label>
                                    <input class="form-control @error('no_pengiriman') is-invalid @enderror"
                                        id="no_pengiriman" name="no_pengiriman" type="text"
                                        value="{{ old('no_pengiriman', $no_pengiriman) }}">
                                    @error('no_pengiriman')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="tgl_pengiriman" class="form-label">Tanggal Pengiriman <span class="text-danger">*</span></label>
                                    <input class="form-control @error('tgl_pengiriman') is-invalid @enderror"
                                        id="tgl_pengiriman" name="tgl_pengiriman" type="date"
                                        value="{{ old('tgl_pengiriman', $tgl_pengiriman) }}">
                                    @error('tgl_pengiriman')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="id_pemesanan_penjualan_header" class="form-label">No Pemesanan Penjualan <span class="text-danger">*</span></label>
                                    <select class="form-select @error('id_pemesanan_penjualan_header') is-invalid @enderror"
                                        name="id_pemesanan_penjualan_header" id="id_pemesanan_penjualan_header">
                                        <option value="">-- Pilih No Pemesanan Penjualan --</option>
                                        @foreach ($data as $p)
                                            <option value="{{ $p->id_pemesanan_penjualan_header }}"
                                                {{ $p->id_pemesanan_penjualan_header == old('id_pemesanan_penjualan_header', $id_pemesanan_penjualan_header) ? 'selected' : '' }}>
                                                {{ $p->no_pemesanan_penjualan_header }}</option>
                                        @endforeach
                                    </select>
                                    @error('id_pemesanan_penjualan_header')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="no_invoice" class="form-label">Nomor Invoice</label>
                                    <input class="form-control @error('no_invoice') is-invalid @enderror" id="no_invoice"
                                        name="no_invoice" type="text" value="{{ old('no_invoice', $no_invoice) }}">
                                    @error('no_invoice')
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
                            <a class="btn btn-light" href="{{ url('/pengiriman') }}" role="button">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

<x-app-layout>
    @section('title')
        {{ $title ?? 'Pelunasan' }} (Edit)
    @endsection

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex flex-row align-items-center justify-content-between">
                    <h4 class="header-title mb-0">Ubah Data Pelunasan Kredit</h4>
                    <a href="{{ url('/pelunasankredit') }}" class="btn btn-light btn-sm">
                        <i class="mdi mdi-arrow-left me-1"></i> Kembali
                    </a>
                </div>
                <div class="card-body">
                    <form action="{{ route('pelunasankredit.update') }}" method="post">
                        @csrf
                        <input type="hidden" id="id_pelunasan_kredit" name="id_pelunasan_kredit"
                            value="{{ $id_pelunasan_kredit }}">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="tgl_pelunasan" class="form-label">Tanggal Pelunasan <span class="text-danger">*</span></label>
                                    <input class="form-control @error('tgl_pelunasan') is-invalid @enderror"
                                        id="tgl_pelunasan" name="tgl_pelunasan" type="date"
                                        value="{{ old('tgl_pelunasan', $tgl_pelunasan) }}">
                                    @error('tgl_pelunasan')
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
                                    <label for="id_pengiriman_header" class="form-label">Pengiriman <span class="text-danger">*</span></label>
                                    <select class="form-select @error('id_pengiriman_header') is-invalid @enderror"
                                        name="id_pengiriman_header" id="id_pengiriman_header">
                                        <option value="">-- Pilih Pengiriman --</option>
                                        @foreach ($pengiriman as $p)
                                            <option value="{{ $p->id_pengiriman_header }}"
                                                {{ $p->id_pengiriman_header == old('id_pengiriman_header', $id_pengiriman_header) ? 'selected' : '' }}>
                                                {{ $p->no_pengiriman }} - @currency($p->total_pengiriman) -
                                                {{ $p->nama_pelanggan }} - {{ $p->tgl_pengiriman }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('id_pengiriman_header')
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
                            <a class="btn btn-light" href="{{ url('/pelunasankredit') }}" role="button">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

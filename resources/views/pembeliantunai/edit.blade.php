<x-app-layout>
    @section('title')
        {{ $title ?? 'Pembelian Tunai' }} (Edit)
    @endsection

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex flex-row align-items-center justify-content-between">
                    <h4 class="header-title mb-0">Ubah Data Pembelian Tunai</h4>
                    <a href="{{ route('pembeliantunai') }}" class="btn btn-light btn-sm">
                        <i class="mdi mdi-arrow-left me-1"></i> Kembali
                    </a>
                </div>
                <div class="card-body">
                    <form action="{{ route('pembeliantunai.update') }}" method="post">
                        @csrf
                        <input type="hidden" id="id_pembelian_tunai_header" name="id_pembelian_tunai_header"
                            value="{{ $id_pembelian_tunai_header }}">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="tanggal_pembelian_tunai" class="form-label">Tanggal Pembelian Tunai <span class="text-danger">*</span></label>
                                    <input class="form-control @error('tanggal_pembelian_tunai') is-invalid @enderror"
                                        id="tanggal_pembelian_tunai" name="tanggal_pembelian_tunai" type="date"
                                        value="{{ old('tanggal_pembelian_tunai', $tanggal_pembelian_tunai) }}">
                                    @error('tanggal_pembelian_tunai')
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
                                    <label for="id_supplier" class="form-label">Nama Supplier <span class="text-danger">*</span></label>
                                    <select class="form-select @error('id_supplier') is-invalid @enderror"
                                        name="id_supplier" id="id_supplier">
                                        <option value="">-- Pilih Nama Supplier --</option>
                                        @foreach ($supplier as $p)
                                            <option value="{{ $p->id_supplier }}"
                                                {{ $p->id_supplier == old('id_supplier', $id_supplier) ? 'selected' : '' }}>
                                                {{ $p->nama_supplier }} - {{ $p->jenis_supplier }}</option>
                                        @endforeach
                                    </select>
                                    @error('id_supplier')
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
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="no_faktur_pembelian_tunai" class="form-label">No Faktur Pembelian</label>
                                    <input class="form-control @error('no_faktur_pembelian_tunai') is-invalid @enderror"
                                        id="no_faktur_pembelian_tunai" name="no_faktur_pembelian_tunai" type="text"
                                        value="{{ old('no_faktur_pembelian_tunai', $no_faktur_pembelian_tunai) }}">
                                    @error('no_faktur_pembelian_tunai')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mt-2">
                            <button type="submit" class="btn btn-success">
                                <i class="mdi mdi-content-save me-1"></i> Simpan
                            </button>
                            <a class="btn btn-light" href="{{ url('/pembeliantunai') }}" role="button">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

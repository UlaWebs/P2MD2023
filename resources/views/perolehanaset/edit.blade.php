<x-app-layout>
    @section('title')
        {{ $title ?? 'Perolehan Aset' }} (Edit)
    @endsection

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex flex-row align-items-center justify-content-between">
                    <h4 class="header-title mb-0">Ubah Data Perolehan Aset</h4>
                    <a href="{{ route('perolehanaset') }}" class="btn btn-light btn-sm">
                        <i class="mdi mdi-arrow-left me-1"></i> Kembali
                    </a>
                </div>
                <div class="card-body">
                    <form action="{{ route('perolehanaset.update') }}" method="post">
                        @csrf
                        <input type="hidden" id="id_perolehan_aset_header" name="id_perolehan_aset_header"
                            value="{{ $id_perolehan_aset_header }}">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="tgl_perolehan_aset" class="form-label">Tanggal Perolehan Aset <span class="text-danger">*</span></label>
                                    <input class="form-control @error('tgl_perolehan_aset') is-invalid @enderror"
                                        id="tgl_perolehan_aset" name="tgl_perolehan_aset" type="date"
                                        value="{{ old('tgl_perolehan_aset', $tgl_perolehan_aset) }}">
                                    @error('tgl_perolehan_aset')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="id_vendor" class="form-label">Nama Vendor <span class="text-danger">*</span></label>
                                    <select class="form-select @error('id_vendor') is-invalid @enderror" name="id_vendor"
                                        id="id_vendor">
                                        <option value="">-- Pilih Nama Vendor --</option>
                                        @foreach ($data as $p)
                                            <option value="{{ $p->id_vendor }}"
                                                {{ $p->id_vendor == old('id_vendor', $id_vendor) ? 'selected' : '' }}>
                                                {{ $p->nama_vendor }}</option>
                                        @endforeach
                                    </select>
                                    @error('id_vendor')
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
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="id_kas" class="form-label">Kas</label>
                                    <select class="form-select @error('id_kas') is-invalid @enderror" name="id_kas"
                                        id="id_kas">
                                        <option value="">-- Pilih Nama Kas --</option>
                                        @foreach ($data_kas as $p)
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
                                    <label for="nominal_kas" class="form-label">Nominal Uang Kas</label>
                                    {{-- Format nilai awal dipertahankan (@currency) sesuai perilaku asli --}}
                                    <input class="form-control @error('nominal_kas') is-invalid @enderror"
                                        id="nominal_kas" name="nominal_kas" type="text"
                                        value="@currency($nominal_kas)">
                                    @error('nominal_kas')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mt-2">
                            <button type="submit" class="btn btn-success">
                                <i class="mdi mdi-content-save me-1"></i> Simpan
                            </button>
                            <a class="btn btn-light" href="{{ url('/perolehanaset') }}" role="button">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

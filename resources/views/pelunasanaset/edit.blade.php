<x-app-layout>
    @section('title')
        {{ $title }} (Edit)
    @endsection

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex flex-row align-items-center justify-content-between">
                    <h4 class="header-title mb-0">Ubah Data {{ $title }}</h4>
                    <a href="{{ route('pelunasanaset') }}" class="btn btn-light btn-sm">
                        <i class="mdi mdi-arrow-left me-1"></i> Kembali
                    </a>
                </div>
                <div class="card-body">
                    <form action="{{ route('pelunasanaset.update') }}" method="post">
                        @csrf
                        <input type="text" name="id_perolehan_aset_header" id="id_perolehan_aset_header"
                            value="{{ $id_perolehan_aset_header }}" hidden>
                        <input type="hidden" id="id_pelunasan_aset" value="{{ $id_pelunasan_aset }}"
                            name="id_pelunasan_aset">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="tgl_pelunasan_aset" class="form-label">Tanggal Pelunasan</label>
                                    <input class="form-control @error('tgl_pelunasan_aset') is-invalid @enderror"
                                        id="tgl_pelunasan_aset" name="tgl_pelunasan_aset" type="date"
                                        value="{{ old('tgl_pelunasan_aset', $tgl_pelunasan_aset) }}">
                                    @error('tgl_pelunasan_aset')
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
                                                {{ $p->id_kas == $id_kas ? 'selected' : '' }}>
                                                {{ $p->nama_kas }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('id_kas')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="nominal_pelunasan" class="form-label">Nominal Pelunasan</label>
                                    <input class="form-control @error('nominal_pelunasan') is-invalid @enderror"
                                        id="nominal_pelunasan" name="nominal_pelunasan" type="text"
                                        placeholder="Contoh: 10 000" value="{{ old('nominal_pelunasan', $nominal_pelunasan) }}">
                                    @error('nominal_pelunasan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="no_perolehan_aset" class="form-label">No Perolehan Header</label>
                                    <input class="form-control @error('no_perolehan_aset') is-invalid @enderror"
                                        id="no_perolehan_aset" name="no_perolehan_aset" type="text"
                                        value="{{ old('no_perolehan_aset', $no_perolehan_aset) }}" readonly>
                                    @error('no_perolehan_aset')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mt-2">
                            <button type="submit" class="btn btn-success">
                                <i class="mdi mdi-content-save me-1"></i> Simpan
                            </button>
                            <a class="btn btn-light" href="{{ url('/pelunasanaset') }}" role="button">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

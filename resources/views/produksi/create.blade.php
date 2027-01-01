<x-app-layout>
    @section('title')
        {{ $title ?? 'Produksi' }}
    @endsection

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex flex-row align-items-center justify-content-between">
                    <h4 class="header-title mb-0">Tambah Data Produksi</h4>
                    <a href="{{ url('/produksi') }}" class="btn btn-light btn-sm">
                        <i class="mdi mdi-arrow-left me-1"></i> Kembali
                    </a>
                </div>
                <div class="card-body">
                    <form action="{{ route('produksi.store') }}" method="post">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="tgl_produksi" class="form-label">Tanggal Produksi <span class="text-danger">*</span></label>
                                    <input class="form-control @error('tgl_produksi') is-invalid @enderror"
                                        id="tgl_produksi" name="tgl_produksi" type="date"
                                        value="{{ old('tgl_produksi') }}">
                                    @error('tgl_produksi')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="id_item_output" class="form-label">Nama Item Output <span class="text-danger">*</span></label>
                                    <select class="form-select @error('id_item_output') is-invalid @enderror"
                                        id="id_item_output" name="id_item_output">
                                        <option value="">-- Pilih Nama Item Output --</option>
                                        @foreach ($data_produk_jadi as $item)
                                            <option value="{{ $item->id_item }}"
                                                {{ old('id_item_output') == $item->id_item ? 'selected' : '' }}>
                                                {{ $item->nama_item }} - {{ $item->jenis_item }}</option>
                                        @endforeach
                                    </select>
                                    @error('id_item_output')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="kuantitas" class="form-label">Jumlah Produksi <span class="text-danger">*</span></label>
                                    <input class="form-control @error('kuantitas') is-invalid @enderror" id="kuantitas"
                                        name="kuantitas" type="number" placeholder="Contoh: 100"
                                        value="{{ old('kuantitas') }}">
                                    @error('kuantitas')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="keterangan" class="form-label">Keterangan</label>
                                    <input class="form-control @error('keterangan') is-invalid @enderror" id="keterangan"
                                        name="keterangan" type="text" placeholder="Contoh: Produksi Kursi Rotan"
                                        value="{{ old('keterangan') }}">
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
                            <a class="btn btn-light" href="{{ url('/produksi') }}" role="button">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

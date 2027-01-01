<x-app-layout>
    @section('title')
        {{ $title }}
    @endsection

    <div class="row">
        <div class="col-lg-8 col-xl-6">
            <div class="card">
                <div class="card-header">
                    <h4 class="header-title mb-0">{{ $title }}</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('laporanpenyusutan.show') }}" method="get">
                        @csrf
                        <div class="row">
                            <div class="col-md-12">
                                <div class="mb-3">
                                    <label for="id_inventaris" class="form-label">Inventaris <span class="text-danger">*</span></label>
                                    <select class="form-select @error('id_inventaris') is-invalid @enderror" name="id_inventaris" id="id_inventaris">
                                        <option value="">-- Pilih Aset --</option>
                                        @foreach (collect($data)->groupBy('nama_kategori_aset') as $kategori => $items)
                                            <optgroup label="{{ $kategori }}">
                                                @foreach ($items as $p)
                                                    <option value="{{ $p->id_inventaris }}" {{ old('id_inventaris') == $p->id_inventaris ? 'selected' : '' }}>
                                                        {{ $p->nama_aset }} ({{ $p->kode_aset }})
                                                    </option>
                                                @endforeach
                                            </optgroup>
                                        @endforeach
                                    </select>
                                    @error('id_inventaris')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <i class="mdi mdi-file-search-outline me-1"></i> Tampilkan
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

<x-app-layout>
    @section('title')
        Barang (Edit Satuan)
    @endsection

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex flex-row align-items-center justify-content-between">
                    <h4 class="header-title mb-0">Ubah Satuan Turunan</h4>
                    <a href="{{ url('/item/detail/' . $id_item) }}" class="btn btn-light btn-sm">
                        <i class="mdi mdi-arrow-left me-1"></i> Kembali
                    </a>
                </div>
                <div class="card-body">
                    <form action="{{ route('item.updatedetail') }}" method="post">
                        @csrf
                        <input type="hidden" name="id_item_satuan" id="id_item_satuan" value="{{ $id_item_satuan }}">
                        <input type="hidden" name="id_item" id="id_item" value="{{ $id_item }}">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="satuan" class="form-label">Satuan <span class="text-danger">*</span></label>
                                    <input class="form-control @error('satuan') is-invalid @enderror" id="satuan"
                                        name="satuan" type="text" placeholder="Contoh: Lusin"
                                        value="{{ old('satuan', $satuan) }}">
                                    @error('satuan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="operator" class="form-label">Operator <span class="text-danger">*</span></label>
                                    <select class="form-select @error('operator') is-invalid @enderror"
                                        name="operator" id="operator">
                                        <option value="">-- Pilih Operator --</option>
                                        <option value="*" {{ old('operator', $operator) == '*' ? 'selected' : '' }}>Kali</option>
                                        <option value="/" {{ old('operator', $operator) == '/' ? 'selected' : '' }}>Bagi</option>
                                    </select>
                                    @error('operator')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="konversi" class="form-label">Konversi <span class="text-danger">*</span></label>
                                    <input class="form-control @error('konversi') is-invalid @enderror" id="konversi"
                                        name="konversi" type="number" placeholder="Contoh: 12"
                                        value="{{ old('konversi', $konversi) }}">
                                    @error('konversi')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mt-2">
                            <button type="submit" class="btn btn-success">
                                <i class="mdi mdi-content-save me-1"></i> Simpan
                            </button>
                            <a class="btn btn-light" href="{{ url('/item/detail/' . $id_item) }}" role="button">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

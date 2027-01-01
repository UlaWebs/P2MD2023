<x-app-layout>
    @section('title')
        {{ $title }}
    @endsection

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex flex-row align-items-center justify-content-between">
                    <h4 class="header-title mb-0">Ubah Detail Data</h4>
                    <a href="{{ url('/pemesanan/detail/' . $id_pemesanan_header) }}" class="btn btn-light btn-sm">
                        <i class="mdi mdi-arrow-left me-1"></i> Kembali
                    </a>
                </div>
                <div class="card-body">
                    <form action="{{ route('pemesanan.updatedetail') }}" method="post">
                        @csrf
                        <input type="hidden" name="id_pemesanan_detail" id="id_pemesanan_detail"
                            value="{{ $id_pemesanan_detail }}">
                        <input type="hidden" name="id_pemesanan_header" id="id_pemesanan_header"
                            value="{{ $id_pemesanan_header }}">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="id_item" class="form-label">Item <span class="text-danger">*</span></label>
                                    <select class="form-select @error('id_item') is-invalid @enderror" name="id_item"
                                        id="id_item">
                                        <option value="">-- Pilih Nama Item--</option>
                                        @foreach ($data_item as $p)
                                            <option value="{{ $p->id_item }}"
                                                {{ $p->id_item == old('id_item', $id_item) ? 'selected' : '' }}>
                                                {{ $p->jenis_item }} - {{ $p->nama_item }}</option>
                                        @endforeach
                                    </select>
                                    @error('id_item')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="kuantitas" class="form-label">Kuantitas <span class="text-danger">*</span></label>
                                    <input class="form-control @error('kuantitas') is-invalid @enderror" id="kuantitas"
                                        name="kuantitas" type="text" value="{{ old('kuantitas', $kuantitas) }}">
                                    @error('kuantitas')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="id_item_satuan" class="form-label">Satuan <span class="text-danger">*</span></label>
                                    <select class="form-select @error('id_item_satuan') is-invalid @enderror"
                                        name="id_item_satuan" id="id_item_satuan">
                                        @foreach ($data_satuan as $p)
                                            <option value="{{ $p->id_item_satuan }}"
                                                {{ $p->id_item_satuan == old('id_item_satuan', $id_item_satuan) ? 'selected' : '' }}>
                                                {{ $p->satuan }}</option>
                                        @endforeach
                                    </select>
                                    @error('id_item_satuan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="ppn" class="form-label">Termasuk PPN?</label>
                                    <select class="form-select" name="ppn" id="ppn">
                                        <option value="t">Ya</option>
                                        <option value="f">Tidak</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="harga_satuan" class="form-label">Harga Satuan <span class="text-danger">*</span></label>
                                    <input class="form-control @error('harga_satuan') is-invalid @enderror"
                                        id="harga_satuan" name="harga_satuan" type="text"
                                        value="{{ old('harga_satuan', $harga_satuan) }}">
                                    @error('harga_satuan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mt-2">
                            <button type="submit" class="btn btn-success">
                                <i class="mdi mdi-content-save me-1"></i> Simpan
                            </button>
                            <a class="btn btn-light" href="{{ url('/pemesanan/detail/' . $id_pemesanan_header) }}"
                                role="button">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            $("#id_item").change(function() {
                var id_item = $(this).val();
                var sel_satuan = $("#id_item_satuan");
                var url = '{{ route('item.getsatuan', ':id') }}';
                url = url.replace(':id', id_item)
                $.ajax({
                    url: url,
                    type: "get",
                    dataType: "json",
                    success: function(result) {
                        sel_satuan.empty();
                        $.each(result, function(key, value) {
                            sel_satuan.append('<option value = "' + value.id_item_satuan + '">' +
                                value.satuan + '</option>');
                        });
                    }
                });
            });
        </script>
    @endpush
</x-app-layout>

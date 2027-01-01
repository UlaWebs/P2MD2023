<x-app-layout>
    @section('title')
        {{ $title ?? 'Pelepasan Aset' }} (Edit)
    @endsection

    @php
        $kategoriAktif = old('kategori_pelepasan', $kategori_pelepasan);
    @endphp

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex flex-row align-items-center justify-content-between">
                    <h4 class="header-title mb-0">Edit Data Pelepasan Aset</h4>
                    <a href="{{ route('pelepasanaset') }}" class="btn btn-light btn-sm">
                        <i class="mdi mdi-arrow-left me-1"></i> Kembali
                    </a>
                </div>
                <div class="card-body">
                    <form action="{{ route('pelepasanaset.update') }}" method="post">
                        @csrf
                        <input type="hidden" name="id_pelepasan_aset" id="id_pelepasan_aset"
                            value="{{ $id_pelepasan_aset }}">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="tgl_pelepasan_aset" class="form-label">Tanggal Pelepasan Aset <span class="text-danger">*</span></label>
                                    <input class="form-control @error('tgl_pelepasan_aset') is-invalid @enderror"
                                        id="tgl_pelepasan_aset" name="tgl_pelepasan_aset" type="date"
                                        value="{{ old('tgl_pelepasan_aset', $tgl_pelepasan_aset) }}">
                                    @error('tgl_pelepasan_aset')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="kategori_pelepasan" class="form-label">Tipe Pelepasan <span class="text-danger">*</span></label>
                                    <select class="form-select @error('kategori_pelepasan') is-invalid @enderror"
                                        name="kategori_pelepasan" id="kategori_pelepasan">
                                        <option value="">-- Pilih Tipe--</option>
                                        <option value="Penjualan" {{ $kategoriAktif == 'Penjualan' ? 'selected' : '' }}>Penjualan</option>
                                        <option value="Pemusnahan" {{ $kategoriAktif == 'Pemusnahan' ? 'selected' : '' }}>Pemusnahan</option>
                                    </select>
                                    @error('kategori_pelepasan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Inventaris</label>
                                    <input type="text" class="form-control"
                                        value="{{ $nama_aset }} ({{ $kode_inventaris }})" readonly>
                                </div>
                            </div>
                        </div>

                        {{-- Kas & nominal hanya untuk tipe Penjualan --}}
                        <div class="row" id="per"
                            style="display: {{ $kategoriAktif == 'Penjualan' ? 'flex' : 'none' }};">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="id_kas" class="form-label">Nama Kas</label>
                                    <select class="form-select @error('id_kas') is-invalid @enderror" name="id_kas"
                                        id="id_kas">
                                        <option value="">-- Pilih Nama Kas--</option>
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
                                    <label for="nominal_pelepasan" class="form-label">Nominal Pelepasan</label>
                                    <input class="form-control @error('nominal_pelepasan') is-invalid @enderror"
                                        id="nominal_pelepasan" name="nominal_pelepasan" type="text"
                                        value="{{ old('nominal_pelepasan', $nominal_pelepasan) }}">
                                    @error('nominal_pelepasan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mt-2">
                            <button type="submit" class="btn btn-success">
                                <i class="mdi mdi-content-save me-1"></i> Simpan
                            </button>
                            <a class="btn btn-light" href="{{ url('/pelepasanaset') }}" role="button">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            $('#kategori_pelepasan').change(function() {
                $('#per').css('display', $(this).val() == 'Penjualan' ? 'flex' : 'none');
            });
        </script>
    @endpush
</x-app-layout>

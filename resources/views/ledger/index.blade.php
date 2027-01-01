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
                    <form action="{{ route('ledger.show') }}" method="get">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="tgl1" class="form-label">Dari Tanggal <span class="text-danger">*</span></label>
                                    <input class="form-control @error('tgl1') is-invalid @enderror" id="tgl1"
                                        name="tgl1" type="date" value="{{ old('tgl1') }}">
                                    @error('tgl1')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="tgl2" class="form-label">Sampai Tanggal <span class="text-danger">*</span></label>
                                    <input class="form-control @error('tgl2') is-invalid @enderror" id="tgl2"
                                        name="tgl2" type="date" value="{{ old('tgl2') }}">
                                    @error('tgl2')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="mb-3">
                                    <label for="id_akun" class="form-label">Akun <span class="text-danger">*</span></label>
                                    <select class="form-select @error('id_akun') is-invalid @enderror" id="id_akun" name="id_akun">
                                        <option value="">-- Pilih Akun --</option>
                                        @foreach ($akun_list as $akun)
                                            <option value="{{ $akun->id_akun }}" {{ old('id_akun') == $akun->id_akun ? 'selected' : '' }}>
                                                {{ $akun->kode_akun }} - {{ $akun->nama_akun }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('id_akun')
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

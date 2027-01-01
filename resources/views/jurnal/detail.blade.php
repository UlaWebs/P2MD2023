<x-app-layout>
    @section('title')
        {{ $title }}
    @endsection

    {{-- Info header jurnal --}}
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex flex-row align-items-center justify-content-between">
                    <h4 class="header-title mb-0">Data {{ $title }}</h4>
                    <a href="{{ url('/jurnal') }}" class="btn btn-light btn-sm">
                        <i class="mdi mdi-arrow-left me-1"></i> Kembali
                    </a>
                </div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-sm-3">No Jurnal</dt>
                        <dd class="col-sm-9">{{ $no_jurnal }}</dd>
                        <dt class="col-sm-3">Tanggal Jurnal</dt>
                        <dd class="col-sm-9">{{ $tgl_jurnal }}</dd>
                        <dt class="col-sm-3">Keterangan</dt>
                        <dd class="col-sm-9">{{ $keterangan }}</dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>

    {{-- Form tambah baris jurnal --}}
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="header-title mb-0">Tambah Baris Jurnal</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('jurnal.storedetail') }}" method="post">
                        @csrf
                        <input type="hidden" name="id_jurnal_header" id="id_jurnal_header"
                            value="{{ $id_jurnal_header }}">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="id_akun" class="form-label">Akun <span class="text-danger">*</span></label>
                                    <select class="form-select @error('id_akun') is-invalid @enderror" name="id_akun"
                                        id="id_akun">
                                        <option value="">-- Pilih Nama Akun--</option>
                                        @foreach ($data_akun as $p)
                                            <option value="{{ $p->id_akun }}"
                                                {{ old('id_akun') == $p->id_akun ? 'selected' : '' }}>
                                                {{ $p->nama_akun }}</option>
                                        @endforeach
                                    </select>
                                    @error('id_akun')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label for="nominal" class="form-label">Nominal <span class="text-danger">*</span></label>
                                    <input class="form-control @error('nominal') is-invalid @enderror" id="nominal"
                                        name="nominal" type="number" placeholder="Contoh: 100000"
                                        value="{{ old('nominal') }}">
                                    @error('nominal')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label for="dk" class="form-label">Debet/Kredit <span class="text-danger">*</span></label>
                                    <select class="form-select @error('dk') is-invalid @enderror" name="dk" id="dk">
                                        <option value="D" {{ old('dk') == 'D' ? 'selected' : '' }}>Debet</option>
                                        <option value="K" {{ old('dk') == 'K' ? 'selected' : '' }}>Kredit</option>
                                    </select>
                                    @error('dk')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="mt-1">
                            <button type="submit" class="btn btn-success">
                                <i class="mdi mdi-content-save me-1"></i> Simpan
                            </button>
                            <a class="btn btn-light" href="{{ url('/jurnal') }}" role="button">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- Daftar baris jurnal --}}
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover table-centered mb-0" id="dataTable"
                            width="100%">
                            <thead class="table-light">
                                <tr>
                                    <th>Kode Akun</th>
                                    <th>Nama Akun</th>
                                    <th class="text-end">Debet</th>
                                    <th class="text-end">Kredit</th>
                                    <th class="text-center" style="width: 90px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($data as $row)
                                    <tr>
                                        <td>{{ $row->kode_akun }}</td>
                                        <td>{{ $row->nama_akun }}</td>
                                        <td class="text-end">{{ number_format($row->debet, 2, ',', '.') }}</td>
                                        <td class="text-end">{{ number_format($row->kredit, 2, ',', '.') }}</td>
                                        <td class="text-center">
                                            <a onclick="deleteConfirm(this); return false;" href="#"
                                                data-id="{{ $row->id_jurnal_detail }}" class="btn btn-sm btn-danger"
                                                title="Hapus">
                                                <i class="mdi mdi-trash-can-outline"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot class="table-light">
                                <tr>
                                    <th colspan="2" class="text-end">Total</th>
                                    <th class="text-end">{{ number_format(collect($data)->sum('debet'), 2, ',', '.') }}</th>
                                    <th class="text-end">{{ number_format(collect($data)->sum('kredit'), 2, ',', '.') }}</th>
                                    <th></th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('layouts.partials.delete-modal')

    @push('scripts')
        @include('layouts.partials.delete-script', ['destroyBase' => url('jurnal/destroydetail')])
    @endpush
</x-app-layout>

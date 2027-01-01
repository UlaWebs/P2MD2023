<x-app-layout>
    @section('title')
        {{ $title }}
    @endsection

    @push('styles')
        @include('layouts.partials.datatables-styles')
    @endpush

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex flex-row align-items-center justify-content-between">
                    <h4 class="header-title mb-0">Data {{ $title }}</h4>
                    <a href="{{ url('/item') }}" class="btn btn-light btn-sm">
                        <i class="mdi mdi-arrow-left me-1"></i> Kembali
                    </a>
                </div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-sm-3">Nama Item</dt>
                        <dd class="col-sm-9">{{ $nama_item }}</dd>
                        <dt class="col-sm-3">Satuan Default</dt>
                        <dd class="col-sm-9">{{ $satuan }}</dd>
                        <dt class="col-sm-3">Jenis Item</dt>
                        <dd class="col-sm-9">{{ $jenis_item }}</dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="header-title mb-0">Tambah Satuan Turunan</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('item.storedetail') }}" method="post">
                        @csrf
                        <input type="hidden" name="id_item" id="id_item" value="{{ $id_item }}">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="satuan" class="form-label">Satuan <span class="text-danger">*</span></label>
                                    <input class="form-control @error('satuan') is-invalid @enderror" id="satuan"
                                        name="satuan" type="text" placeholder="Contoh: Lusin"
                                        value="{{ old('satuan') }}">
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
                                        <option value="*" {{ old('operator') == '*' ? 'selected' : '' }}>Kali</option>
                                        <option value="/" {{ old('operator') == '/' ? 'selected' : '' }}>Bagi</option>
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
                                        value="{{ old('konversi') }}">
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
                            <a class="btn btn-light" href="{{ url('/item') }}" role="button">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover table-centered dt-responsive nowrap mb-0"
                            id="responsive-datatable" width="100%">
                            <thead class="table-light">
                                <tr>
                                    <th>Satuan</th>
                                    <th>Operator</th>
                                    <th>Konversi</th>
                                    <th class="text-center" style="width: 120px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($data as $row)
                                    <tr>
                                        <td>{{ $row->satuan }}</td>
                                        <td>{{ $row->operator }}</td>
                                        <td>{{ $row->konversi }}</td>
                                        <td class="text-center">
                                            <div class="d-flex justify-content-center gap-1 flex-nowrap">
                                                <a href="{{ route('item.editdetail', $row->id_item_satuan) }}"
                                                    class="btn btn-sm btn-success" title="Ubah">
                                                    <i class="mdi mdi-pencil"></i>
                                                </a>
                                                <a onclick="deleteConfirm(this); return false;" href="#"
                                                    data-id="{{ $row->id_item_satuan }}" class="btn btn-sm btn-danger"
                                                    title="Hapus">
                                                    <i class="mdi mdi-trash-can-outline"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('layouts.partials.delete-modal')

    @push('scripts')
        @include('layouts.partials.datatables-scripts')
        <script>
            $(document).ready(function() {
                $('#responsive-datatable').DataTable({
                    responsive: true
                });
            });
        </script>
        @include('layouts.partials.delete-script', ['destroyBase' => url('item/destroydetail')])
    @endpush
</x-app-layout>

<x-app-layout>
    @section('title')
        {{ $title }}
    @endsection

    {{-- Info header pemesanan --}}
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex flex-row align-items-center justify-content-between">
                    <h4 class="header-title mb-0">Data {{ $title }}</h4>
                    <a href="{{ route('pemesanan') }}" class="btn btn-light btn-sm">
                        <i class="mdi mdi-arrow-left me-1"></i> Kembali
                    </a>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <dl class="row mb-0">
                                <dt class="col-sm-5">No Pemesanan</dt>
                                <dd class="col-sm-7">{{ $no_pemesanan }}</dd>
                                <dt class="col-sm-5">Tanggal Pemesanan</dt>
                                <dd class="col-sm-7">{{ $tgl_pemesanan }}</dd>
                                <dt class="col-sm-5">Keterangan</dt>
                                <dd class="col-sm-7">{{ $keterangan }}</dd>
                            </dl>
                        </div>
                        <div class="col-md-6">
                            <dl class="row mb-0">
                                <dt class="col-sm-5">Nama Supplier</dt>
                                <dd class="col-sm-7">{{ $nama_supplier }}</dd>
                                <dt class="col-sm-5">Status</dt>
                                <dd class="col-sm-7"><span class="badge bg-secondary">{{ $status }}</span></dd>
                                <dt class="col-sm-5">Nama Kas</dt>
                                <dd class="col-sm-7">{{ $nama_kas }}</dd>
                                <dt class="col-sm-5">Nominal Uang Muka</dt>
                                <dd class="col-sm-7">@currency($nominal_uang_muka)</dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Form tambah barang --}}
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="header-title mb-0">Tambah Barang</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('pemesanan.storedetail') }}" method="post">
                        @csrf
                        <input type="hidden" name="id_pemesanan_header" id="id_pemesanan_header"
                            value="{{ $id_pemesanan_header }}">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="id_item" class="form-label">Nama Barang <span class="text-danger">*</span></label>
                                    <select class="form-select @error('id_item') is-invalid @enderror" name="id_item"
                                        id="id_item">
                                        <option value="">-- Pilih Nama Barang--</option>
                                        @foreach ($data_item as $p)
                                            <option value="{{ $p->id_item }}">{{ $p->jenis_item }} - {{ $p->nama_item }}</option>
                                        @endforeach
                                    </select>
                                    @error('id_item')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="mb-3">
                                    <label for="kuantitas" class="form-label">Kuantitas <span class="text-danger">*</span></label>
                                    <input class="form-control @error('kuantitas') is-invalid @enderror" id="kuantitas"
                                        name="kuantitas" type="text" placeholder="Contoh: 2"
                                        value="{{ old('kuantitas') }}">
                                    @error('kuantitas')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="mb-3">
                                    <label for="id_item_satuan" class="form-label">Satuan <span class="text-danger">*</span></label>
                                    <select class="form-select @error('id_item_satuan') is-invalid @enderror"
                                        name="id_item_satuan" id="id_item_satuan">
                                        {{-- diisi via AJAX saat barang dipilih --}}
                                    </select>
                                    @error('id_item_satuan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="mb-3">
                                    <label for="ppn" class="form-label">Termasuk PPN?</label>
                                    <select class="form-select" name="ppn" id="ppn">
                                        <option value="t">Ya</option>
                                        <option value="f">Tidak</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="mb-3">
                                    <label for="harga_satuan" class="form-label">Harga Satuan <span class="text-danger">*</span></label>
                                    <input class="form-control @error('harga_satuan') is-invalid @enderror"
                                        id="harga_satuan" name="harga_satuan" type="text" placeholder="Contoh: 20000"
                                        value="{{ old('harga_satuan') }}">
                                    @error('harga_satuan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="mt-1">
                            <button type="submit" class="btn btn-success">
                                <i class="mdi mdi-content-save me-1"></i> Simpan
                            </button>
                            <a class="btn btn-light" href="{{ url('/pemesanan') }}" role="button">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- Daftar barang --}}
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover table-centered mb-0" id="dataTable"
                            width="100%">
                            <thead class="table-light text-center">
                                <tr>
                                    <th>Nama Barang</th>
                                    <th>Kuantitas Barang</th>
                                    <th>Satuan</th>
                                    <th>Harga Dasar</th>
                                    <th>PPN</th>
                                    <th>Harga Satuan</th>
                                    <th>Total</th>
                                    <th style="width: 120px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $total = 0;
                                @endphp
                                @foreach ($data as $row)
                                    <tr>
                                        <td>{{ $row->nama_item }}</td>
                                        <td class="text-center">{{ $row->kuantitas }}</td>
                                        <td class="text-center">{{ $row->satuan }}</td>
                                        <td align="right">@currency($row->base_price)</td>
                                        <td align="right">@currency($row->ppn)</td>
                                        <td align="right">@currency($row->base_price + $row->ppn)</td>
                                        <td align="right">@currency(($row->base_price + $row->ppn) * $row->kuantitas)</td>
                                        <td class="text-center">
                                            <div class="d-flex justify-content-center gap-1 flex-nowrap">
                                                <a href="{{ route('pemesanan.editdetail', $row->id_pemesanan_detail) }}"
                                                    class="btn btn-sm btn-success" title="Ubah">
                                                    <i class="mdi mdi-pencil"></i>
                                                </a>
                                                <a onclick="deleteConfirm(this); return false;" href="#"
                                                    data-id="{{ $row->id_pemesanan_detail }}"
                                                    class="btn btn-sm btn-danger" title="Hapus">
                                                    <i class="mdi mdi-trash-can-outline"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                    @php
                                        $total = $total + ($row->base_price + $row->ppn) * $row->kuantitas;
                                    @endphp
                                @endforeach
                            </tbody>
                            <tfoot class="table-light">
                                <tr>
                                    <th colspan="6" class="text-end">Total Pemesanan</th>
                                    <th class="text-end">@currency($total)</th>
                                    <th></th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    {{-- Ubah uang muka (dulu berada di dalam <tfoot>, tidak valid HTML) --}}
                    <form action="{{ route('pemesanan.updateuangmuka') }}" method="post"
                        class="row g-2 align-items-end justify-content-end mt-3">
                        @csrf
                        <input type="hidden" name="id2" id="id2" value="{{ $id_pemesanan_header }}">
                        <div class="col-auto">
                            <label for="nominal_uang_muka" class="form-label mb-1">Uang Muka</label>
                            <input type="text" class="form-control" name="nominal_uang_muka" id="nominal_uang_muka"
                                value="{{ $nominal_uang_muka }}">
                        </div>
                        <div class="col-auto">
                            <button type="submit" class="btn btn-primary">
                                <i class="mdi mdi-content-save me-1"></i> Simpan Uang Muka
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @include('layouts.partials.delete-modal')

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
        @include('layouts.partials.delete-script', ['destroyBase' => url('pemesanan/destroydetail')])
    @endpush
</x-app-layout>

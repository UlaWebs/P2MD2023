<x-app-layout>
    @section('title')
        {{ $title }}
    @endsection

    {{-- Info header transaksi --}}
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex flex-row align-items-center justify-content-between">
                    <h4 class="header-title mb-0">Data {{ $title }}</h4>
                    <a href="{{ route('pembeliantunai') }}" class="btn btn-light btn-sm">
                        <i class="mdi mdi-arrow-left me-1"></i> Kembali
                    </a>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <dl class="row mb-0">
                                <dt class="col-sm-5">No Pembelian Tunai</dt>
                                <dd class="col-sm-7">{{ $no_pembelian_tunai }}</dd>
                                <dt class="col-sm-5">Tanggal Pembelian</dt>
                                <dd class="col-sm-7">{{ $tanggal_pembelian_tunai }}</dd>
                                <dt class="col-sm-5">Keterangan</dt>
                                <dd class="col-sm-7">{{ $keterangan }}</dd>
                            </dl>
                        </div>
                        <div class="col-md-6">
                            <dl class="row mb-0">
                                <dt class="col-sm-5">Nama Supplier</dt>
                                <dd class="col-sm-7">{{ $nama_supplier }}</dd>
                                <dt class="col-sm-5">Nama Kas</dt>
                                <dd class="col-sm-7">{{ $nama_kas }}</dd>
                                <dt class="col-sm-5">No Faktur Pembelian</dt>
                                <dd class="col-sm-7">{{ $no_faktur_pembelian_tunai }}</dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Form tambah detail item --}}
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="header-title mb-0">Tambah Item</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('pembeliantunai.storedetail') }}" method="post">
                        @csrf
                        <input type="hidden" name="id_pembelian_tunai_header" id="id_pembelian_tunai_header"
                            value="{{ $id_pembelian_tunai_header }}">
                        <input type="hidden" name="no_pembelian_tunai" id="no_pembelian_tunai"
                            value="{{ $no_pembelian_tunai }}">
                        <input type="hidden" name="tanggal_pembelian_tunai" id="tanggal_pembelian_tunai"
                            value="{{ $tanggal_pembelian_tunai }}">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="id_item" class="form-label">Item <span class="text-danger">*</span></label>
                                    <select class="form-select @error('id_item') is-invalid @enderror" name="id_item"
                                        id="id_item">
                                        <option value="">-- Pilih Nama Item--</option>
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
                                        name="kuantitas" type="text" placeholder="Contoh: 10"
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
                                        {{-- diisi via AJAX saat item dipilih --}}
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
                                        id="harga_satuan" name="harga_satuan" type="text" placeholder="Contoh: 10000"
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
                            <a class="btn btn-light" href="{{ url('/pembeliantunai') }}" role="button">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- Daftar detail item --}}
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover table-centered mb-0" id="dataTable"
                            width="100%" cellspacing="0">
                            <thead class="table-light text-center">
                                <tr>
                                    <th>Nama Item</th>
                                    <th>Kuantitas</th>
                                    <th>Satuan</th>
                                    <th>Harga Dasar</th>
                                    <th>PPN</th>
                                    <th>Harga Satuan</th>
                                    <th>Total</th>
                                    <th style="width: 90px;">Aksi</th>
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
                                            <a onclick="deleteConfirm(this); return false;" href="#"
                                                data-id="{{ $row->id_pembelian_tunai_detail }}"
                                                class="btn btn-sm btn-danger" title="Hapus">
                                                <i class="mdi mdi-trash-can-outline"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    @php
                                        $total = $total + ($row->base_price + $row->ppn) * $row->kuantitas;
                                    @endphp
                                @endforeach
                            </tbody>
                            <tfoot class="table-light">
                                <tr>
                                    <th colspan="6" class="text-end">Total Pembelian</th>
                                    <th class="text-end">@currency($total)</th>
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
        @include('layouts.partials.delete-script', ['destroyBase' => url('pembeliantunai/destroydetail')])
    @endpush
</x-app-layout>

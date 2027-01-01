<x-app-layout>
    @section('title')
        {{ $title }}
    @endsection

    {{-- Info header penerimaan --}}
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex flex-row align-items-center justify-content-between">
                    <h4 class="header-title mb-0">Data {{ $title }}</h4>
                    <div class="d-flex gap-1">
                        @if ($status_pemesanan == 'Pending')
                            <a class="btn btn-success btn-sm"
                                href="{{ route('pemesanan.updatestatus', [$id_pemesanan_header, $id_penerimaan_header]) }}">
                                <i class="mdi mdi-check-all me-1"></i> Selesaikan Pemesanan
                            </a>
                        @endif
                        <a href="{{ route('penerimaan') }}" class="btn btn-light btn-sm">
                            <i class="mdi mdi-arrow-left me-1"></i> Kembali
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <dl class="row mb-0">
                                <dt class="col-sm-5">No Penerimaan</dt>
                                <dd class="col-sm-7">{{ $no_penerimaan }}</dd>
                                <dt class="col-sm-5">Tanggal Penerimaan</dt>
                                <dd class="col-sm-7">{{ $tgl_penerimaan }}</dd>
                                <dt class="col-sm-5">Keterangan</dt>
                                <dd class="col-sm-7">{{ $keterangan }}</dd>
                            </dl>
                        </div>
                        <div class="col-md-6">
                            <dl class="row mb-0">
                                <dt class="col-sm-5">No Pemesanan</dt>
                                <dd class="col-sm-7">{{ $no_pemesanan }}</dd>
                                <dt class="col-sm-5">Nama Supplier</dt>
                                <dd class="col-sm-7">{{ $nama_supplier }}</dd>
                                <dt class="col-sm-5">Status Pemesanan</dt>
                                <dd class="col-sm-7">
                                    <span class="badge {{ $status_pemesanan == 'Pending' ? 'bg-warning' : 'bg-success' }}">{{ $status_pemesanan }}</span>
                                </dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Rincian pemesanan (PO) sebagai acuan --}}
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="header-title mb-0">Rincian Pemesanan</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover table-centered mb-0" id="table-po" width="100%">
                            <thead class="table-light text-center">
                                <tr>
                                    <th>Nama Item</th>
                                    <th>Kuantitas</th>
                                    <th>Satuan</th>
                                    <th>Harga Dasar</th>
                                    <th>PPN</th>
                                    <th>Harga Satuan</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($data_detail_po as $row)
                                    <tr>
                                        <td>{{ $row->nama_item }}</td>
                                        <td class="text-center">{{ $row->kuantitas }}</td>
                                        <td class="text-center">{{ $row->satuan }}</td>
                                        <td align="right">@currency($row->base_price)</td>
                                        <td align="right">@currency($row->ppn)</td>
                                        <td align="right">@currency($row->base_price + $row->ppn)</td>
                                        <td align="right">@currency(($row->base_price + $row->ppn) * $row->kuantitas)</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Form penerimaan item --}}
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="header-title mb-0">Terima Item</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('penerimaan.storedetail') }}" method="post">
                        @csrf
                        <input type="hidden" name="id_penerimaan_header" id="id_penerimaan_header"
                            value="{{ $id_penerimaan_header }}">
                        <input type="hidden" name="no_penerimaan" id="no_penerimaan" value="{{ $no_penerimaan }}">
                        <input type="hidden" name="id_pemesanan_header" id="id_pemesanan_header"
                            value="{{ $id_pemesanan_header }}">
                        <input type="hidden" name="tgl_penerimaan" id="tgl_penerimaan" value="{{ $tgl_penerimaan }}">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="id_item" class="form-label">Item <span class="text-danger">*</span></label>
                                    <select class="form-select @error('id_item') is-invalid @enderror" name="id_item"
                                        id="id_item">
                                        <option value="">-- Pilih Nama Item--</option>
                                        @foreach ($data_detail_po as $p)
                                            <option value="{{ $p->id_item }}">{{ $p->nama_item }}</option>
                                        @endforeach
                                    </select>
                                    @error('id_item')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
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
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label for="harga_satuan" class="form-label">Harga Satuan</label>
                                    <input class="form-control" id="harga_satuan" name="harga_satuan"
                                        readonly="readonly" type="text" placeholder="Terisi otomatis"
                                        value="{{ old('harga_satuan') }}">
                                </div>
                            </div>
                        </div>
                        <div class="mt-1">
                            <button type="submit" class="btn btn-success">
                                <i class="mdi mdi-content-save me-1"></i> Simpan
                            </button>
                            <a class="btn btn-light" href="{{ url('/penerimaan') }}" role="button">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- Item yang sudah diterima --}}
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="header-title mb-0">Item Diterima</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover table-centered mb-0" id="table-terima"
                            width="100%">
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
                                                data-id="{{ $row->id_penerimaan_detail }}"
                                                class="btn btn-sm btn-danger" title="Hapus">
                                                <i class="mdi mdi-trash-can-outline"></i>
                                            </a>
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
        <script>
            $("#id_item").change(function() {
                var id_item = $(this).val();
                var id_pemesanan_header = $("#id_pemesanan_header").val();
                var sel_satuan = $("#id_item_satuan");
                var harga_satuan = $("#harga_satuan");
                var url = '{{ route('pemesanan.getdetailbyitem', [':id1', ':id2']) }}';
                url = url.replace(':id1', id_pemesanan_header);
                url = url.replace(':id2', id_item);
                $.ajax({
                    url: url,
                    type: "get",
                    dataType: "json",
                    success: function(result) {
                        sel_satuan.empty();
                        harga_satuan.val('');
                        $.each(result, function(key, value) {
                            sel_satuan.append('<option value = "' + value.id_item_satuan + '">' +
                                value.satuan + '</option>');
                            var base_price = parseFloat(value.base_price);
                            var ppn = parseFloat(value.ppn);
                            harga_satuan.val(base_price + ppn);
                        });
                    }
                });
            });
        </script>
        @include('layouts.partials.delete-script', ['destroyBase' => url('penerimaan/destroydetail')])
    @endpush
</x-app-layout>

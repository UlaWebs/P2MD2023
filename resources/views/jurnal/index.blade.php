<x-app-layout>
    @section('title')
        {{ $title }}
    @endsection

    @push('styles')
        @include('layouts.partials.print-styles')
    @endpush

    <div class="report-toolbar d-flex justify-content-end gap-1 mb-3 d-print-none">
        <button type="button" class="btn btn-primary btn-sm" onclick="window.print()">
            <i class="mdi mdi-printer me-1"></i> Cetak / Simpan PDF
        </button>
    </div>

    @php
        $total_debet = 0;
        $total_kredit = 0;
    @endphp

    <div class="card">
        <div class="card-body">
            @include('layouts.partials.report-header', [
                'reportTitle' => $title,
                'periode' =>
                    \Carbon\Carbon::parse($minDate)->format('d M Y') .
                    ' - ' .
                    \Carbon\Carbon::parse($maxDate)->format('d M Y'),
            ])

            {{-- Tabel memakai rowspan per jurnal, sehingga tidak diinisialisasi DataTables --}}
            <div class="table-responsive">
                <table class="table table-sm table-bordered mb-0" width="100%">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 14%;">Tanggal Jurnal</th>
                            <th>Akun</th>
                            <th style="width: 10%;">Ref</th>
                            <th class="text-end" style="width: 17%;">Debit</th>
                            <th class="text-end" style="width: 17%;">Kredit</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($dataheader as $row)
                            @php
                                $first = true;
                            @endphp
                            @foreach ($datadetail as $row2)
                                @if ($row->id_jurnal_header == $row2->id_jurnal_header)
                                    <tr>
                                        @if ($first)
                                            <td class="align-top"
                                                rowspan="{{ $datadetail->where('id_jurnal_header', $row->id_jurnal_header)->count() }}">
                                                {{ $row->tgl_jurnal }}
                                            </td>
                                            @php
                                                $first = false;
                                            @endphp
                                        @endif
                                        {{-- Akun kredit menjorok, mengikuti konvensi penulisan jurnal --}}
                                        <td class="{{ $row2->kredit > 0 ? 'ps-4' : '' }}">{{ $row2->nama_akun }}</td>
                                        <td>{{ $row2->kode_akun }}</td>
                                        <td class="text-end">
                                            @if ($row2->debet > 0)
                                                {{ number_format($row2->debet, 2, ',', '.') }}
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td class="text-end">
                                            @if ($row2->kredit > 0)
                                                {{ number_format($row2->kredit, 2, ',', '.') }}
                                            @else
                                                -
                                            @endif
                                        </td>
                                    </tr>
                                    @php
                                        $total_debet = $total_debet + $row2->debet;
                                        $total_kredit = $total_kredit + $row2->kredit;
                                    @endphp
                                @endif
                            @endforeach
                        @endforeach
                    </tbody>
                    <tfoot class="table-light">
                        <tr>
                            <th colspan="3" class="text-end">Total</th>
                            <th class="text-end">{{ number_format($total_debet, 2, ',', '.') }}</th>
                            <th class="text-end">{{ number_format($total_kredit, 2, ',', '.') }}</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>

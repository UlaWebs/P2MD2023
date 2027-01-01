{{-- Baris akun laporan keuangan. Parameter: $rows (koleksi akun dgn is_group, nama_akun, saldo).
     Akun grup (is_group == 1) tampil tebal tanpa nilai; akun biasa menjorok dengan saldo. --}}
@foreach ($rows as $p)
    <tr>
        @if ($p->is_group == 1)
            <td colspan="2" class="fw-bold pt-2">{{ $p->nama_akun }}</td>
        @else
            <td class="report-indent">{{ $p->nama_akun }}</td>
            <td class="text-end">{{ number_format($p->saldo, 2, ',', '.') }}</td>
        @endif
    </tr>
@endforeach

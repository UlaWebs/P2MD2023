<?php

namespace Tests\Feature\Laporan;

use Tests\BusinessTestCase;
use Tests\Concerns\ReadsXlsxResponse;
use Tests\Concerns\SeedsMasterData;

/**
 * Safety-net Tier B — Ekspor Excel Kartu Stok (PersediaanController::excel).
 *
 * excel() membangun file .xlsx dengan PhpSpreadsheet lalu mengirimnya via
 * header() mentah + $writer->save('php://output'). Test TIDAK hanya memeriksa
 * status; ia menangkap byte mentah, MEMUAT ulang dengan PhpSpreadsheet
 * (memastikan tidak corrupt), lalu memverifikasi judul & header kolom.
 *
 * Tujuan khusus menjelang upgrade Laravel 10 -> 11: mendeteksi bila output
 * buffering / kompatibilitas PhpSpreadsheet membuat file terunduh tapi
 * kosong/rusak.
 */
class PersediaanExcelTest extends BusinessTestCase
{
    use SeedsMasterData;
    use ReadsXlsxResponse;

    public function test_excel_export_produces_valid_xlsx_with_expected_headers(): void
    {
        $user = $this->makeUser();
        $idItem = $this->makeItem($user->id, [
            'nama_item'  => 'Rotan Batang',
            'jenis_item' => 'Bahan Baku',
            'satuan'     => 'kg',
        ]);
        $this->makePersediaan($user->id, $idItem, ['kuantitas' => 100, 'harga_satuan' => 2500]);

        [$response, $bytes] = $this->captureEchoedResponse(
            fn () => $this->actingAs($user)->get('/persediaan/excel/'.$idItem)
        );
        $response->assertOk();

        $sheet = $this->loadXlsxBytes($bytes)->getActiveSheet();

        // Judul dan label tetap (tidak bergantung data).
        $this->assertSame('Kartu Stok', $sheet->getCell('B2')->getValue());
        $this->assertSame('Nama Barang :', $sheet->getCell('B4')->getValue());

        // Header kolom tabel (baris 9).
        $this->assertSame('Tanggal', $sheet->getCell('B9')->getValue());
        $this->assertSame('No. Faktur (Penjualan/Pembelian)', $sheet->getCell('C9')->getValue());
        $this->assertSame('Keterangan', $sheet->getCell('D9')->getValue());
        $this->assertSame('Stock Masuk', $sheet->getCell('E9')->getValue());
        $this->assertSame('Stock Keluar', $sheet->getCell('F9')->getValue());
        $this->assertSame('Stock Tersedia', $sheet->getCell('G9')->getValue());

        // Nilai item ikut tercetak di sel ringkasan.
        $this->assertSame('Rotan Batang', $sheet->getCell('C4')->getValue());
    }

    public function test_guest_cannot_export_persediaan(): void
    {
        $this->get('/persediaan/excel/1')->assertRedirect('/login');
    }
}

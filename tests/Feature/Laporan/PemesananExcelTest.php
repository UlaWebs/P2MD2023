<?php

namespace Tests\Feature\Laporan;

use Tests\BusinessTestCase;
use Tests\Concerns\ReadsXlsxResponse;
use Tests\Concerns\SeedsMasterData;

/**
 * Safety-net Tier B — Ekspor Excel Pemesanan (PemesananController::excel).
 *
 * Sama seperti PersediaanExcelTest: memuat ulang byte .xlsx dengan
 * PhpSpreadsheet untuk memastikan file valid, lalu memverifikasi label statis.
 */
class PemesananExcelTest extends BusinessTestCase
{
    use SeedsMasterData;
    use ReadsXlsxResponse;

    public function test_excel_export_produces_valid_xlsx(): void
    {
        $user = $this->makeUser();
        $idHeader = $this->makePemesananHeader($user->id);

        [$response, $bytes] = $this->captureEchoedResponse(
            fn () => $this->actingAs($user)->get('/pemesanan/excel/'.$idHeader)
        );
        $response->assertOk();

        $sheet = $this->loadXlsxBytes($bytes)->getActiveSheet();

        // Label statis yang ditulis controller.
        $this->assertSame('Kartu Stok', $sheet->getCell('D7')->getValue());
        $this->assertSame('Kepada :', $sheet->getCell('A9')->getValue());
        $this->assertSame('Alamat :', $sheet->getCell('A10')->getValue());
        $this->assertSame('No. PO :', $sheet->getCell('G9')->getValue());
        $this->assertSame('Barang yang dipesan :', $sheet->getCell('B13')->getValue());
    }

    public function test_guest_cannot_export_pemesanan(): void
    {
        $this->get('/pemesanan/excel/1')->assertRedirect('/login');
    }
}

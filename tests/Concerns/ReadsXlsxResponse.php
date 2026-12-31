<?php

namespace Tests\Concerns;

use Illuminate\Testing\TestResponse;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;

/**
 * Helper membaca respons unduhan .xlsx pada test.
 *
 * Controller ekspor (PersediaanController::excel, PemesananController::excel)
 * menulis file memakai header() PHP mentah + $writer->save('php://output'),
 * BUKAN response()->download(). Pola ini rawan terhadap perubahan output
 * buffering antar versi Laravel/PHP, jadi test menangkap byte mentah output
 * lalu MEMUAT ulang dengan PhpSpreadsheet untuk memastikan file benar-benar
 * valid (tidak corrupt/kosong) dan isi selnya sesuai.
 */
trait ReadsXlsxResponse
{
    /**
     * Ambil byte mentah dari respons (mendukung streamed maupun biasa).
     */
    protected function rawResponseBytes(TestResponse $response): string
    {
        $content = $response->getContent();

        if ($content === false || $content === '') {
            // Fallback untuk StreamedResponse / output yang di-echo langsung.
            ob_start();
            $response->sendContent();
            $content = (string) ob_get_clean();
        }

        return $content;
    }

    /**
     * Muat byte .xlsx menjadi objek Spreadsheet. Gagal (assertion) bila corrupt.
     */
    protected function loadXlsxFromResponse(TestResponse $response): Spreadsheet
    {
        $bytes = $this->rawResponseBytes($response);

        $this->assertNotSame('', $bytes, 'Respons unduhan kosong (0 byte).');
        // Signature file .xlsx = arsip ZIP, diawali "PK\x03\x04".
        $this->assertStringStartsWith('PK', $bytes, 'Byte tidak berawalan signature ZIP/xlsx.');

        $tmp = tempnam(sys_get_temp_dir(), 'xlsx_').'.xlsx';
        file_put_contents($tmp, $bytes);

        try {
            $spreadsheet = IOFactory::load($tmp); // melempar bila file rusak
        } finally {
            @unlink($tmp);
        }

        return $spreadsheet;
    }
}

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
     * Jalankan request yang controllernya menulis file langsung ke php://output
     * (header() mentah + $writer->save('php://output')), sambil menangkap byte
     * yang tersembur itu melalui output buffering kita sendiri.
     *
     * $request adalah closure yang mengembalikan TestResponse, mis.
     *   fn () => $this->actingAs($user)->get('/persediaan/excel/'.$id)
     *
     * Mengembalikan array [TestResponse, string $bytes].
     */
    protected function captureEchoedResponse(\Closure $request): array
    {
        ob_start();
        try {
            /** @var TestResponse $response */
            $response = $request();
            // Response Laravel biasanya kosong untuk pola ini, tapi bila ada
            // konten di objek response, kirimkan juga agar ikut tertangkap.
            $inResponse = $response->getContent();
            if (is_string($inResponse) && $inResponse !== '') {
                echo $inResponse;
            }
        } finally {
            $echoed = (string) ob_get_clean();
        }

        return [$response, $echoed];
    }

    /**
     * Muat byte .xlsx menjadi objek Spreadsheet. Gagal (assertion) bila corrupt.
     */
    protected function loadXlsxBytes(string $bytes): Spreadsheet
    {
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

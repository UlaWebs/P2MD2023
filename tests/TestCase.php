<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    use CreatesApplication;

    protected function setUp(): void
    {
        parent::setUp();

        // Layout aplikasi memakai @vite(...) yang butuh public/build/manifest.json.
        // Di lingkungan test (dan CI) manifest itu belum tentu ada, sehingga render
        // view melempar ViteManifestNotFoundException -> HTTP 500. withoutVite()
        // menggantinya dengan stub sehingga view tetap bisa dirender tanpa menjalankan
        // "npm run build" lebih dulu. Ini tidak melemahkan assertion; hanya menetralkan
        // dependensi aset frontend yang di luar lingkup test backend.
        $this->withoutVite();
    }
}

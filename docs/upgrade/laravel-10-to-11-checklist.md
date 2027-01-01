# Checklist Upgrade Laravel 10 → 12 (P2MD2023)

Status: **Fase 3 — restrukturisasi selesai, menunggu `composer update` di lokal.**
Target branch upgrade: `upgrade/laravel-12`.

> Catatan keputusan (penting): semula direncanakan bertahap 10 → 11. Namun
> `composer audit` menunjukkan seluruh cabang Laravel 11 (hingga 11.57.2, rilis
> terakhir) tidak lagi menerima patch untuk puluhan advisory — termasuk
> CVE-2026-142650 (SQL Injection di PostgreSQL Query Grammar) yang relevan
> langsung dengan aplikasi ini (banyak DB::raw / query builder PostgreSQL).
> Patch hanya tersedia di Laravel 12.67.0+. Karena itu target diubah menjadi
> Laravel 12 (versi aman terbaru). Struktur skeleton L11 dan L12 identik, sehingga
> restrukturisasi bootstrap/app.php, bootstrap/providers.php, dan penghapusan
> Kernel/Handler yang sudah dibuat tetap berlaku tanpa perubahan.
> TIDAK ada blok ignore-advisory: membungkam CVE yang tak akan ter-patch di 11.x
> ditolak demi keamanan produksi.

Legenda: `[ ]` belum · `[~]` perlu keputusan · `[x]` selesai

---

## 1. Platform & constraint `composer.json`

- [x] `php` → `^8.2` (Laravel 11/12 minimum PHP 8.2; lokal 8.4.24).
- [x] `laravel/framework` → `^12.0` (audit mengarahkan ke versi aman ≥ 12.67.0).
- [x] `laravel/sanctum` → `^4.0`; `laravel/breeze` → `^2.3`; `collision` → `^8.6`;
      `phpunit` → `^11.5.50` (menutup CVE-2026-24765); `sail` → `^1.41`;
      `spatie/laravel-ignition` → `^2.9`.
- [ ] `laravel/framework` → `^11.0`.
- [ ] `laravel/sanctum` → `^4.0` (dari `^3.2`). **Breaking** — lihat §4.
- [ ] `laravel/breeze` → `^2.0` (dev-time scaffolding; dari `^1.24`).
- [ ] `laravel/tinker` → `^2.9` (biasanya aman).
- [ ] `laravel/sail` → `^1.26` (sudah kompatibel L11).
- [ ] `laravel/pint` → `^1.13` (aman).
- [ ] `nunomaduro/collision` → `^8.1` (dari `^7.0`). **Wajib naik untuk L11.**
- [ ] `phpunit/phpunit` → `^11.0` (dari `^10.1`). **Breaking** — lihat §5.
- [ ] `spatie/laravel-ignition` → `^2.4` (cek rilis kompatibel L11).
- [ ] `guzzlehttp/guzzle` `^7.2` → tetap (kompatibel).
- [ ] `fakerphp/faker`, `mockery/mockery` → tetap (aman).
- [ ] `phpoffice/phpspreadsheet` `^2.1` → tetap; verifikasi di 2 controller (Pemesanan, Persediaan).

## 2. Struktur aplikasi (perubahan terbesar)

- [ ] **Tulis ulang `bootstrap/app.php`** ke gaya `Application::configure(basePath: ...)->withRouting(...)->withMiddleware(...)->withExceptions(...)->create()`.
- [ ] **Buat `bootstrap/providers.php`** yang me-return array provider aplikasi (mis. `App\Providers\AppServiceProvider::class`).
- [ ] **Hapus `app/Http/Kernel.php`** — pindahkan isi ke `->withMiddleware()` (lihat §3).
- [ ] **Hapus `app/Console/Kernel.php`** — schedule pindah ke `routes/console.php` atau `->withSchedule()`. (Saat ini Kernel console kemungkinan kosong; verifikasi.)
- [ ] **Hapus `app/Exceptions/Handler.php`** — penanganan exception pindah ke `->withExceptions()`. (Saat ini Handler default; verifikasi tidak ada kustomisasi.)
- [ ] Hapus binding kernel/handler lama yang ada di `bootstrap/app.php` versi L10.

## 3. Middleware (dari `app/Http/Kernel.php` → `bootstrap/app.php`)

Mayoritas middleware di `Kernel.php` adalah bawaan L10 yang **sudah jadi default internal L11** — jangan dipindahkan jika tidak dikustomisasi. Yang perlu ditangani:

- [ ] Middleware global: `TrustProxies`, `HandleCors`, `PreventRequestsDuringMaintenance`, `ValidatePostSize`, `TrimStrings`, `ConvertEmptyStringsToNull` → sudah default L11. Hanya daftarkan ulang jika perilaku dikustomisasi.
- [ ] Group `web`: `EncryptCookies`, `AddQueuedCookiesToResponse`, `StartSession`, `ShareErrorsFromSession`, `VerifyCsrfToken`, `SubstituteBindings` → default L11.
- [ ] Group `api`: saat ini `ThrottleRequests:api` + `SubstituteBindings`; baris Sanctum `EnsureFrontendRequestsAreStateful` **ter-comment**. Putuskan apakah SPA stateful dipakai (§4).
- [ ] **Alias middleware** (`auth`, `guest`, `verified`, `signed`, `password.confirm`, dll.) → daftarkan via `->withMiddleware(fn ($m) => $m->alias([...]))` HANYA untuk alias yang menunjuk kelas kustom di `app/Http/Middleware/`:
  - [ ] `auth` → `App\Http\Middleware\Authenticate` (kustom; cek isinya).
  - [ ] `guest` → `App\Http\Middleware\RedirectIfAuthenticated` (kustom).
  - [ ] `signed` → `App\Http\Middleware\ValidateSignature` (kustom).
  - Alias lain menunjuk kelas framework → sudah default L11, tidak perlu didaftarkan.
- [ ] Review `app/Http/Middleware/*`: kelas yang hanya extend bawaan tanpa perubahan bisa dihapus; yang dikustomisasi dipertahankan & dialias ulang. **Jangan hapus tanpa membaca isi tiap file.**

## 4. Sanctum 3 → 4 (breaking)

- [ ] Publish/selaraskan migration `personal_access_tokens` versi 4 (kolom `expires_at`, dll.).
- [ ] Review `config/sanctum.php` terhadap stub v4 (opsi baru, perubahan default).
- [ ] `routes/api.php` memakai `auth:sanctum` pada `/user` — verifikasi tetap jalan.
- [ ] `app/Models/User.php` memakai `Laravel\Sanctum\HasApiTokens` — verifikasi trait tetap sama di v4.
- [ ] Jika SPA stateful dipakai, aktifkan kembali `EnsureFrontendRequestsAreStateful` di group `api`.

## 5. PHPUnit 10 → 11 (breaking)

- [ ] Perbarui `phpunit.xml` ke skema PHPUnit 11 (jalankan `vendor/bin/phpunit --migrate-configuration` setelah update).
- [ ] Ganti anotasi docblock (`/** @test */`, `@dataProvider`) ke atribut PHP 8 (`#[Test]`, `#[DataProvider]`) bila perlu — PHPUnit 11 men-deprecate anotasi. (Test Breeze saat ini pakai prefix `test_`, jadi aman.)
- [ ] `<source>` di `phpunit.xml` sudah gaya baru; verifikasi tidak ada `<coverage>` lama yang usang.
- [ ] Collision 8 + PHPUnit 11: pastikan `php artisan test` reporter jalan.

## 6. Konfigurasi & lmain-lain

- [ ] L11 menghapus banyak file `config/*` default (opsional, framework punya default). **Jangan hapus** config yang sudah ada kecuali ada alasan; cukup verifikasi key yang dipakai masih didukung.
- [ ] `config/cors.php` ada → L11 menggabungkan CORS ke framework; verifikasi masih terbaca.
- [ ] `RouteServiceProvider::HOME = '/dashboard'` dipakai di controller auth & `RegisteredUserController`. Jika `RouteServiceProvider` dihapus, pindahkan konstanta/redirect ke tempat lain **atau pertahankan provider**. **Keputusan dibutuhkan** (banyak file refer ke `RouteServiceProvider::HOME`).
- [ ] Rate limiter `api` (di `RouteServiceProvider::boot`) → pindahkan ke `AppServiceProvider::boot()` atau `->withRouting`. 
- [ ] `routes/auth.php`: route `logout` terdaftar dua kali (GET + POST, nama sama `logout`). Bukan breaking L11, tapi perbaiki/catat.

## 7. Database & testing (khusus proyek ini)

- [ ] **Blocker:** tidak ada `database/migrations`. Skema bisnis & stored function (`kode_pelanggan()`, dll.) dibuat manual di PostgreSQL.
- [ ] Tunggu `database/schema/pgsql-schema.sql` dari tim (schema dump) sebelum menulis test yang menyentuh tabel bisnis.
- [ ] Untuk tabel bawaan framework (users, password_reset_tokens, sessions), sediakan migration framework agar auth test bisa jalan di SQLite — lihat `database/migrations/0001_01_01_000000_create_users_table.php`. Tabel `personal_access_tokens` TIDAK dibuat manual: Sanctum sudah mendaftarkan migration-nya sendiri (menambah manual → error "already exists").
- [ ] `php artisan test` tahap awal hanya menargetkan suite yang tidak bergantung skema bisnis (auth).

## 8. Verifikasi pasca-upgrade (Fase 4) — SELESAI di upgrade/laravel-12

- [x] `composer update -W` tanpa `--ignore-platform-reqs`; audit bersih (0 advisory) pada Laravel 12.78.0.
- [x] `php artisan optimize:clear`.
- [x] `php artisan test` hijau penuh (112 test) di Laravel 12.
- [x] `php artisan about` → Laravel 12.78.0, PHP 8.4.24.
- [x] `npm run build` sukses; transaksi UI berjalan normal setelahnya.
- [x] `storage/logs/laravel.log` — error yang muncul hanya "Vite manifest not found" SEBELUM `npm run build`; hilang setelah build.

### Catatan penting (gejala yang membingungkan saat smoke test)

Error UI seperti "kas tidak ada id" / halaman form transaksi gagal render TERNYATA
adalah gejala turunan dari **Vite manifest belum di-build**, bukan bug kode. Semua
view memakai `@vite()` lewat layout; tanpa `public/build/manifest.json` Laravel
melempar ViteManifestNotFoundException (HTTP 500) saat render form, yang tampak
seperti masalah data. Solusi: SELALU jalankan `npm install && npm run build`
(atau `npm run dev`) sebagai bagian dari verifikasi/deploy SEBELUM menguji alur UI.
Safety-net backend (112 test) memakai withoutVite(), jadi tidak menangkap kelas
error ini — pengecekan manual di browser setelah build tetap wajib.

# Checklist Upgrade Laravel 10 → 11 (P2MD2023)

Status: **DRAFT (Fase 2 — belum ada baris versi yang diubah)**
Target branch upgrade: `upgrade/laravel-11` (dibuat di Fase 3, bukan sekarang).

Legenda: `[ ]` belum · `[~]` perlu keputusan · `[x]` selesai

---

## 1. Platform & constraint `composer.json`

- [ ] `php` → `^8.2` (Laravel 11 minimum PHP 8.2; sandbox punya 8.2/8.3/8.4).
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

## 8. Verifikasi pasca-upgrade (Fase 4, jangan sekarang)

- [ ] `composer update` tanpa `--ignore-platform-reqs`.
- [ ] `php artisan optimize:clear`.
- [ ] `php artisan test` hijau penuh.
- [ ] `php artisan route:list` tanpa error.
- [ ] `npm run build` sukses.
- [ ] `storage/logs/laravel.log` bersih dari error saat smoke test.

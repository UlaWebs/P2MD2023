# Sistem Informasi Akuntansi & Manufaktur UMKM Wonderful Rotan (P2MD 2023)

[![Laravel Version](https://img.shields.io/badge/Laravel-10.x-red.svg)](https://laravel.com)
[![PHP Version](https://img.shields.io/badge/PHP-%3E%3D8.1-blue.svg)](https://php.net)
[![Database](https://img.shields.io/badge/Database-PostgreSQL-336791.svg)](https://www.postgresql.org)
[![License](https://img.shields.io/badge/License-MIT-green.svg)](LICENSE)

---

## 📌 Gambaran Umum Aplikasi

**Sistem Informasi Akuntansi & Manufaktur Wonderful Rotan** adalah aplikasi web Enterprise Resource Planning (ERP) berskala terarah yang dikembangkan dalam rangka program **P2MD (Program Pemberdayaan Masyarakat Desa) Tahun 2023**. 

Aplikasi ini dirancang khusus untuk memfasilitasi dan mengotomatisasi tata kelola operasional bisnis, rantai pasok manufaktur, hingga pembukuan akuntansi standar pada UMKM industri kreatif kerajinan dan furnitur rotan (**UMKM Wonderful Rotan**).

Dengan sistem ini, seluruh aktivitas operasional—mulai dari pengadaan bahan baku, manajemen persediaan gudang, perencanaan produksi berbasis *Bill of Materials* (BOM), kalkulasi *Job Order Costing*, penjualan tunai maupun kredit, pengelolaan aset tetap dan depresiasi, hingga pencatatan jurnal akuntansi otomatis (*double-entry*) dan pelaporan keuangan (*Laba Rugi, Neraca, Arus Kas, Perubahan Modal*)—dapat dikelola secara terpusat, transparan, dan akurat.

---

## 🎯 Tujuan & Manfaat Utama

1. **Digitalisasi Proses Bisnis Manufaktur**: Menggantikan pencatatan manual berbasis kertas dengan alur kerja digital yang terintegrasi dari hulu (pembelian bahan baku) ke hilir (pengiriman produk jadi ke konsumen).
2. **Kalkulasi HPP yang Presisi**: Menghitung Harga Pokok Produksi (HPP) secara otomatis dengan merinci tiga elemen utama biaya manufaktur:
   - **Biaya Bahan Baku (BBB)**
   - **Biaya Tenaga Kerja Langsung (BTK)**
   - **Biaya Overhead Pabrik (BOP)**
3. **Pencatatan Akuntansi Otomatis (*Auto-Journaling*)**: Setiap transaksi operasional (pembelian, penjualan, pembayaran upah, perolehan aset, dan penyusutan) langsung memicu pembuatan jurnal umum yang seimbang (*balance*) tanpa perlu input akuntansi manual yang rentan kesalahan.
4. **Pengendalian Stok Real-Time**: Memantau mutasi persediaan bahan mentah, barang dalam proses (WIP), dan produk jadi secara akurat lengkap dengan riwayat pengambilan dan kartu persediaan.
5. **Visibilitas Finansial Komprehensif**: Menyediakan laporan keuangan periodik yang memenuhi kaidah standar akuntansi untuk mendukung pengambilan keputusan pemilik usaha.

---

## 🏗️ Arsitektur & Teknologi

| Komponen | Teknologi / Pustaka | Keterangan |
| :--- | :--- | :--- |
| **Backend Framework** | Laravel 10.x | Framework PHP MVC modern, tangguh, dan terstruktur |
| **Bahasa Pemrograman**| PHP >= 8.1 | Runtimes modern dengan fitur tipe data ketat dan performa tinggi |
| **Basis Data** | PostgreSQL | RDBMS handal dengan dukungan *Stored Procedures/Functions* untuk kalkulasi otomatis |
| **Frontend UI/Theme** | Adminto Dashboard & Bootstrap 5 | Antarmuka responsif, modern, dan ramah pengguna |
| **Autentikasi** | Laravel Breeze | Sistem otentikasi aman berbasis sesi |
| **Pengolahan Dokumen**| PhpSpreadsheet 2.x | Export laporan operasional dan persediaan ke format Microsoft Excel (.xlsx) |
| **Asset Bundler** | Vite | Kompilasi aset CSS dan JavaScript cepat |

---

## 🧩 Ringkasan Modul Aplikasi

Secara garis besar, aplikasi ini terbagi menjadi 4 pilar fungsional utama:

```mermaid
graph TD
    A[Sistem Wonderful Rotan] --> B[1. Master Data]
    A --> C[2. Transaksi & Operasional]
    A --> D[3. Akuntansi & Pembukuan]
    A --> E[4. Laporan & Eksekutif]

    B --> B1[COA & Akun Default]
    B --> B2[Barang & Formula BOM]
    B --> B3[Mitra: Pelanggan, Supplier, Vendor]
    B --> B4[Aset Tetap & Kas/Bank]

    C --> C1[Pembelian Tunai & PO Kredit]
    C --> C2[Produksi & Job Order Costing]
    C --> C3[Penjualan Tunai & Kredit]
    C --> C4[Pengelolaan Aset & Depresiasi]
    C --> C5[Pembayaran Upah & Biaya]

    D --> D1[Auto-Posting Jurnal Umum]
    D --> D2[Buku Besar General Ledger]
    D --> D3[Jurnal Penutup Closing]

    E --> E1[Laporan Laba Rugi]
    E --> E2[Laporan Neraca & Neraca Saldo]
    E --> E3[Laporan Arus Kas & Modal]
    E --> E4[Laporan Produksi & Job Order Sheet]
```

### 1. Master Data
Mengelola data fondasi sistem meliputi Bagan Akun (*Chart of Accounts*), pemetaan Akun Default, Master Barang (dengan klasifikasi Bahan Baku, Bahan Penolong, Barang Dalam Proses, Barang Jadi, konversi multi-satuan, dan formula *Bill of Materials*), Biaya Operasional, Tenaga Kerja/Upah, Kas & Bank, Kategori Aset, Pelanggan, Supplier, serta Vendor.

### 2. Modul Transaksi & Manufaktur
- **Manajemen Saldo**: Inisialisasi Saldo Awal Akun.
- **Pengadaan (Procurement)**: Pembelian Tunai dan Pembelian Kredit (Pemesanan/PO dengan Uang Muka, Penerimaan Barang bertahap/penuh, dan Pelunasan Hutang).
- **Manufaktur & Produksi**: Pembuatan surat perintah produksi berbasis BOM, alokasi biaya BBB, BTK, dan BOP, hingga penyelesaian produk jadi (*finishing*) dan penerbitan kartu HPP.
- **Upah & Biaya**: Pembayaran upah borongan/harian pekerja dan pencatatan biaya operasional harian.
- **Penjualan & Distribusi**: Penjualan Tunai kasir langsung serta Penjualan Kredit (Pemesanan Penjualan/SO, Pengiriman Barang/Surat Jalan & Invoice, dan Pelunasan Piutang).
- **Aset Tetap**: Perolehan aset baru, inventarisasi, depresiasi periodik otomatis, pelunasan aset, dan pelepasan/penjualan aset.
- **Persediaan**: Kartu stok otomatis dengan pencatatan kuantitas masuk, kuantitas pengambilan produksi/penjualan, dan nilai persediaan yang dapat diekspor ke Excel.

### 3. Akuntansi Terintegrasi
Setiap mutasi transaksi secara otomatis membentuk jurnal (*auto-journaling*) berbasis aturan debit-kredit akuntansi. Dilengkapi fitur audit jurnal, penelusuran buku besar per akun, neraca saldo (*trial balance*), dan proses penutupan buku (*jurnal penutup*) di akhir periode.

### 4. Pelaporan Finansial & Operasional
Menyajikan laporan terstruktur dan komprehensif: Laporan Pembelian, Laporan Penjualan, Laporan Produksi, Job Order Cost Sheet, Laporan Penyusutan Aset, Laporan Laba Rugi, Laporan Neraca, Laporan Perubahan Modal, dan Laporan Arus Kas.

---

## 🚀 Panduan Instalasi & Menjalankan Lokal

### Prasyarat Sistem
- **PHP** versi 8.1 atau lebih baru (ekstensi: `pdo_pgsql`, `mbstring`, `openssl`, `xml`, `gd`, `zip`)
- **Composer** (Dependency manager PHP)
- **Node.js** (v18+ atau v20+) & **NPM**
- **PostgreSQL Database Server**
- Alat lokal seperti **Laravel Herd** (disarankan) atau Laragon/Valet

### Langkah-Langkah Instalasi

1. **Clone Repositori**:
   ```bash
   git clone <URL_REPOSITORY> P2MD2023
   cd P2MD2023
   ```

2. **Install Dependensi PHP**:
   ```bash
   composer install
   ```

3. **Install Dependensi Frontend**:
   ```bash
   npm install
   ```

4. **Konfigurasi Berkas Lingkungan (`.env`)**:
   Salin berkas contoh konfigurasi:
   ```bash
   cp .env.example .env
   ```
   Buka berkas `.env` dan sesuaikan koneksi database PostgreSQL Anda:
   ```env
   DB_CONNECTION=pgsql
   DB_HOST=127.0.0.1
   DB_PORT=5432
   DB_DATABASE=db_P2MD2023
   DB_USERNAME=postgres
   DB_PASSWORD=root
   ```

5. **Generate Application Key**:
   ```bash
   php artisan key:generate
   ```

6. **Siapkan Basis Data & Stored Functions**:
   Pastikan database PostgreSQL `db_P2MD2023` telah dibuat dan skema serta *stored functions* (seperti fungsi BOM, penomoran otomatis, dan depresiasi) telah diimpor.

7. **Jalankan Aplikasi**:
   - Jalankan dev server Vite untuk aset:
     ```bash
     npm run dev
     ```
   - Jika menggunakan Laravel Herd, aplikasi dapat langsung diakses melalui domain lokal seperti `http://p2md2023.test`. Jika menggunakan PHP CLI built-in server:
     ```bash
     php artisan serve
     ```

8. **Login ke Sistem**:
   Akses `http://localhost:8000` atau URL lokal Anda dan masuk dengan akun terdaftar untuk mengakses dashboard utama.

---

## 📖 Dokumentasi Fitur Lengkap

Untuk panduan mendalam dan spesifikasi rinci mengenai **seluruh fitur** (termasuk penjelasan setiap field, alur bisnis per modul, formula kalkulasi, serta mekanisme jurnal otomatis), silakan baca dokumen berikut:

- 📄 **Versi Markdown**: [FITUR_APLIKASI.md](file:///c:/Users/Lala/Herd/P2MD2023/FITUR_APLIKASI.md)
- 📕 **Versi Dokumen PDF**: [FITUR_APLIKASI.pdf](file:///c:/Users/Lala/Herd/P2MD2023/FITUR_APLIKASI.pdf)

---

## 👥 Tim & Kontributor

Aplikasi ini dikembangkan dalam rangka **Program Pemberdayaan Masyarakat Desa (P2MD) Tahun 2023** untuk memberdayakan dan memajukan tata kelola usaha **UMKM Wonderful Rotan**.

# DOKUMENTASI LENGKAP FITUR SISTEM INFORMASI AKUNTANSI & MANUFAKTUR
## UMKM WONDERFUL ROTAN (PROGRAM P2MD 2023)

---

## DAFTAR ISI
1. [BAB 1: PENDAHULUAN & GAMBARAN UMUM SISTEM](#bab-1-pendahuluan--gambaran-umum-sistem)
   - 1.1 Latar Belakang & Profil UMKM
   - 1.2 Tujuan Pengembangan Sistem
   - 1.3 Arsitektur Teknis & Pola Desain
   - 1.4 Prinsip Otomatisasi Akuntansi (*Auto-Journaling*)
2. [BAB 2: MODUL MASTER DATA](#bab-2-modul-master-data)
   - 2.1 Master Akun (*Chart of Accounts*)
   - 2.2 Master Akun Default
   - 2.3 Master Jenis Akun & Klasifikasi Finansial
   - 2.4 Master Kas & Bank
   - 2.5 Master Aset & Kategori Aset
   - 2.6 Master Barang / Item
   - 2.7 Multi-Satuan & Konversi Satuan Barang
   - 2.8 Formula *Bill of Materials* (BOM)
   - 2.9 Master Tenaga Kerja & Jenis Upah
   - 2.10 Master Biaya Operasional
   - 2.11 Master Pelanggan (*Customer*)
   - 2.12 Master Supplier & Vendor
3. [BAB 3: MODUL TRANSAKSI & OPERASIONAL BISNIS](#bab-3-modul-transaksi--operasional-bisnis)
   - 3.1 Inisialisasi Saldo Awal Akun
   - 3.2 Siklus Manajemen Aset Tetap
   - 3.3 Siklus Pengadaan & Pembelian (*Procurement*)
   - 3.4 Siklus Manufaktur & Produksi (*Job Order Costing*)
   - 3.5 Pembayaran Upah Pekerja
   - 3.6 Pengeluaran Biaya Operasional
   - 3.7 Siklus Penjualan & Distribusi (*Sales & Distribution*)
   - 3.8 Manajemen Persediaan & Kartu Stok
4. [BAB 4: MODUL AKUNTANSI & PEMBUKUAN](#bab-4-modul-akuntansi--pembukuan)
   - 4.1 Mekanisme Otomatisasi Jurnal (*Double-Entry Engine*)
   - 4.2 Jurnal Umum (*General Journal*) & Rincian Transaksi
   - 4.3 Jurnal Penutup (*Closing Entries*)
   - 4.4 Buku Besar (*General Ledger*)
   - 4.5 Neraca Saldo (*Trial Balance*)
5. [BAB 5: MODUL LAPORAN MANAJERIAL & KEUANGAN](#bab-5-modul-laporan-manajerial--keuangan)
   - 5.1 Laporan Pembelian (Tunai & Kredit)
   - 5.2 Laporan Penjualan (Tunai & Kredit)
   - 5.3 Laporan Produksi
   - 5.4 *Job Order Cost Sheet* (Kartu Biaya Pesanan)
   - 5.5 Laporan Penyusutan Aset Tetap
   - 5.6 Laporan Laba Rugi (*Income Statement*)
   - 5.7 Laporan Neraca (*Balance Sheet*)
   - 5.8 Laporan Perubahan Modal (*Equity Statement*)
   - 5.9 Laporan Arus Kas (*Cash Flow Statement*)
6. [BAB 6: KEAMANAN & PENGELOLAAN PENGGUNA](#bab-6-keamanan--pengelolaan-pengguna)
7. [BAB 7: MATRIKS INTEGRASI & ALUR KERJA SISTEM](#bab-7-matriks-integrasi--alur-kerja-sistem)

---

## BAB 1: PENDAHULUAN & GAMBARAN UMUM SISTEM

### 1.1 Latar Belakang & Profil UMKM
**UMKM Wonderful Rotan** merupakan unit usaha manufaktur kreatif yang bergerak di bidang pengolahan bahan baku rotan menjadi beragam produk furnitur bernilai tambah tinggi (seperti kursi, meja, lemari, partisi) dan aneka kerajinan tangan. Dalam kegiatan operasionalnya, UMKM menghadapi tantangan utama:
- Kesulitan melacak mutasi bahan baku (rotan mentah, rotan kupas, rotan polis) dan bahan penolong (lem, paku, pernis, amplas).
- Perhitungan Harga Pokok Produksi (HPP) yang masih bersifat estimasi kasar sehingga sering kali mengakibatkan penetapan harga jual yang kurang akurat.
- Pencatatan transaksi keuangan yang terpisah dan sering kali terlambat, menyulitkan penyusunan laporan keuangan terstandar.

Melalui hibah **Program Pemberdayaan Masyarakat Desa (P2MD) Tahun 2023**, dibangun sistem ERP terpadu untuk menyelesaikan permasalahan operasional dan akuntansi secara menyeluruh.

### 1.2 Tujuan Pengembangan Sistem
1. **Otomatisasi Alur Pengadaan hingga Penjualan**: Mengintegrasikan rantai pasok pembelian bahan baku, penyimpanan di gudang, pemrosesan di lantai produksi, hingga penjualan dan penagihan piutang.
2. **Kalkulasi HPP Nyata & Presisi**: Menghitung secara otomatis biaya produksi per pesanan (*Job Order Costing*) berdasarkan pemakaian riil bahan baku (BBB), tenaga kerja (BTK), dan overhead pabrik (BOP).
3. **Peniadaan Kesalahan Pencatatan Akuntansi**: Memanfaatkan mesin *auto-journaling* berbasis basis data sehingga setiap kali dokumen transaksi disahkan, pencatatan debit-kredit langsung terbentuk secara seimbang.
4. **Visibilitas Finansial Real-Time**: Menyediakan laporan keuangan periodik (Laba Rugi, Neraca, Arus Kas, Perubahan Modal) yang siap dianalisis sewaktu-waktu oleh pihak manajemen.

### 1.3 Arsitektur Teknis & Pola Desain
Aplikasi dibangun di atas standar industri modern:
- **Framework Utama**: Laravel 10 (PHP 8.1+) dengan arsitektur MVC (*Model-View-Controller*).
- **Basis Data**: PostgreSQL, memanfaatkan *Foreign Keys*, *Views*, dan *Stored Procedures/Functions* untuk menjamin konsistensi data dan performa tinggi saat eksekusi kalkulasi rumit (seperti penomoran otomatis transaksi, pembentukan BOM, dan jurnal penutup).
- **Frontend & Antarmuka**: Blade Templating Engine, Bootstrap 5, tema antarmuka Adminto Dashboard, jQuery, dan DataTables untuk interaktivitas data tabular.
- **Ekspor Dokumen**: PhpSpreadsheet untuk menghasilkan laporan persediaan dan pesanan dalam format Microsoft Excel (.xlsx).
- **Autentikasi**: Laravel Breeze dengan perlindungan keamanan CSRF, hashing kata sandi Bcrypt, dan manajemen sesi berbasis database/file.

### 1.4 Prinsip Otomatisasi Akuntansi (*Auto-Journaling*)
Dalam akuntansi tradisional, staf keuangan harus mencatat transaksi dua kali: pertama pada buku operasional (misal buku gudang atau buku kasir), dan kedua pada buku jurnal akuntansi. Pada aplikasi Wonderful Rotan:
- Pengguna hanya perlu menginput transaksi operasional sehari-hari (misal: "Beli Rotan Tunai Rp 1.500.000").
- Sistem melalui fungsi otomatis langsung mendebit akun **Persediaan Bahan Baku** dan mengkredit akun **Kas/Bank**.
- Saldo buku besar, neraca saldo, dan laporan keuangan langsung terbarui secara instan.

---

## BAB 2: MODUL MASTER DATA

Modul Master Data adalah pusat konfigurasi parameter dan entitas fundamental yang menjadi rujukan bagi seluruh transaksi dalam sistem.

### 2.1 Master Akun (*Chart of Accounts* - COA)
- **Fungsi**: Mendefinisikan seluruh rekening/akun keuangan yang digunakan dalam pembukuan perusahaan sesuai standar akuntansi Indonesia (SAK EMKM).
- **Struktur Atribut**:
  - `Kode Akun`: Format hierarki unik (contoh: `1110` untuk Kas, `1120` untuk Bank, `1130` untuk Piutang Usaha, `1140` untuk Persediaan, `2110` untuk Hutang Usaha, `3110` untuk Modal Pemilik, `4110` untuk Pendapatan Penjualan, `5110` untuk HPP, `6110` untuk Beban Operasional).
  - `Nama Akun`: Nama deskriptif rekening.
  - `Jenis Akun`: Relasi ke kategori akun utama.
  - `Posisi Normal`: Menentukan saldo normal akun (`D` untuk Debet, `K` untuk Kredit).
- **Operasional**: Tambah akun baru, perbarui data akun, dan hapus akun (dengan validasi integritas relasi).

### 2.2 Master Akun Default
- **Fungsi**: Memetakan akun-akun kunci yang dipanggil secara otomatis oleh *engine auto-journaling*. Dengan pemetaan ini, sistem tahu akun mana yang harus didebit atau dikredit saat terjadi transaksi tertentu tanpa meminta pengguna memilih akun berulang kali.
- **Contoh Pemetaan Akun Default**:
  - Akun Kas Utama
  - Akun Piutang Usaha
  - Akun Hutang Usaha
  - Akun Uang Muka Pembelian
  - Akun Uang Muka Penjualan
  - Akun Beban Gaji/Upah Tenaga Kerja
  - Akun Ikhtisar Laba Rugi (untuk proses closing)
  - Akun Modal / Laba Ditahan

### 2.3 Master Jenis Akun & Klasifikasi Finansial
- **Fungsi**: Mengelompokkan rekening akun ke dalam klasifikasi laporan keuangan formal.
- **Struktur Klasifikasi**:
  - `Aktiva Lancar` (Kas, Bank, Piutang, Persediaan Bahan Baku, Persediaan Barang Jadi, Uang Muka).
  - `Aktiva Tetap` (Peralatan, Mesin Produksi, Kendaraan, Bangunan).
  - `Akumulasi Depresiasi` (Kontra-aktiva penyusutan aset tetap).
  - `Kewajiban Jangka Pendek` (Hutang Usaha, Hutang Upah, Uang Muka Pelanggan).
  - `Kewajiban Jangka Panjang` (Hutang Bank/Investasi).
  - `Modal / Ekuitas` (Modal Disetor, Prive Pemilik, Laba Ditahan).
  - `Pendapatan Usaha` (Penjualan Mebel Rotan, Penjualan Kerajinan).
  - `Harga Pokok Penjualan` (HPP Produk Rotan).
  - `Beban Operasional` (Beban Listrik, Beban Transportasi, Beban Pemeliharaan).

### 2.4 Master Kas & Bank
- **Fungsi**: Mencatat seluruh dompet kas tunai dan rekening bank yang dimiliki oleh UMKM.
- **Atribut**: Nama Kas/Bank (misal: "Kas Kecil Bengkel", "Kas Operasional", "Bank BCA UMKM"), Nomor Rekening, dan penugasan kode akun COA terkait.

### 2.5 Master Aset & Kategori Aset
- **Master Kategori Aset**:
  - Mendefinisikan kelompok aset tetap (contoh: Mesin Pembengkok Rotan, Kompresor & Spray Gun, Kendaraan Pickup, Bangunan Workshop).
  - Atribut: Nama Kategori, Umur Ekonomis (dalam bulan/tahun), dan Metode Penyusutan (Garis Lurus / *Straight Line Method*).
- **Master Aset**:
  - Mendata nama aset spesifik, relasi ke kategori aset, nomor seri/identitas, dan akun pencatatannya (Akun Aset, Akun Beban Depresiasi, Akun Akumulasi Depresiasi).

### 2.6 Master Barang / Item
- **Fungsi**: Mendata seluruh komoditas logistik yang mengalir dalam siklus operasional pabrik.
- **Klasifikasi Jenis Barang**:
  1. `Bahan Baku (Raw Material)`: Rotan mentah, rotan batang, rotan webbing/anyaman inti.
  2. `Bahan Penolong (Consumable/Overhead)`: Lem kayu/rotan, paku tembak, pernis melamine, amplas, tiner.
  3. `Barang Dalam Proses (Work In Progress - WIP)`: Rangka kursi rotan terakit yang belum diamplas/difinishing.
  4. `Barang Jadi (Finished Goods)`: Kursi Rotan Santai, Meja Makan Rotan 4 Kursi, Keranjang Parcel Rotan.
- **Konfigurasi Akun Finansial per Item**:
  - Akun Persediaan (Aset Lancar)
  - Akun Persediaan Dalam Perjalanan (*Goods in Transit*)
  - Akun HPP (*Cost of Goods Sold*)
  - Akun Penjualan (*Revenue*)

### 2.7 Multi-Satuan & Konversi Satuan Barang
- **Fungsi**: Memungkinkan pembelian barang dalam satuan besar (misal: "Ikat", "Roll", "Dus", "Kg") dan penggunaan di lantai produksi dalam satuan kecil (misal: "Batang", "Meter", "Pcs").
- **Konfigurasi**:
  - Satuan Dasar (misal: Pcs, Batang).
  - Satuan Alternatif dengan operator perkalian (`*`) atau pembagian (`/`) serta nilai faktor konversi (contoh: 1 Ikat = 25 Batang, 1 Dus = 12 Kaleng).

### 2.8 Formula *Bill of Materials* (BOM)
- **Fungsi**: Menentukan resep standar manufaktur untuk setiap 1 unit Produk Jadi atau Barang Dalam Proses.
- **Komponen BOM**:
  1. **BOM BBB (Biaya Bahan Baku)**: Komposisi bahan baku utama yang dibutuhkan (contoh: 1 unit Kursi Rotan memerlukan 4 Batang Rotan Alam Manau dan 2 Meter Anyaman Rotan).
  2. **BOM BTK (Biaya Tenaga Kerja)**: Kebutuhan tenaga kerja dan tarif upah borongan untuk membuat 1 unit (contoh: Tukang Rangka Rp 35.000, Tukang Anyam Rp 40.000, Tukang Finishing Rp 25.000).
  3. **BOM BOP (Biaya Overhead Pabrik)**: Pemakaian bahan penolong per unit (contoh: Lem 0.25 Kg, Paku 0.1 Kg, Pernis 0.5 Liter).

### 2.9 Master Tenaga Kerja & Jenis Upah
- **Fungsi**: Mengelola data pekerja produksi (tukang bengkok rotan, tukang rakit, penganyam, finishing) beserta skema pengupahan (upah borongan per unit output atau upah harian kerja).

### 2.10 Master Biaya Operasional
- **Fungsi**: Daftar pos pengeluaran biaya non-produksi, seperti biaya listrik bengkel, biaya sewa tempat, biaya konsumsi pekerja, biaya bahan bakar armada, dan biaya pemeliharaan alat.

### 2.11 Master Pelanggan (*Customer*)
- **Fungsi**: Basis data konsumen perorangan, toko mebel mitra, maupun pemesan korporat.
- **Atribut**: Nama Pelanggan, Nomor Telepon/WhatsApp, Alamat Pengiriman, dan histori pesanan.

### 2.12 Master Supplier & Vendor
- **Supplier**: Mitra penyedia bahan baku dan bahan penolong (petani/pengepul rotan, toko bahan kimia finishing, penyedia hardware mebel).
- **Vendor**: Pihak ketiga penyedia aset tetap, mesin pabrik, atau jasa perbaikan spesialis.

---

## BAB 3: MODUL TRANSAKSI & OPERASIONAL BISNIS

Modul Transaksi mengelola seluruh aktivitas fisik dan finansial harian perusahaan secara berurutan (*chronological workflow*).

```mermaid
sequenceDiagram
    autonumber
    actor Sup as Supplier
    actor Adm as Staf / Admin
    actor Prod as Bengkel Produksi
    actor Cust as Pelanggan

    Note over Adm,Sup: Siklus Pengadaan Bahan Baku
    Adm->>Sup: Input Pemesanan Bahan (PO) + Bayar Uang Muka (Kas)
    Sup-->>Adm: Kirim Bahan Baku
    Adm->>Adm: Penerimaan Bahan (Cek Fisik & Masuk Persediaan)
    Adm->>Sup: Pelunasan Sisa Hutang Pembelian

    Note over Adm,Prod: Siklus Manufaktur & HPP
    Adm->>Prod: Surat Perintah Produksi (Load Formula BOM)
    Prod->>Adm: Pengambilan Bahan Baku & Penolong (Potong Stok Gudang)
    Prod->>Prod: Pengerjaan (Catat Tenaga Kerja Langsung)
    Prod-->>Adm: Finish Produksi (Barang Jadi Masuk Gudang + HPP Otomatis)
    Adm->>Prod: Pembayaran Upah Pekerja

    Note over Adm,Cust: Siklus Penjualan Produk Jadi
    Cust->>Adm: Pemesanan Penjualan (Sales Order)
    Adm->>Cust: Pengiriman Barang + Surat Jalan & Invoice
    Cust->>Adm: Pelunasan Piutang Penjualan (Kas/Bank Masuk)
```

### 3.1 Inisialisasi Saldo Awal Akun
- **Tujuan**: Menetapkan posisi awal neraca ketika sistem pertama kali diimplementasikan.
- **Fitur**: Input saldo awal untuk masing-masing akun buku besar (Kas, Piutang awal, Persediaan awal, Modal awal) dengan pembentukan jurnal saldo awal otomatis.

### 3.2 Siklus Manajemen Aset Tetap
1. **Perolehan Aset Tetap (*Asset Acquisition*)**:
   - Mencatat pengadaan mesin pembengkok rotan, kompresor, alat potong, kendaraan angkut, dll.
   - Sumber dana: Pembelian tunai langsung (memotong kas) atau kredit melalui vendor.
   - Sistem secara otomatis mencatat unit ke dalam tabel **Inventaris Aset** dan memicu posting jurnal perolehan aset.
2. **Inventarisasi Aset Tetap**:
   - Monitoring kuantitas fisik aset yang masih aktif digunakan vs aset yang sudah rusak/dikeluarkan.
   - Pelacakan akumulasi nilai perolehan dan nilai buku (*book value*).
3. **Depresiasi Periodik Otomatis (*Asset Depreciation*)**:
   - Menghitung beban penyusutan periodik bulanan menggunakan metode garis lurus:
     $$\text{Beban Depresiasi Bulanan} = \frac{\text{Harga Perolehan}}{\text{Umur Ekonomis (Bulan)}}$$
   - Fitur eksekusi sekali klik untuk seluruh aset aktif dan auto-posting ke jurnal depresiasi:
     - **Debet**: Beban Depresiasi Aset
     - **Kredit**: Akumulasi Depresiasi Aset
4. **Pelunasan Hutang Aset**:
   - Pencatatan pembayaran cicilan atau pelunasan pengadaan aset kepada pihak vendor melalui kas/bank.
5. **Pelepasan Aset (*Asset Disposal / Sale*)**:
   - Mengelola penjualan atau penghapusan aset tetap yang rusak/afkir.
   - Sistem membandingkan nilai kas yang diterima dari penjualan dengan nilai buku aset saat pelepasan:
     - Jika Harga Jual > Nilai Buku $\rightarrow$ diakui **Laba Pelepasan Aset**.
     - Jika Harga Jual < Nilai Buku $\rightarrow$ diakui **Rugi Pelepasan Aset**.
   - Menghapus aset dari inventaris aktif dan mendebit akun Akumulasi Depresiasi terkait.

### 3.3 Siklus Pengadaan & Pembelian (*Procurement*)
1. **Pembelian Tunai Langsung**:
   - Digunakan untuk belanja bahan baku atau perlengkapan cepat yang langsung dibayar lunas di tempat.
   - Input: Tanggal, Supplier, Akun Kas/Bank pembayar, Rincian Barang, Kuantitas, dan Harga Satuan.
   - Dampak Sistem: Stok bahan bertambah seketika, saldo kas berkurang seketika, jurnal pembelian tunai terbentuk.
2. **Pemesanan Bahan Baku (*Purchase Order* - PO)**:
   - Digunakan untuk pengadaan partai besar kepada supplier rotan dengan skema uang muka (*down payment*) dan tempo pelunasan.
   - Input: Nomor PO otomatis, Supplier, Tanggal Jatuh Tempo, Kas untuk Uang Muka, Nominal Uang Muka, Rincian Bahan yang Dipesan.
   - Status Pesanan: Terpantau otomatis sebagai `Belum Diterima`, `Diterima Sebagian`, atau `Diterima Seluruhnya`.
   - Status Pembayaran: Terpantau otomatis `OK` atau `NOK` (melewati jatuh tempo).
   - Fitur Cetak/Ekspor PO ke Excel.
3. **Penerimaan Bahan Baku (*Goods Receipt*)**:
   - Petugas gudang mencatat penerimaan fisik bahan baku berdasarkan nomor PO yang valid.
   - Mendukung penerimaan bertahap (*partial delivery*) jika supplier mengirimkan pesanan secara mencicil.
   - Dampak Sistem: Kuantitas fisik barang resmi bertambah pada tabel persediaan gudang.
4. **Pelunasan Hutang Pembelian**:
   - Menginput pembayaran sisa kewajiban atas penerimaan barang yang belum lunas.
   - Menghitung sisa tagihan: $(\text{Total Nilai Penerimaan}) - (\text{Uang Muka}) - (\text{Cicilan Sebelumnya})$.

### 3.4 Siklus Manufaktur & Produksi (*Job Order Costing*)
Modul ini merupakan keunggulan kompetitif utama sistem, yang menghubungkan formula teknis dengan akuntansi biaya riil:
1. **Pembuatan Perintah Produksi (*Work Order*)**:
   - Memilih produk jadi target (misal: "Kursi Rotan Santai Tipe A") dan jumlah pesanan (misal: 20 Pcs).
   - Sistem memanggil *stored procedure* `produksi_bom(...)` untuk mengkalkulasi kebutuhan standar bahan baku, tenaga kerja, dan overhead berdasarkan master BOM.
2. **Rincian Biaya Bahan Baku (BBB)**:
   - Sistem mengunci alokasi bahan baku dari persediaan gudang.
   - Menampilkan harga perolehan riil dari persediaan yang diambil untuk menjamin keakuratan nilai BBB.
3. **Rincian Biaya Tenaga Kerja (BTK)**:
   - Menghubungkan pekerja yang ditugaskan dan jumlah unit yang dikerjakan berdasarkan tarif upah master pekerja.
4. **Rincian Biaya Overhead Pabrik (BOP)**:
   - Membebankan pemakaian bahan penolong (lem, tiner, pernis, amplas) yang dipakai selama proses pengerjaan batch.
5. **Penyelesaian Produksi (*Finish Produksi*)**:
   - Menjalankan fungsi `produksi_output(...)` ketika produk telah selesai dikerjakan dan lolos kontrol kualitas.
   - Menghitung total biaya manufaktur dan HPP per unit secara eksak:
     $$\text{Total Biaya Produksi} = \text{Total BBB} + \text{Total BTK} + \text{Total BOP}$$
     $$\text{Harga Pokok Satuan (HPP/Unit)} = \frac{\text{Total Biaya Produksi}}{\text{Kuantitas Produk Jadi}}$$
   - Produk jadi resmi masuk ke gudang persediaan barang jadi dengan nilai perolehan sama dengan HPP tersebut.
   - Membuka tombol **Posting Jurnal Produksi**.

### 3.5 Pembayaran Upah Pekerja
- Mencatat realisasi pembayaran uang upah kepada pekerja rotan sesuai batch produksi yang telah selesai.
- Merekam tanggal bayar, pekerja penerima, jumlah nominal upah, dan akun kas sumber dana.

### 3.6 Pengeluaran Biaya Operasional
- Form pencatatan transaksi beban rutin harian non-manufaktur (misal: pembayaran rekening listrik workshop, pulsa internet kantor, konsumsi lembur).
- Terintegrasi langsung dengan jurnal pengeluaran kas dan beban operasional terkait.

### 3.7 Siklus Penjualan & Distribusi (*Sales & Distribution*)
1. **Penjualan Tunai Langsung**:
   - Transaksi jual-beli langsung kepada konsumen yang datang ke galeri/workshop Wonderful Rotan.
   - Input kasir cepat: Pembeli, Akun Kas Penerima, Barang Jadi yang dibeli, Kuantitas, dan Harga Jual.
   - Dampak Sistem: Kas bertambah, stok barang jadi langsung berkurang, HPP penjualan terhitung otomatis, dan jurnal penjualan tunai terposting seketika.
2. **Pemesanan Penjualan (*Sales Order* - SO)**:
   - Pencatatan pesanan khusus dari toko mebel mitra atau pemesan proyek interior.
   - Mencatat tanggal pesanan, pelanggan, tanggal janji kirim, dan rincian produk yang dipesan.
3. **Pengiriman Barang (*Delivery Order* / Faktur Penjualan Kredit)**:
   - Dibuat ketika barang pesanan selesai diproduksi dan dikirimkan kepada pemesan.
   - Menghasilkan nomor pengiriman dan nomor invoice otomatis.
   - Memotong stok barang jadi di gudang dan mengakui piutang usaha pelanggan beserta penjualan kredit.
4. **Pelunasan Piutang Kredit**:
   - Mencatat penerimaan uang transfer bank atau kas tunai atas pembayaran invoice pengiriman barang.
   - Mengurangi saldo piutang pelanggan dan menambah saldo kas/bank perusahaan.

### 3.8 Manajemen Persediaan & Kartu Stok
- **Monitoring Saldo Real-Time**:
  - Menampilkan ringkasan seluruh item: Total Masuk, Total Pengambilan (pemakaian produksi atau penjualan), Sisa Stok Tersedia, dan Total Nilai Finansial Persediaan.
- **Detail Kartu Stok (*Stock Card Ledger*)**:
  - Riwayat kronologis mutasi masuk dan keluar per item barang dengan keterangan dokumen sumber (No PO, No Produksi, No Surat Jalan).
- **Ekspor Persediaan ke Excel**:
  - Fitur unduh laporan kartu persediaan individual ke format Spreadsheet (.xlsx) untuk kebutuhan audit fisik (*stock opname*).

---

## BAB 4: MODUL AKUNTANSI & PEMBUKUAN

Modul Akuntansi memastikan seluruh mutasi kuantitatif di lantai bengkel dan gudang terkonversi menjadi catatan moneter yang sesuai dengan standar akuntansi keuangan.

### 4.1 Mekanisme Otomatisasi Jurnal (*Double-Entry Engine*)
Setiap modul transaksi dilengkapi dengan pemanggil prosedur jurnal otomatis. Berikut adalah matriks debit-kredit transaksi:

| Jenis Transaksi | Akun Debet | Akun Kredit |
| :--- | :--- | :--- |
| **Pembelian Tunai** | Persediaan Bahan / Biaya | Kas / Bank |
| **Pemesanan Bahan (Uang Muka)** | Uang Muka Pembelian | Kas / Bank |
| **Penerimaan Bahan (Kredit)** | Persediaan Bahan Baku | Hutang Usaha / Uang Muka Pembelian |
| **Pelunasan Hutang Pembelian** | Hutang Usaha | Kas / Bank |
| **Pengambilan Bahan Baku (BBB)** | Barang Dalam Proses (BDP) - BBB | Persediaan Bahan Baku |
| **Pemakaian Bahan Penolong (BOP)**| Barang Dalam Proses (BDP) - BOP | Persediaan Bahan Penolong |
| **Alokasi Tenaga Kerja (BTK)** | Barang Dalam Proses (BDP) - BTK | Gaji / Upah yang Masih Harus Dibayar |
| **Penyelesaian Produksi (Finishing)**| Persediaan Barang Jadi | Barang Dalam Proses (BDP) |
| **Pembayaran Upah Pekerja** | Gaji / Upah yang Masih Harus Dibayar | Kas / Bank |
| **Penjualan Tunai** | Kas / Bank <br> Harga Pokok Penjualan (HPP) | Pendapatan Penjualan <br> Persediaan Barang Jadi |
| **Pengiriman Barang (Penjualan Kredit)**| Piutang Usaha <br> Harga Pokok Penjualan (HPP) | Pendapatan Penjualan <br> Persediaan Barang Jadi |
| **Pelunasan Piutang Penjualan** | Kas / Bank | Piutang Usaha |
| **Perolehan Aset Tetap Tunai** | Aset Tetap (Peralatan/Mesin) | Kas / Bank |
| **Perolehan Aset Tetap Kredit**| Aset Tetap (Peralatan/Mesin) | Hutang Pembelian Aset / Vendor |
| **Depresiasi Bulanan Aset** | Beban Depresiasi Aset Tetap | Akumulasi Depresiasi Aset Tetap |
| **Pengeluaran Biaya Operasional**| Beban Operasional Terkait | Kas / Bank |

### 4.2 Jurnal Umum (*General Journal*) & Rincian Transaksi
- **Buku Jurnal**: Menampilkan seluruh transaksi jurnal yang tersusun urut waktu.
- **Audit Trail**: Setiap entri jurnal mencantumkan nomor jurnal, tanggal, tipe transaksi, keterangan, serta tautan menuju dokumen sumber transaksi operasional.
- **Detail Jurnal**: Halaman khusus yang membedah rincian baris akun, kode akun, nilai debet, dan nilai kredit secara seimbang.

### 4.3 Jurnal Penutup (*Closing Entries*)
- **Fungsi**: Dilakukan pada penutupan periode akuntansi (akhir bulan atau akhir tahun) menggunakan prosedur `jurnal_penutup(...)`.
- **Mekanisme**:
  - Mengkredit seluruh akun Pendapatan dan mendebit akun Ikhtisar Laba Rugi.
  - Mendebit seluruh akun Beban/HPP dan mengkredit akun Ikhtisar Laba Rugi.
  - Mengalokasikan saldo Laba Bersih ke akun **Modal Pemilik** atau Laba Ditahan sesuai persentase yang ditentukan pengguna pada saat form penutupan buku dijalankan.

### 4.4 Buku Besar (*General Ledger*)
- **Fungsi**: Menampilkan riwayat pergerakan mutasi rekening individual dari waktu ke waktu.
- **Fitur Filter**: Memilih akun yang ingin ditinjau dan rentang tanggal transaksi.
- **Informasi Tampilan**: Saldo awal periode, tanggal, nomor bukti jurnal, keterangan mutasi, nilai debet, nilai kredit, dan saldo akhir berjalan (*running balance*).

### 4.5 Neraca Saldo (*Trial Balance*)
- **Fungsi**: Memverifikasi validitas matematis pembukuan dengan mengikhtisarkan seluruh akun buku besar beserta saldo akhirnya pada tanggal tertentu.
- **Validasi Keseimbangan**: Menghitung total kolom Debet dan total kolom Kredit serta menampilkan indikator keselarasan (*balance indicator*).

---

## BAB 5: MODUL LAPORAN MANAJERIAL & KEUANGAN

Modul Laporan menyajikan ringkasan analitis dan laporan keuangan resmi siap cetak untuk kepentingan evaluasi usaha, pelaporan pajak, maupun pengajuan pembiayaan modal kerja.

### 5.1 Laporan Pembelian
- **Filter**: Rentang tanggal (Dari Tanggal - Sampai Tanggal) dan Jenis Transaksi (Tunai / Kredit).
- **Isi Laporan**:
  - Rekapitulasi Pembelian Kredit: Nomor Penerimaan, Tanggal, Supplier, Nilai Pesanan, Uang Muka, Total Pelunasan, dan Sisa Hutang.
  - Rekapitulasi Pembelian Tunai: Tanggal Pembelian, Supplier, Rincian Barang yang dibeli, kuantitas, dan total kas yang dibayarkan.

### 5.2 Laporan Penjualan
- **Filter**: Rentang tanggal dan Jenis Penjualan (Tunai / Kredit).
- **Isi Laporan**:
  - Rekapitulasi Penjualan Kredit: Nomor Pengiriman, Tanggal, Nama Pelanggan, Invoice, Total Nilai Kirim, dan Total Pelunasan yang telah diterima.
  - Rekapitulasi Penjualan Tunai: Rincian nota kasir, komoditas produk rotan terjual, harga satuan, dan penerimaan omzet.

### 5.3 Laporan Produksi
- **Filter**: Rentang tanggal produksi.
- **Isi Laporan**: Ikhtisar seluruh batch produksi mebel rotan yang dijalankan dalam periode terpilih, meliputi akumulasi pemakaian Biaya Bahan Baku (BBB), Biaya Overhead Pabrik (BOP), Biaya Tenaga Kerja (BTK), serta volume output produk jadi yang dihasilkan.

### 5.4 *Job Order Cost Sheet* (Kartu Biaya Pesanan)
- **Fungsi**: Instrumen akuntansi biaya manufaktur yang membedah rincian biaya per surat perintah produksi secara terperinci.
- **Komponen yang Ditampilkan**:
  - Identitas Pesanan: Nomor Produksi, Tanggal Mulai, Tanggal Selesai, Target Produk Jadi.
  - Tabel Rincian Bahan Baku (BBB): Item bahan rotan, nomor pengambilan persediaan, kuantitas terpakai, harga satuan perolehan, dan subtotal biaya bahan.
  - Tabel Rincian Tenaga Kerja (BTK): Nama pekerja/tukang, jenis pekerjaan (anyam/rangka/finishing), dan upah yang dibayarkan.
  - Tabel Rincian Overhead (BOP): Bahan penolong yang diserap (lem, pernis, amplas).
  - Ringkasan HPP Produk: Total Akumulasi Biaya Manufaktur dibagi Jumlah Unit Barang Jadi.

### 5.5 Laporan Penyusutan Aset Tetap
- **Filter**: Periode laporan.
- **Isi Laporan**: Daftar seluruh aset fisik perusahaan, harga perolehan mula-mula, umur ekonomis, akumulasi penyusutan periode lalu, beban penyusutan periode berjalan, akumulasi penyusutan hingga saat ini, dan nilai buku (*net book value*) aset yang tersisa.

### 5.6 Laporan Laba Rugi (*Income Statement*)
- **Format Penyajian**: *Multi-Step Income Statement* yang menampilkan:
  1. **Pendapatan Usaha**: Total omzet penjualan mebel dan kerajinan rotan.
  2. **Harga Pokok Penjualan (HPP)**: Total nilai perolehan produk yang terjual.
  3. **Laba Kotor (Gross Profit)**: $\text{Pendapatan Usaha} - \text{HPP}$.
  4. **Beban Operasional**: Rincian beban administrasi, beban pemasaran, beban listrik/air, beban depresiasi aset tetap.
  5. **Laba Operasional**: $\text{Laba Kotor} - \text{Total Beban Operasional}$.
  6. **Pendapatan / Beban Lain-Lain**: Keuntungan dari pelepasan aset tetap, biaya bunga, dll.
  7. **Laba Bersih Sebelum Pajak (Net Profit)**.

### 5.7 Laporan Neraca (*Balance Sheet*)
- **Prinsip Keseimbangan**: $\text{Aktiva} = \text{Kewajiban} + \text{Modal}$.
- **Komponen Laporan**:
  - **Aktiva (Aset)**:
    - *Aktiva Lancar*: Kas Tunai, Bank, Piutang Usaha, Uang Muka Pembelian, Persediaan Bahan Baku, Persediaan Bahan Penolong, Persediaan Barang Jadi.
    - *Aktiva Tetap*: Peralatan & Mesin Produksi, Kendaraan, Gedung/Workshop, dikurangi Akumulasi Depresiasi Aset.
  - **Kewajiban (Liabilitas)**:
    - *Kewajiban Jangka Pendek*: Hutang Usaha ke Supplier, Hutang Pengadaan Aset ke Vendor, Hutang Upah Pekerja.
  - **Ekuitas (Modal)**:
    - Modal Pemilik Awal.
    - Laba Periode Berjalan (dari Laporan Laba Rugi).
    - Saldo Laba Ditahan.

### 5.8 Laporan Perubahan Modal (*Statement of Changes in Equity*)
- **Fungsi**: Memperlihatkan dinamika perubahan hak kepemilikan modal pemilik usaha selama satu siklus akuntansi.
- **Formula Penghitungan**:
  $$\text{Modal Akhir} = \text{Modal Awal} + \text{Laba Bersih Periode Berjalan} - \text{Penarikan Prive / Dividen}$$

### 5.9 Laporan Arus Kas (*Cash Flow Statement*)
- **Metode**: Disajikan dengan metode terarah yang membagi arus kas keluar-masuk ke dalam 3 aktivitas utama bisnis:
  1. **Aktivitas Operasi (*Operating Activities*)**:
     - *Arus Kas Masuk*: Penerimaan uang dari penjualan tunai dan pelunasan piutang pelanggan.
     - *Arus Kas Keluar*: Pengeluaran uang untuk pembelian bahan baku tunai, uang muka PO supplier, pelunasan hutang usaha, pembayaran upah tenaga kerja, dan pembayaran beban operasional.
  2. **Aktivitas Investasi (*Investing Activities*)**:
     - Arus kas keluar untuk perolehan/pembelian mesin dan aset tetap baru.
     - Arus kas masuk dari penjualan/pelepasan aset tetap lama.
  3. **Aktivitas Pendanaan (*Financing Activities*)**:
     - Tambahan setoran modal pemilik atau penarikan uang pribadi (*prive*).
  4. **Kenaikan / Penurunan Kas Bersih & Saldo Akhir Kas**.

---

## BAB 6: KEAMANAN & PENGELOLAAN PENGGUNA

Aplikasi menerapkan standar keamanan web application terkini untuk menjamin integritas data sensitif perusahaan:
1. **Sistem Otentikasi Terproteksi**:
   - Autentikasi berbasis sesi dengan token CSRF (*Cross-Site Request Forgery*) pada setiap permintaan POST.
   - Enkripsi kata sandi menggunakan algoritma *Bcrypt* dengan *work factor* yang aman.
2. **Proteksi Middleware**:
   - Seluruh modul operasional dan akuntansi dilindungi oleh middleware `auth` dan `verified`.
   - Pengunjung tanpa sesi login otomatis dialihkan menuju rute `/login`.
3. **Pengelolaan Profil Pengguna**:
   - Fasilitas pembaruan identitas nama dan email pengguna.
   - Form ganti kata sandi mandiri dengan validasi kecocokan kata sandi lama.
   - Fitur penghapusan akun mandiri yang diamankan konfirmasi kata sandi ganda.
4. **Validasi Formulir Ketat (*Server-Side Validation*)**:
   - Setiap form input (pembelian, penjualan, transaksi kas, perolehan aset) divalidasi ketat di sisi server untuk mencegah serangan injeksi data maupun duplikasi data ganda.

---

## BAB 7: MATRIKS INTEGRASI & ALUR KERJA SISTEM

Tabel berikut menggambarkan keterhubungan data lintas modul di dalam sistem:

```
+---------------------------------------------------------------------------------------------------------+
|                                  ARSITEKTUR INTEGRASI DATA APLIKASI                                     |
+---------------------------------------------------------------------------------------------------------+
| MASTER DATA        | TRANSAKSI OPERASIONAL          | AKUNTANSI (AUTO)         | OUTPUT LAPORAN         |
+--------------------+--------------------------------+--------------------------+------------------------+
| 1. COA & Akun Def  | Inisialisasi Saldo Awal        | Jurnal Saldo Awal        | Neraca Saldo           |
| 2. Supplier & Kas  | PO & Pembelian Bahan           | Jurnal Pembelian         | Lap. Pembelian         |
| 3. Item & Satuan   | Penerimaan Barang Gudang       | Mutasi Stok Masuk        | Kartu Persediaan Excel |
| 4. Formula BOM     | Perintah Produksi Manufaktur   | Jurnal Alokasi BBB,BOP   | Job Order Cost Sheet   |
| 5. Tenaga Kerja    | Pembayaran Upah Borongan       | Jurnal Beban Tenaga Kerja| Lap. Produksi          |
| 6. Pelanggan       | Penjualan Tunai / SO Kredit    | Jurnal Penjualan & HPP   | Lap. Penjualan         |
| 7. Kategori Aset   | Perolehan & Depresiasi Aset    | Jurnal Beban Penyusutan  | Lap. Penyusutan Aset   |
| 8. Biaya Ops       | Pengeluaran Kas Operasional    | Jurnal Beban Operasional | Lap. Arus Kas          |
|                    | Proses Tutup Buku Periode      | Jurnal Penutup (Closing) | Laba Rugi & Neraca     |
+--------------------+--------------------------------+--------------------------+------------------------+
```

### Kesimpulan
Sistem Informasi Akuntansi & Manufaktur UMKM Wonderful Rotan (P2MD 2023) berhasil mentransformasi tata kelola konvensional menjadi ekosistem digital terintegrasi. Dengan keterpaduan antara formula manufaktur (BOM & Job Order Costing) dan mesin akuntansi otomatis (*auto-journaling*), UMKM kini memiliki landasan operasional yang kokoh, transparan, dan siap bersaing di pasar industri furnitur modern.

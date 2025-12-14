# POS Bengkel Motor

Sistem Point of Sale (POS) untuk Bengkel Motor dengan fitur manajemen inventori, tracking kendaraan berdasarkan plat nomor, dan laporan komprehensif.

![Laravel](https://img.shields.io/badge/Laravel-11-red)
![PHP](https://img.shields.io/badge/PHP-8.2+-blue)
![MySQL](https://img.shields.io/badge/MySQL-8.0+-orange)
![Tailwind CSS](https://img.shields.io/badge/Tailwind-3.x-cyan)

## 📋 Fitur Utama

### 🛒 Point of Sale (POS)

-   Antarmuka kasir yang intuitif dengan keranjang dinamis
-   Tambah sparepart dan jasa dalam satu transaksi
-   Diskon per transaksi
-   Cetak struk thermal
-   Penugasan mekanik per transaksi

### 📦 Manajemen Inventori

-   Tracking stok real-time
-   Peringatan stok minimum
-   Kategori produk dan jasa
-   SKU unik untuk setiap produk

### 🏍️ Tracking Kendaraan

-   Registrasi kendaraan dengan plat nomor unik
-   Riwayat servis lengkap per kendaraan
-   Pencarian berdasarkan plat nomor

### 👥 Manajemen Pelanggan

-   Database pelanggan
-   Kendaraan terhubung ke pelanggan
-   Riwayat transaksi pelanggan

### 📊 Laporan

-   Laporan penjualan harian/bulanan
-   Laporan stok dan inventori
-   Performa mekanik dengan perhitungan komisi

### 👤 Manajemen User

-   Role-based access control (Admin & Kasir)
-   Admin: Akses penuh
-   Kasir: Transaksi dan pelanggan

---

## 🚀 Instalasi

### Prasyarat

-   PHP >= 8.2
-   Composer
-   Node.js & NPM
-   MySQL >= 8.0

### Langkah Instalasi

```bash
# 1. Clone repository
git clone <repository-url>
cd pos_bengkel_coba

# 2. Install dependencies PHP
composer install

# 3. Install dependencies NPM
npm install

# 4. Copy file environment
cp .env.example .env

# 5. Generate application key
php artisan key:generate
```

### Konfigurasi Database

Edit file `.env` dan sesuaikan konfigurasi database:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=pos_bengkel
DB_USERNAME=root
DB_PASSWORD=your_password
```

### Migrasi & Seeding

```bash
# Jalankan migrasi dan seeder
php artisan migrate:fresh --seed
```

### Build Assets

```bash
# Untuk development
npm run dev

# Untuk production
npm run build
```

### Jalankan Server

```bash
php artisan serve
```

Akses aplikasi di: **http://localhost:8000**

---

## 🔐 Akun Default

| Role  | Email             | Password |
| ----- | ----------------- | -------- |
| Admin | admin@bengkel.com | password |
| Kasir | kasir@bengkel.com | password |

---

## 📖 Panduan Penggunaan

### Login

1. Buka aplikasi di browser
2. Masukkan email dan password
3. Klik **Login**

### Dashboard

Setelah login, Anda akan melihat:

-   Pendapatan hari ini dan bulan ini
-   Produk dengan stok menipis
-   Transaksi terbaru
-   Tombol cepat untuk transaksi baru

---

## 💰 Membuat Transaksi Baru

### Langkah 1: Pilih Pelanggan & Kendaraan

1. Klik **Transaksi Baru** di dashboard atau navigasi
2. Pilih pelanggan dari dropdown (opsional)
3. Pilih kendaraan (akan muncul setelah pelanggan dipilih)
4. Pilih mekanik yang bertugas

> 💡 Klik **+ Tambah Pelanggan Baru** jika pelanggan belum terdaftar

### Langkah 2: Tambah Item ke Keranjang

**Menambah Sparepart:**

1. Klik tab **Sparepart**
2. Cari produk menggunakan kotak pencarian
3. Klik produk untuk menambahkan ke keranjang
4. Gunakan tombol +/- untuk mengatur jumlah

**Menambah Jasa:**

1. Klik tab **Jasa / Layanan**
2. Pilih jasa yang diinginkan
3. Jasa akan ditambahkan ke keranjang

### Langkah 3: Proses Pembayaran

1. (Opsional) Masukkan diskon
2. Masukkan jumlah uang yang dibayarkan
3. Sistem akan menghitung kembalian otomatis
4. Klik **Proses Transaksi**

### Langkah 4: Cetak Struk

Setelah transaksi selesai:

1. Anda akan diarahkan ke halaman detail transaksi
2. Klik **Cetak** untuk mencetak struk

---

## 📦 Manajemen Master Data (Admin)

### Kategori

**Menu:** Master Data → Kategori

-   Kategori dibagi menjadi 2 tipe: **Produk** dan **Jasa**
-   Setiap produk/jasa harus masuk ke dalam kategori

### Produk (Sparepart)

**Menu:** Master Data → Produk / Sparepart

| Field        | Keterangan             |
| ------------ | ---------------------- |
| Kategori     | Kategori produk        |
| Nama         | Nama produk            |
| SKU          | Kode unik produk       |
| Harga Beli   | Harga modal            |
| Harga Jual   | Harga jual ke customer |
| Stok         | Jumlah stok saat ini   |
| Stok Minimum | Batas peringatan stok  |

### Jasa (Layanan)

**Menu:** Master Data → Jasa / Layanan

| Field    | Keterangan                        |
| -------- | --------------------------------- |
| Kategori | Kategori jasa                     |
| Nama     | Nama jasa                         |
| Harga    | Biaya jasa                        |
| Durasi   | Estimasi waktu pengerjaan (menit) |

### Mekanik

**Menu:** Master Data → Mekanik

| Field   | Keterangan                  |
| ------- | --------------------------- |
| Nama    | Nama mekanik                |
| Telepon | Nomor telepon               |
| Alamat  | Alamat                      |
| Komisi  | Persentase komisi dari jasa |

---

## 👥 Manajemen Pelanggan & Kendaraan

### Pelanggan

**Menu:** Pelanggan

-   Daftarkan pelanggan baru dengan nama, telepon, dan alamat
-   Lihat detail pelanggan beserta daftar kendaraan dan transaksinya

### Kendaraan

**Menu:** Kendaraan

-   Setiap kendaraan harus terhubung ke pelanggan
-   **Plat nomor bersifat unik** - tidak bisa didaftarkan 2x
-   Lihat riwayat servis lengkap di halaman detail kendaraan

### Mencari Riwayat Servis

1. Buka menu **Kendaraan**
2. Cari berdasarkan plat nomor
3. Klik kendaraan untuk melihat detail
4. Riwayat servis akan ditampilkan lengkap

---

## 📊 Laporan (Admin)

### Laporan Penjualan

**Menu:** Laporan → Laporan Penjualan

-   Filter berdasarkan rentang tanggal
-   Melihat total transaksi dan pendapatan
-   Breakdown pendapatan produk vs jasa
-   Produk dan jasa terlaris
-   Detail penjualan harian

### Laporan Stok

**Menu:** Laporan → Laporan Stok

-   Total nilai inventori
-   Daftar produk dengan stok menipis
-   Daftar produk habis

### Performa Mekanik

**Menu:** Laporan → Performa Mekanik

-   Jumlah transaksi per mekanik
-   Total pendapatan yang dihasilkan
-   Estimasi komisi

---

## ⚙️ Pengaturan Tambahan

### Mengubah Password

1. Klik nama user di kanan atas
2. Pilih **Profile**
3. Masukkan password baru
4. Klik **Save**

### Membatalkan Transaksi (Admin)

1. Buka detail transaksi
2. Klik **Batalkan Transaksi**
3. Stok produk akan dikembalikan otomatis

---

## 🏗️ Struktur Database

```
users           - Data user (admin/kasir)
mechanics       - Data mekanik
categories      - Kategori produk & jasa
products        - Data produk/sparepart
services        - Data jasa/layanan
customers       - Data pelanggan
vehicles        - Data kendaraan
transactions    - Data transaksi
transaction_items - Detail item transaksi
```

---

## 🔧 Troubleshooting

### Stok tidak berkurang saat transaksi

-   Pastikan produk memiliki stok yang cukup
-   Cek apakah transaksi berhasil dibuat (status completed)

### Tidak bisa login

-   Cek apakah sudah menjalankan `php artisan migrate:fresh --seed`
-   Cek apakah database sudah dikonfigurasi dengan benar

### CSS tidak tampil

-   Jalankan `npm run build` atau `npm run dev`
-   Clear cache: `php artisan view:clear`

### Error 500

-   Cek file `storage/logs/laravel.log` untuk detail error
-   Pastikan semua dependensi terinstal: `composer install`

---

## 📝 Lisensi

Proyek ini dibuat untuk keperluan internal bengkel motor.

---

## 🤝 Kontribusi

Untuk pengembangan lebih lanjut, silakan hubungi tim development.

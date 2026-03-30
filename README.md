# ShoppingShoes

Aplikasi E-commerce penjualan sepatu berbasis web yang dibangun menggunakan PHP Native dan MySQL. Aplikasi ini memiliki fitur lengkap dari sisi pelanggan, administrator, dan kurir pengiriman.

---

## 🚀 Fitur Utama

- **Sistem Multi-Role:** Terdapat 3 role utama di dalam aplikasi.
  - **Admin:** Manajemen katalog produk, manajemen pesanan, mengelola status pembayaran, dan melihat laporan penjualan.
  - **User (Pelanggan):** Melihat produk, keranjang belanja, checkout pesanan, fitur riwayat pesanan, dan membatalkan pesanan (dengan pengembalian stok otomatis).
  - **Kurir:** Manajemen tugas pengiriman barang dan riwayat pengiriman.
- **Peta Lokasi Interaktif:** Integrasi *Map Address Picker* (Leaflet.js) pada proses checkout untuk menentukan koordinat dan titik alamat pelanggan secara akurat.
- **Sistem Pembayaran:** Mendukung sistem pembayaran yang fleksibel (termasuk *Cash on Delivery* / COD).
- **Manajemen Stok Otomatis:** Perubahan stok saat ada pesanan atau saat pesanan dibatalkan (menggunakan *trigger* atau *handler* PHP).

## 🛠️ Teknologi yang Digunakan

- **Bahasa Pemrograman:** PHP (Native)
- **Database:** MySQL
- **Frontend:** HTML5, CSS3, JavaScript
- **Peta (Maps):** Leaflet.js
- **Environment:** Disarankan berjalan pada Laragon, XAMPP, atau AMP stack lainnya.

## 📁 Struktur Folder Proyek

```text
ShoppingShoes/
├── admin/          # Panel kontrol Administrator
├── users/          # Halaman portal untuk User/Pelanggan
├── courier/        # Halaman khusus untuk pihak Kurir
├── auth/           # Modul Autentikasi (Login & Register)
├── db/             # Skema database, file migrasi dan seeder SQL
├── includes/       # Komponen yang dapat digunakan ulang (header, footer, config dll)
├── assets/         # File statis (CSS, JS, Fonts, Images)
├── system/         # Logika dan fungsi inti sistem
├── laporan/        # Fitur untuk mencetak/melihat laporan pendapatan & penjualan
├── uploads/        # Direktori khusus file unggahan (gambar produk, dsb)
└── index.php       # Titik masuk utama (Main Entry Point)
```

## ⚙️ Panduan Instalasi (Development)

1. Pastikan Anda telah menginstal Web Server lokal seperti **Laragon** atau **XAMPP**.
2. *Clone* atau salin direktori proyek ini ke dalam folder document root `www/` (Laragon) atau `htdocs/` (XAMPP).
3. Buat database baru pada database manager Anda (misalnya phpMyAdmin atau HeidiSQL).
4. Lakukan *Import* database:
   - Masuk ke folder `db/` dan import file SQL yang tersedia (contoh: `database_v2.sql` atau urutan file `migration/seeder`).
5. Periksa konfigurasi koneksi database:
   - Cari dan sesuaikan file koneksi di dalam PHP (biasanya berada pada folder konfigurasi seperti `system/` atau `includes/`) pastikan *username*, *password*, dan *database name* sesuai dengan environment Anda.
6. Jalankan aplikasi pada browser:
   > `http://localhost/ShoppingShoes/`

## 📌 Catatan Tambahan

- Anda berpotensi perlu menjalankan skrip *trigger* database (`apply_trigger.php`) apabila stok belum berkurang secara otomatis atau terjadi penyesuaian logika database.

---
*Dibuat untuk keperluan Proyek E-commerce Pembelian Sepatu.*

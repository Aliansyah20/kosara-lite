# KOSARA (Kos Sahabat Rakyat)

Aplikasi web pengelolaan & penyewaan kos-kosan berbasis **Laravel 13** (PHP 8.3) + **MySQL/MariaDB** + **Bootstrap 5**.  
Referensi konsep: proyek KOSARA (`Z:\XAMPP\htdocs\kosara`), dibuat ulang dalam versi yang lebih ringan untuk kebutuhan UTS.

## Fitur

- **Landing page** publik: hero, statistik, katalog kos pilihan, pencarian.
- **Katalog kos** publik: filter nama/kota/tipe (putra/putri/campur), detail kos & daftar kamar.
- **Autentikasi multiuser**: register penghuni, login, logout.
- **Admin panel** (role `admin`): dashboard, CRUD Kos, CRUD Kamar, CRUD Kontrak Sewa, CRUD/Verifikasi Pembayaran, Laporan, daftar pengguna.
- **Transaksi (opsional/nilai tambah)**: pengajuan sewa (kontrak) + pencatatan & verifikasi pembayaran.
- **Reporting (opsional/nilai tambah)**: rekap okupansi, status kontrak, pendapatan per bulan, kos terisi terbanyak, kos per kota.
- **Validasi form** di sisi server (Request validation) + atribut HTML5.
- **Identitas mahasiswa** tampil di footer (halaman awal/landing).

## Akun demo

| Role | Username | Password |
|---|---|---|
| Admin (wajib) | `admin` | `Admin1234*` |
| Pemilik (contoh) | `pemilik` | `Pemilik1234` |
| Penghuni (contoh) | `penghuni` | `Penghuni1234` |

> Kredensial admin **jangan diubah** (sesuai ketentuan soal).

## Cara menjalankan (XAMPP / Windows)

### 1. Prasyarat
- PHP 8.2+ (disarankan 8.3), Composer
- MySQL/MariaDB (XAMPP) aktif

### 2. Siapkan database
Buat database MySQL bernama `kosara_lite` (utf8mb4), contoh via phpMyAdmin atau:

```sql
CREATE DATABASE kosara_lite CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 3. Konfigurasi
Salin `.env` (sudah disiapkan) dan sesuaikan jika perlu:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=kosara_lite
DB_USERNAME=root
DB_PASSWORD=
```

Atur identitas mahasiswa (wajib tampil di footer) di `.env`:

```env
STUDENT_NIM=ISI_NIM_ANDA
STUDENT_NAME="ISI_NAMA_ANDA"
STUDENT_CLASS="ISI_KELAS_ANDA"
```

### 4. Install & migrasi
```bash
composer install
php artisan key:generate   # jika APP_KEY kosong
php artisan migrate:fresh --seed
```

### 5. Jalankan
```bash
php artisan serve
```
Buka: http://127.0.0.1:8000

Atau lewat XAMPP Apache: letakkan folder di `htdocs` dan akses  
`http://localhost/kosara-lite/public` (pastikan `APP_URL` sesuai).

## Struktur data (CRUD)

- `kos` — data kos (nama, alamat, kota, tipe, fasilitas, status aktif)
- `rooms` — kamar per kos (nomor, ukuran, harga/bulan, ketersediaan)
- `contracts` — kontrak sewa (penyewa, kamar, tanggal, durasi, total, status)
- `payments` — pembayaran kontrak (jumlah, metode, tanggal, status verifikasi)
- `users` — pengguna (admin/pemilik/penghuni)

## Catatan
- Password di-hash (bcrypt). Admin dibuat melalui seeder.
- Status kontrak: pending → approved/rejected → completed. Saat approved, kamar ditandai terisi; saat completed/rejected, kamar kembali tersedia.
- Pembayaran dicatat dengan status pending lalu diverifikasi admin.

## Identitas (footer)
Identitas mahasiswa ditampilkan di footer seluruh halaman (termasuk landing page).  
Sumber nilai: `config/kosara.php` (membaca dari `.env`: `STUDENT_NIM`, `STUDENT_NAME`, `STUDENT_CLASS`).

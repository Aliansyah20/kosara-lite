# Materi PPT — KOSARA (Aplikasi Pengelolaan & Penyewaan Kos)

> Dokumen ini adalah **outline lengkap** untuk membuat PPT presentasi UTS.  
> Isi sudah disesuaikan dengan **ketentuan soal UTS (PDF)** dan **implementasi program KOSARA** di folder proyek ini.  
> Tanda **[SCREENSHOT]** = slide ini sebaiknya pakai screenshot. Lokasi halaman/komponen yang harus diambil sudah dituliskan.

---

## Slide 1 — Cover / Judul
**Judul:** KOSARA — Aplikasi Web Pengelolaan & Penyewaan Kos (Kos-kosan)  
**Subjudul:** Ujian Tengah Semester — Penerapan Teknologi Internet  
**Mata Kuliah:** Penerapan Teknologi Internet  
**Dosen:** Chrismikha Hardyanto, M.Kom (sesuai soal)

**Identitas Mahasiswa (Kelompok):**
- Muhamad Nauval Pamungkas — 10123022 — IF-9
- Muhammad Rizki Aliansyah — 10123041 — IF-9

**[SCREENSHOT]** Halaman landing `/` (bagian hero paling atas: logo/nama **KOSARA**, tagline “Temukan Kos, Temukan Kenyamanan.”, tombol “Cari Kos Sekarang”).

---

## Slide 2 — Agenda Presentasi
1. Latar belakang & tujuan
2. Kesesuaian dengan ketentuan UTS
3. Teknologi & arsitektur aplikasi
4. Desain database
5. Demo fitur utama (landing, login, CRUD, transaksi, laporan)
6. Validasi form & keamanan akses
7. Kesimpulan & pengembangan lanjutan

**[SCREENSHOT]** (Opsional) Halaman landing `/` tampilan penuh sebagai pembuka.

---

## Slide 3 — Latar Belakang
**Permasalahan:**
- Data kos, kamar, penyewa, kontrak, dan pembayaran sering dikelola manual (catatan/chat/spreadsheet terpisah).
- Risiko: data tidak rapi, sulit dicari, sulit direkap, dan rawan salah hitung/status kamar.
- Pemilik/admin butuh satu tempat untuk mengelola data; calon penghuni butuh katalog kos yang jelas.

**Solusi yang dibuat:**
- **KOSARA** (Kos Sahabat Rakyat): aplikasi web untuk pencarian, pengajuan sewa, dan pengelolaan kos.
- Fokus: data terpusat, CRUD mudah, status kontrak/pembayaran jelas, ada laporan ringkas.

**[SCREENSHOT]** Halaman landing `/` bagian “Kenapa memilih KOSARA?” (3 kartu fitur).

---

## Slide 4 — Tujuan Aplikasi
- Membangun aplikasi web berbasis framework Laravel.
- Mengelola data kos-kosan secara digital (CRUD) dan tersimpan di MySQL/MariaDB.
- Menyediakan halaman admin untuk mengelola data/konten.
- Menerapkan validasi form sesuai aturan bisnis.
- Menyediakan landing page sebagai halaman awal.
- Menampilkan identitas mahasiswa di footer halaman awal.
- (Nilai tambah) Menambahkan fitur transaksi (kontrak & pembayaran), reporting, dan multiuser.

**[SCREENSHOT]** Halaman landing `/` (bagian hero + statistik).

---

## Slide 5 — Kesesuaian dengan Ketentuan Soal UTS (Wajib)
| No | Ketentuan Soal | Implementasi KOSARA | Bukti Halaman/File |
|---|---|---|---|
| 1 | Aplikasi web berbasis framework | Laravel 13 (PHP 8.3) | `composer.json`, `routes/web.php` |
| 2 | Tema bebas | Pengelolaan & penyewaan kos-kosan | Landing `/` |
| 3 | CRUD + MySQL/MariaDB | CRUD Kos, Kamar, Kontrak, Pembayaran (MySQL) | `/admin/kos`, `/admin/kos/{id}/rooms`, `/admin/contracts`, `/admin/payments` |
| 4 | Data awal/master | Seeder data dummy/master | `database/seeders/DatabaseSeeder.php` |
| 5 | Bootstrap/CSS framework | Bootstrap 5 CDN + custom CSS | `public/css/kosara.css` |
| 6 | Login admin | Login role admin ke panel admin | `/login` → `/admin` |
| 7 | Kredensial admin wajib | `admin` / `Admin1234*` (tidak diubah) | Seeder + login |
| 8 | Validasi form | Request validation + HTML5 validation | Form create/edit/login/register |
| 9 | Identitas NIM/Nama/Kelas di footer halaman awal | Tampil di footer (landing juga) | Footer `/` |
| 10 | Landing page | Route `/` sebagai halaman awal | `/` |

**[SCREENSHOT]** Landing `/` scroll sampai footer (terlihat identitas 2 mahasiswa).

---

## Slide 6 — Fitur Nilai Tambah (Opsional)
| Fitur Opsional | Implementasi | Bukti |
|---|---|---|
| Transaksi | Pengajuan kontrak sewa + pencatatan pembayaran + verifikasi admin | `/sewa/{room}`, `/admin/contracts`, `/admin/payments`, `/my/payments` |
| Reporting | Laporan okupansi, status kontrak, pendapatan per bulan, kos terisi terbanyak, kos per kota | `/admin/reports` |
| Login multiuser | Register penghuni, login penghuni/admin, hak akses berbeda | `/register`, `/login`, `/dashboard`, `/my/contracts` |

**[SCREENSHOT]** Halaman laporan `/admin/reports` (menunjukkan fitur nilai tambah).

---

## Slide 7 — Teknologi yang Digunakan
- **Framework:** Laravel 13
- **Bahasa:** PHP 8.3
- **Database:** MySQL / MariaDB (XAMPP)
- **Frontend:** Blade Template, Bootstrap 5.3 (CDN), CSS custom
- **Auth:** Session login Laravel (`Auth::attempt`, middleware `auth`, middleware `admin`)
- **Server lokal:** XAMPP / `php artisan serve`
- **Dependency manager:** Composer

**File penting:**
- `routes/web.php` — definisi route publik/auth/admin
- `app/Http/Controllers/*` — logic aplikasi
- `app/Models/*` — model Eloquent
- `resources/views/*` — tampilan Blade
- `database/migrations/*` — struktur tabel
- `database/seeders/DatabaseSeeder.php` — data awal + akun admin

**[SCREENSHOT]** (Opsional) tampilan struktur folder proyek di VS Code.

---

## Slide 8 — Arsitektur & Alur Aplikasi
**Arsitektur:** MVC (Model - View - Controller) pada Laravel.

**Alur singkat:**
1. User membuka browser → route `/` (LandingController).
2. User melihat katalog kos (`/kos`) dan detail kamar (`/kos/{id}`).
3. User login/register (multiuser).
4. Penghuni mengajukan sewa kamar → kontrak status `pending`.
5. Admin login → kelola master data + setujui/tolak/selesaikan kontrak.
6. Pembayaran dicatat → admin verifikasi → tampil di laporan.

**Role pengguna:**
- **Admin:** kelola kos, kamar, kontrak, pembayaran, laporan, lihat user.
- **Penghuni (user):** daftar/login, lihat katalog, ajukan sewa, lihat kontrak/pembayaran sendiri.

**[SCREENSHOT]** Diagram sederhana (bisa dibuat di PPT): User → Landing/Katalog → Login → Admin Panel / Dashboard Penghuni.

---

## Slide 9 — Desain Database (Tabel)
**Database:** `kosara_lite` (MySQL/MariaDB, utf8mb4)

| Tabel | Fungsi | Kolom penting |
|---|---|---|
| `users` | akun admin & penghuni | name, username, email, password, role, phone |
| `kos` | data kos (master) | name, slug, address, city, type, facilities, is_active |
| `rooms` | data kamar per kos | kos_id, room_number, size, price_monthly, is_available |
| `contracts` | transaksi sewa | user_id, room_id, renter_name/phone/email, start_date, end_date, duration_months, total_price, status |
| `payments` | transaksi pembayaran | contract_id, amount, payment_method, paid_at, status, proof_note |

**[SCREENSHOT]** phpMyAdmin → database `kosara_lite` (daftar tabel) atau struktur tabel.

---

## Slide 10 — Relasi Database (ERD Sederhana)
**Relasi:**
- `users (1)` → `(N) kos` (pemilik/creator, opsional)
- `kos (1)` → `(N) rooms`
- `rooms (1)` → `(N) contracts`
- `users (1)` → `(N) contracts` (penghuni yang mengajukan)
- `contracts (1)` → `(N) payments`
- `users (1)` → `(N) payments` (created_by, opsional)

**Penjelasan bisnis:**
- Satu kos punya banyak kamar.
- Satu kamar bisa punya riwayat kontrak.
- Satu kontrak bisa punya banyak pembayaran (cicilan/bertahap).

**[SCREENSHOT]** (Opsional) ERD dari phpMyAdmin Designer / gambar ERD buatan sendiri.

---

## Slide 11 — Data Awal (Seeder)
**Data awal yang disiapkan (`DatabaseSeeder`):**

**Akun:**
- Admin: `admin` / `Admin1234*` (wajib soal)
- Pemilik: `pemilik` / `Pemilik1234`
- Penghuni: `penghuni` / `Penghuni1234`

**Data kos (3):**
- Kos Melati Putri (Bandung, putri)
- Kos Sahabat Putra (Bandung, putra)
- Kos Berkah Campur (Cimahi, campur)

**Data kamar:** total 10 kamar (harga 750.000–1.500.000/bulan)  
**Data transaksi contoh:** 1 kontrak approved + 2 pembayaran (1 verified, 1 pending)

**[SCREENSHOT]** Halaman `/kos` (katalog menampilkan data awal) atau phpMyAdmin tabel `users/kos/rooms`.

---

## Slide 12 — Landing Page (Halaman Awal Wajib)
**Route:** `/`  
**Controller:** `LandingController@index`

**Elemen halaman:**
- Navbar (Beranda, Cari Kos, Masuk/Daftar)
- Hero + CTA “Cari Kos Sekarang”
- Form pencarian cepat
- Statistik real-time (jumlah kos, kamar, tersedia, kota)
- Section keunggulan KOSARA
- Kartu kos pilihan (data dari database)
- CTA masuk admin
- **Footer identitas mahasiswa (NIM, Nama, Kelas)**

**[SCREENSHOT 1]** Landing `/` bagian atas (hero).  
**[SCREENSHOT 2]** Landing `/` bagian footer (identitas mahasiswa terlihat jelas).

---

## Slide 13 — Katalog & Detail Kos (Publik)
**Route:**
- `/kos` — daftar katalog kos + filter
- `/kos/{kos}` — detail kos + daftar kamar

**Fitur katalog:**
- Pencarian nama/alamat/kota
- Filter tipe kos: putra/putri/campur
- Filter kota
- Pagination
- Tampilan harga mulai, jumlah kamar tersedia

**Fitur detail kos:**
- Info kos (alamat, kota, tipe, deskripsi, fasilitas)
- Daftar kamar (nomor, ukuran, harga/bulan, status tersedia/terisi)
- Tombol “Sewa” (jika kamar tersedia)

**[SCREENSHOT 1]** Halaman katalog `/kos` dengan filter.  
**[SCREENSHOT 2]** Halaman detail kos `/kos/1` (daftar kamar).

---

## Slide 14 — Login & Multiuser (Wajib + Nilai Tambah)
**Route:**
- `GET/POST /login` — login
- `GET/POST /register` — registrasi penghuni
- `POST /logout` — logout
- `GET /dashboard` — dashboard user (penghuni/admin)

**Akun admin (wajib soal):**
- Username: `admin`
- Password: `Admin1234*`

**Hak akses:**
- Guest: landing, katalog, detail kos, login/register
- Penghuni login: dashboard, ajukan sewa, lihat kontrak/pembayaran sendiri
- Admin: semua fitur admin panel (`/admin/*`)

**[SCREENSHOT 1]** Halaman login `/login`.  
**[SCREENSHOT 2]** Halaman register `/register`.  
**[SCREENSHOT 3]** (Opsional) setelah login admin diarahkan ke `/admin`.

---

## Slide 15 — Dashboard Admin
**Route:** `/admin` (middleware `auth` + `admin`)  
**Controller:** `Admin\DashboardController@index`

**Informasi yang ditampilkan:**
- Total kos, total kamar, kamar kosong
- Kontrak pending, kontrak aktif
- Pembayaran pending
- Pendapatan (pembayaran verified)
- Jumlah pengguna
- Tabel kontrak terbaru & pembayaran terbaru
- Shortcut: tambah kos, tambah kontrak, tambah pembayaran, lihat laporan

**[SCREENSHOT]** Dashboard admin `/admin`.

---

## Slide 16 — CRUD 1: Data Kos (Admin)
**Route utama:** `/admin/kos` (resource)

| Operasi | Route | Keterangan |
|---|---|---|
| Create | `GET/POST /admin/kos/create` | Tambah kos baru |
| Read | `GET /admin/kos` | Daftar kos + jumlah kamar |
| Update | `GET/PUT /admin/kos/{kos}/edit` | Edit data kos |
| Delete | `DELETE /admin/kos/{kos}` | Hapus kos |

**Field:** nama, alamat, kota, tipe, telepon, URL thumbnail, deskripsi, fasilitas, status aktif.  
**Validasi:** nama min 3, alamat/kota/tipe wajib, tipe harus putra/putri/campur, telepon format valid, thumbnail harus URL valid.

**[SCREENSHOT 1]** Daftar kos `/admin/kos`.  
**[SCREENSHOT 2]** Form tambah kos `/admin/kos/create`.  
**[SCREENSHOT 3]** (Opsional) form edit kos `/admin/kos/{id}/edit`.

---

## Slide 17 — CRUD 2: Data Kamar (Admin)
**Route utama:** nested di bawah kos (`/admin/kos/{kos}/rooms`)

| Operasi | Route | Keterangan |
|---|---|---|
| Create | `GET/POST /admin/kos/{kos}/rooms/create` | Tambah kamar |
| Read | `GET /admin/kos/{kos}/rooms` | Daftar kamar per kos |
| Update | `GET/PUT /admin/kos/{kos}/rooms/{room}/edit` | Edit kamar |
| Delete | `DELETE /admin/kos/{kos}/rooms/{room}` | Hapus kamar |

**Field:** nomor kamar, ukuran, harga/bulan, fasilitas, status tersedia.  
**Validasi:** nomor kamar wajib & **unik per kos**, harga wajib numerik (>= 0).

**[SCREENSHOT 1]** Daftar kamar `/admin/kos/1/rooms`.  
**[SCREENSHOT 2]** Form tambah kamar `/admin/kos/1/rooms/create`.

---

## Slide 18 — CRUD 3: Kontrak Sewa / Transaksi (Admin + User)
**Admin route:** `/admin/contracts` (resource + aksi status)  
**User route:** `/sewa/{room}`, `/my/contracts`

| Operasi / Aksi | Route | Keterangan |
|---|---|---|
| User ajukan sewa | `GET/POST /sewa/{room}` | Buat kontrak pending |
| Read (admin) | `GET /admin/contracts` | Daftar + filter status/cari penyewa |
| Read detail | `GET /admin/contracts/{contract}` | Detail kontrak + pembayaran |
| Update | `GET/PUT /admin/contracts/{contract}/edit` | Edit kontrak |
| Delete | `DELETE /admin/contracts/{contract}` | Hapus kontrak |
| Approve/Reject/Complete | `POST /admin/contracts/{id}/...` | Ubah status kontrak |

**Aturan bisnis:**
- Total harga = harga kamar/bulan × durasi.
- End date dihitung otomatis dari start date + durasi.
- Kontrak disetujui → kamar jadi **terisi**.
- Kontrak ditolak/selesai → kamar jadi **tersedia** kembali.

**[SCREENSHOT 1]** Form sewa `/sewa/{room_id}` (user).  
**[SCREENSHOT 2]** Daftar kontrak admin `/admin/contracts`.  
**[SCREENSHOT 3]** Detail kontrak `/admin/contracts/1` (aksi setujui/tolak/selesai).

---

## Slide 19 — CRUD 4: Pembayaran / Transaksi (Admin + User)
**Admin route:** `/admin/payments`  
**User route:** `/my/payments`

| Operasi / Aksi | Route | Keterangan |
|---|---|---|
| Create (admin) | `GET/POST /admin/payments/create` | Catat pembayaran |
| Create (user) | `POST /my/payments` | User catat pembayaran kontraknya |
| Read | `GET /admin/payments` / `/my/payments` | Riwayat pembayaran |
| Update | `GET/PUT /admin/payments/{payment}/edit` | Edit pembayaran |
| Delete | `DELETE /admin/payments/{payment}` | Hapus pembayaran |
| Verify/Reject | `POST /admin/payments/{id}/verify|reject` | Verifikasi admin |

**Field:** kontrak, jumlah, metode (tunai/transfer/qris/e-wallet), tanggal bayar, catatan/bukti, status.  
**Validasi:** kontrak wajib ada, jumlah numerik minimal 1, metode harus valid.

**[SCREENSHOT 1]** Daftar pembayaran admin `/admin/payments`.  
**[SCREENSHOT 2]** Form catat pembayaran `/admin/payments/create`.  
**[SCREENSHOT 3]** (Opsional) halaman “Pembayaran Saya” `/my/payments`.

---

## Slide 20 — Reporting / Laporan (Nilai Tambah)
**Route:** `/admin/reports`  
**Controller:** `Admin\ReportController@index`

**Isi laporan:**
- Ringkasan: total kos, total kamar, kamar tersedia/terisi, tingkat okupansi
- Status kontrak: pending, approved, completed, rejected
- Pendapatan terverifikasi, pembayaran pending, nilai sewa aktif/selesai
- **Pendapatan per bulan** (dari pembayaran verified)
- Kos dengan kamar terisi terbanyak
- Rekap jumlah kos per kota

**Manfaat:** admin bisa memantau performa kos dan keuangan secara cepat.

**[SCREENSHOT]** Halaman laporan `/admin/reports` (full page / bagian tabel ringkasan + pendapatan per bulan).

---

## Slide 21 — Validasi Form (Wajib)
**Validasi diterapkan di server-side (Laravel Request validation) + bantuan HTML5.**

| Form | Contoh aturan validasi |
|---|---|
| Login | username wajib, password wajib |
| Register | name wajib, username unik (alpha_dash), email unik (opsional), password min 8 + huruf + angka + konfirmasi |
| Kos | name min 3, address/city/type wajib, type harus putra/putri/campur, phone/thumbnail format valid |
| Kamar | room_number wajib & unik per kos, price_monthly numerik >= 0 |
| Kontrak | room wajib ada, renter_name min 3, phone wajib format valid, start_date valid, duration 1–36 bulan |
| Pembayaran | contract wajib ada, amount numerik min 1, payment_method wajib (tunai/transfer/qris/e_wallet) |

**Contoh pesan error:** “Nama kos wajib diisi.”, “Nomor kamar sudah ada di kos ini.”, “Konfirmasi password tidak cocok.”, dll.

**[SCREENSHOT 1]** Contoh validasi gagal di form login/register (field kosong/password tidak cocok).  
**[SCREENSHOT 2]** Contoh validasi gagal di form admin (kos/kamar/kontrak).

---

## Slide 22 — Keamanan & Kontrol Akses
- Password disimpan **hash** (bcrypt / Laravel Hash), bukan plain text.
- CSRF protection (`@csrf`) pada semua form POST/PUT/DELETE.
- Middleware `auth` untuk halaman yang butuh login.
- Middleware `admin` untuk membatasi `/admin/*` hanya role admin.
- User biasa tidak bisa akses admin panel.
- Aksi sensitif (hapus) memakai konfirmasi (`confirm()`).
- Route model binding & validasi input untuk mencegah data tidak valid.

**[SCREENSHOT]** (Opsional) coba akses `/admin` saat belum login (redirect ke `/login`) atau tampilan login.

---

## Slide 23 — Halaman/Route Penting untuk Demo
**Publik:**
- `/` — Landing page
- `/kos` — Katalog kos
- `/kos/{id}` — Detail kos

**Auth:**
- `/login` — Login (admin/penghuni)
- `/register` — Register penghuni

**User (penghuni):**
- `/dashboard` — Dashboard user
- `/sewa/{room_id}` — Ajukan sewa
- `/my/contracts` — Kontrak saya
- `/my/payments` — Pembayaran saya

**Admin:**
- `/admin` — Dashboard admin
- `/admin/kos` — CRUD kos
- `/admin/kos/{kos_id}/rooms` — CRUD kamar
- `/admin/contracts` — transaksi kontrak
- `/admin/payments` — transaksi pembayaran
- `/admin/reports` — laporan
- `/admin/users` — daftar pengguna

**[SCREENSHOT]** (Opsional) halaman browser dengan URL bar terlihat.

---

## Slide 24 — Skenario Demo Presentasi (Step-by-step)
1. **Buka landing** `/` → tunjukkan hero, statistik, dan footer identitas mahasiswa.
2. **Buka katalog** `/kos` → filter kos, buka detail `/kos/1`.
3. **Login admin** `/login` dengan `admin` / `Admin1234*`.
4. **Dashboard admin** `/admin` → jelaskan ringkasan data.
5. **CRUD Kos** `/admin/kos` → tambah/edit/hapus (tunjukkan validasi).
6. **CRUD Kamar** `/admin/kos/{id}/rooms` → tambah kamar.
7. **Transaksi**: buka `/admin/contracts` dan `/admin/payments` (setujui/verifikasi).
8. **Laporan** `/admin/reports`.
9. **Multiuser (opsional)**: login sebagai penghuni → ajukan sewa `/kos/1` → cek `/my/contracts`.

**[SCREENSHOT]** Tidak wajib (slide panduan).

---

## Slide 25 — Kendala & Pengembangan Selanjutnya
**Kendala/pembatasan saat ini:**
- Upload bukti pembayaran masih berupa catatan teks (belum file upload).
- Belum ada notifikasi real-time (email/WA).
- Peta/lokasi kos belum terintegrasi.
- Role pemilik kos masih sederhana.

**Pengembangan selanjutnya:**
- Upload bukti pembayaran (gambar/PDF).
- Dashboard khusus pemilik kos.
- Notifikasi status kontrak/pembayaran.
- Filter harga/lokasi lanjutan + peta.
- Export laporan ke PDF/Excel.

**[SCREENSHOT]** (Opsional) halaman laporan `/admin/reports` sebagai dasar pengembangan.

---

## Slide 26 — Kesimpulan
- KOSARA adalah aplikasi web pengelolaan & penyewaan kos berbasis **Laravel + MySQL**.
- Kebutuhan wajib UTS terpenuhi: framework, CRUD, database, data awal, login admin, validasi, landing page, identitas footer.
- Fitur nilai tambah juga ada: **transaksi** (kontrak & pembayaran), **reporting**, dan **multiuser**.
- Aplikasi dapat dijalankan lokal melalui XAMPP/Artisan dan siap didemokan.

**[SCREENSHOT]** Landing `/` atau Dashboard Admin `/admin` sebagai penutup.

---

## Slide 27 — Penutup
**Terima kasih**

**Kelompok:**
- Muhamad Nauval Pamungkas — 10123022 — IF-9
- Muhammad Rizki Aliansyah — 10123041 — IF-9

**Kredensial demo (sesuai soal):** `admin` / `Admin1234*`  
**URL lokal:** `http://127.0.0.1:8000/`

**[SCREENSHOT]** (Opsional) landing page.

---

## Lampiran A — Checklist Screenshot untuk PPT
Gunakan checklist ini saat mengambil screenshot:

### Wajib / utama
- [ ] `/` Landing page (hero atas)
- [ ] `/` Landing page (footer identitas NIM/Nama/Kelas)
- [ ] `/login` Halaman login admin
- [ ] `/admin` Dashboard admin (setelah login admin)
- [ ] `/admin/kos` Daftar data kos (Read)
- [ ] `/admin/kos/create` Form tambah kos (Create)
- [ ] `/admin/kos/{id}/edit` Form edit kos (Update) *(atau tampilkan tombol edit/hapus)*
- [ ] `/admin/kos/{kos_id}/rooms` Daftar kamar
- [ ] `/admin/kos/{kos_id}/rooms/create` Form tambah kamar
- [ ] `/admin/contracts` Daftar kontrak/transaksi
- [ ] `/admin/payments` Daftar pembayaran/transaksi
- [ ] `/admin/reports` Laporan/reporting

### Pendukung (sangat disarankan)
- [ ] `/register` Halaman register (multiuser)
- [ ] `/kos` Katalog publik
- [ ] `/kos/1` Detail kos + kamar
- [ ] `/sewa/{room_id}` Form pengajuan sewa (user)
- [ ] `/admin/contracts/{id}` Detail kontrak + aksi approve/reject/complete
- [ ] `/admin/payments/create` Form catat pembayaran
- [ ] `/my/contracts` Kontrak saya (user)
- [ ] `/my/payments` Pembayaran saya (user)
- [ ] Contoh validasi error (login/kos/kamar/kontrak)
- [ ] phpMyAdmin: tabel database `kosara_lite`

### Catatan pengambilan screenshot
- Gunakan resolusi browser yang rapi (mis. 1366x768 atau 1440px width).
- Pastikan **nama aplikasi KOSARA** dan **footer identitas** terlihat pada screenshot landing.
- Untuk demo admin, login dulu dengan `admin` / `Admin1234*`.
- Untuk demo user, login dengan akun `penghuni` atau daftar akun baru.
- Jika data kosong, jalankan `php artisan migrate:fresh --seed`.

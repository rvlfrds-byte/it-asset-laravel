# IT Asset Hub — Laravel 12

Project **Web IT Asset Management** menggunakan Laravel 12, database MySQL/MariaDB, dan Blade + CSS bawaan (tidak membutuhkan NPM). Cocok untuk latihan atau prototype di **Laragon**.

## Fitur

- Login berbasis session Laravel, logout, proteksi CSRF, dan throttle percobaan login.
- **RBAC** (role-based access control): Admin / Staff IT / Viewer.
- CRUD aset IT dengan kode aset unik, tipe (hardware/software/layanan), kategori, brand, model, nomor serial referensi, supplier, departemen, lokasi, PIC, harga, status, dan catatan.
- Warranty mulai/berakhir dan subscription mulai/berakhir; satu aset dapat mempunyai keduanya.
- **Dashboard pengingat** warranty dan subscription yang berakhir dalam **30/60/90 hari**, serta daftar yang sudah expired.
- **Dashboard interaktif**: klik angka "Akan Berakhir" atau "Sudah Expired" untuk membuka daftar aset sesuai status, lalu klik Warranty/Subscription untuk memisahkan jenis peringatan.
- Klik **nama aset** pada tabel dashboard untuk membuka **Daftar Aset IT** yang terfilter pada aset dan jenis peringatannya; tombol **Detail** tetap membuka detail aset.
- Filter daftar aset mencakup jenis warranty/subscription, periode 30/60/90 hari, dan tautan untuk menampilkan seluruh aset dalam kategori.
- Perhitungan pengingat otomatis berdasarkan tanggal hari ini (zona waktu `Asia/Jakarta`); tidak perlu cron.
- Pencarian aset, filter tipe/status/masa berlaku, pagination, detail aset, dan manajemen pengguna.
- Seeder 3 user dan 13 aset **data demonstrasi**.

## Kompatibilitas

- PHP **8.2 atau lebih baru**, Composer 2, MySQL / MariaDB.
- Laravel **12.x** (`composer install` akan mengunduh dependensi). Laravel 12 didukung pembaruan keamanan sampai Februari 2027.
- Untuk Windows gunakan Laragon Terminal atau PowerShell pada direktori project.
- Tidak membutuhkan `npm install`, Bootstrap CDN, atau starter-kit login: authentication ditulis native di project ini.

## Panduan instalasi untuk Laragon (Windows)

1. Ekstrak ZIP lalu pindahkan folder `it-asset-laravel` ke `C:\laragon\www\it-asset-laravel`.
2. Buka **Laragon**, klik **Start All** untuk menjalankan Apache/Nginx dan MySQL. Pastikan PHP >= 8.2 dan Composer terpasang.
3. Buat database kosong bernama `it_asset` melalui HeidiSQL/phpMyAdmin, atau jalankan file `database/create_database.sql`.
4. Buka Terminal Laragon, jalankan satu per satu:

   ```powershell
   cd C:\laragon\www\it-asset-laravel
   composer install
   Copy-Item .env.example .env
   php artisan key:generate
   ```

   Untuk Terminal **CMD** (bukan PowerShell), gunakan `copy .env.example .env`.

5. Pastikan isi `.env` sesuai dengan konfigurasi MySQL Laragon:

   ```dotenv
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=it_asset
   DB_USERNAME=root
   DB_PASSWORD=
   ```

   Ubah DB_USERNAME/DB_PASSWORD bila kredensial MySQL Anda berbeda.

6. Buat tabel dan data demo:

   ```powershell
   php artisan migrate --seed
   php artisan serve --host=127.0.0.1 --port=8000
   ```

7. Buka **http://127.0.0.1:8000/login** di browser. Jangan menutup terminal `serve` selama aplikasi digunakan.

**Catatan:** Folder Laravel biasanya dipublikasikan dengan document root yang diarahkan ke folder `public`, bukan akar project. Untuk Laragon auto virtual host, jika `http://it-asset-laravel.test` tidak berfungsi, gunakan `php artisan serve` atau set document root ke `C:\laragon\www\it-asset-laravel\public`.

## Akun demo

| Role | Email | Password (default lokal) |
| --- | --- | --- |
| Admin | `admin@asset.local` | `Admin123!` |
| Staff IT | `staff@asset.local` | `Admin123!` |
| Viewer | `viewer@asset.local` | `Admin123!` |

Password demonstrasi dibaca dari `DEMO_PASSWORD` di `.env` **saat seeder pertama kali membuat akun**. Jangan gunakan kredensial demo pada sistem internet/produksi! Login sebagai Admin, buka **Manajemen User**, lalu ganti password seluruh akun atau buat akun baru dan nonaktifkan akun demo.

## Matriks hak akses

| Hak akses | Admin | Staff IT | Viewer |
| --- | :---: | :---: | :---: |
| Login & Dashboard | ✓ | ✓ | ✓ |
| Lihat daftar/detail aset | ✓ | ✓ | ✓ |
| Tambah aset | ✓ | ✓ | — |
| Edit aset | ✓ | ✓ | — |
| Hapus aset | ✓ | ✓ | — |
| Tambah/edit/hapus user | ✓ | — | — |

RBAC ditegakkan lewat middleware **`app/Http/Middleware/EnsureRole.php`** yang didaftarkan melalui alias `role` di **`bootstrap/app.php`** (struktur Laravel 11/12). Aplikasi ini **tidak memerlukan file `app/Http/Middleware/Authenticate.php`** untuk memakai middleware `auth` bawaan Laravel. Menu tersembunyi hanya untuk UX; **akses URL langsung juga diblokir server dengan HTTP 403**.

## Cara penggunaan dashboard

- Buka **Dashboard** dan pilih periode **30, 60, atau 90 hari**.
- “Akan Berakhir” menghitung **kejadian akhir masa berlaku** (warranty dan subscription). Bila satu aset memiliki dua tanggal, ia dapat dihitung dua kali sebagai dua pengingat.
- “Sudah Expired” menghitung seluruh kejadian yang tanggal akhirnya **sebelum hari ini**, terlepas dari periode pilihan.
- Tanggal tepat **hari ini** termasuk **Akan Berakhir**, dengan label *Hari ini*.
- Aset berstatus **Pensiun / Nonaktif** tidak muncul pada pengingat, tetapi tetap tersimpan pada daftar inventaris.
- Klik kartu **Akan Berakhir** untuk melihat daftar aset dengan masa berlaku dalam periode dashboard **30/60/90 hari**. Klik **Sudah Expired** untuk melihat semua aset yang masa berlakunya telah lewat.
- Di bawah masing-masing kartu, klik **Warranty (jumlah)** atau **Subscription (jumlah)** untuk daftar khusus salah satu kategori.
- Klik **nama aset** dalam tabel peringatan agar halaman Daftar Aset hanya menampilkan aset yang diklik dan sesuai jenis pengingat. Untuk menampilkan semua aset pada kategori itu, klik **Lihat semua aset dalam kategori**. Tombol **Detail** tetap membuka halaman detail aset.
- Di halaman Daftar Aset, filter **Masa berlaku**, **Jenis masa berlaku** dan **Periode akan berakhir** dapat diubah secara mandiri.
- Angka pada dashboard adalah jumlah **kejadian** (warranty dan subscription bisa dihitung terpisah untuk satu aset), sedangkan jumlah pada daftar aset adalah jumlah **aset unik**. Karena itu nilainya dapat berbeda jika satu aset mengalami kedua jenis kejadian.
- Mengubah tanggal warranty/subscription lewat halaman Edit Aset akan memperbarui status pada refresh halaman dashboard.
- Dashboard hanya menampilkan pengingat **di aplikasi**; **belum mengirim email/WhatsApp otomatis**.

## Struktur utama

```text
app/
  Http/Controllers/Auth/LoginController.php
  Http/Controllers/AssetController.php
  Http/Controllers/DashboardController.php
  Http/Controllers/UserController.php
  Http/Middleware/EnsureRole.php
  Models/{Asset,User}.php
bootstrap/app.php
config/
database/migrations/
database/seeders/DatabaseSeeder.php
public/css/app.css
resources/views/
  auth/login.blade.php
  dashboard/index.blade.php
  assets/{index,create,edit,show,_form}.blade.php
  users/{index,create,edit,_form}.blade.php
routes/web.php
```

## Pengujian & reset

Jika tersedia ekstensi PHP `pdo_sqlite` dan semua dependensi telah terpasang, jalankan:

```powershell
php artisan test
```

Untuk memulai ulang database **lokal** dengan semua data contoh (ini **menghapus semua data aset/user**):

```powershell
php artisan migrate:fresh --seed
```

Mengatasi error umum:

- **`Class ... not found` / `vendor/autoload.php` missing:** jalankan `composer install` pada folder project.
- **`No application encryption key has been specified`:** `php artisan key:generate`.
- **`SQLSTATE[HY000] [1049] Unknown database 'it_asset'`:** buat database `it_asset` dahulu.
- **`could not find driver`:** aktifkan ekstensi `pdo_mysql` pada PHP yang dipilih Laragon, lalu restart terminal/webserver.
- **`Access denied for user 'root'`:** perbaiki username/password database di `.env`, jalankan `php artisan config:clear`.
- **`403` saat mengakses halaman edit:** akun Viewer memang hanya mempunyai akses baca.
- **`419 Page Expired`:** periksa session cookie, APP_URL dan key. Login ulang, cek permission folder `storage/framework/sessions`.
- **`404` pada URL aset:** pastikan server memakai Laravel `public/index.php` (paling mudah: `php artisan serve`).

## Keamanan sebelum implementasi produksi

Project ini adalah starter/demo yang membutuhkan hardening sebelum dijadikan sistem produksi: ubah semua akun/password demo, batasi jaringan, gunakan HTTPS, set `APP_ENV=production`, `APP_DEBUG=false`, `SESSION_SECURE_COOKIE=true`, backup database, logging/audit perubahan, pengujian tambahan, dan patch Laravel reguler. Field serial/license hanya untuk nomor referensi; **jangan simpan license key rahasia, password atau token aktivasi asli dalam teks biasa**.

## Catatan teknis

- Dependensi Composer **tidak disertakan** di ZIP, sesuai pola source Laravel normal. Install dengan `composer install` pada komputer lokal berinternet.
- Kode sumber dan sintaks PHP dapat divalidasi tanpa vendor; fungsi runtime memerlukan instalasi Composer + MySQL.
- License: MIT (kode starter project).

## Update dashboard klik → daftar aset (10 November 2026)

Untuk pengguna yang **sudah menjalankan project sebelumnya** dan memiliki data inventaris:

1. **Backup** terlebih dahulu database MySQL `it_asset` dan folder project (termasuk `.env`).
2. File perubahan utama: `app/Http/Controllers/DashboardController.php`, `app/Http/Controllers/AssetController.php`, `resources/views/dashboard/index.blade.php`, `resources/views/assets/index.blade.php`, dan `public/css/app.css`.
3. **Jangan** menimpa `.env` atau menjalankan `php artisan migrate:fresh --seed` karena akan menghapus data yang ada. Update ini tidak membutuhkan migrasi database.
4. Setelah mengganti file, jalankan `php artisan optimize:clear` dari CMD Laragon kemudian refresh browser (`Ctrl+F5`).
5. Contoh URL: `/assets?expiry=expired&expiry_type=warranty` atau `/assets?expiry=soon&expiry_type=subscription&days=60`. Link pada dashboard membentuk URL secara otomatis.

Konfigurasi `config/database.php` juga sudah disesuaikan untuk Laragon dengan opsi SSL MySQL kosong sehingga tidak menggunakan konstanta PDO SSL lama yang deprecated. Bila memakai koneksi MySQL SSL di server lain, sesuaikan kembali konfigurasi certificate sesuai kebutuhan server tersebut.


## Versi 3 — Log History / Audit Trail (14 November 2026)

Modul Audit Trail mencatat aksi tambah, edit, dan hapus data **assets** dan **users** yang dilakukan melalui web controller. Hanya **Admin** dapat membuka `/audit-logs`, meskipun tindakan Staff IT pada aset tetap tercatat. Detail riwayat berisi pelaku, waktu, jenis tindakan, nama objek, IP, dan daftar field yang berubah (sebelum/sesudah). Informasi password atau hash tidak pernah disimpan ke audit trail.

Untuk aplikasi yang sudah terinstal, pasang patch dan jalankan `php artisan migrate` serta `php artisan optimize:clear` — **jangan** gunakan `migrate:fresh`. Riwayat dimulai setelah fitur diaktifkan dan tidak merekam perubahan langsung via SQL/seeder.

Lihat juga `PANDUAN_UPDATE_LOG_HISTORY.txt` pada paket patch.


## Versi 3 — Log History / Audit Trail (14 November 2026)

Modul Audit Trail mencatat aksi tambah, edit, dan hapus data **assets** dan **users** yang dilakukan melalui web controller. Hanya **Admin** dapat membuka `/audit-logs`, meskipun tindakan Staff IT pada aset tetap tercatat. Detail riwayat berisi pelaku, waktu, jenis tindakan, nama objek, IP, dan daftar field yang berubah (sebelum/sesudah). Informasi password atau hash tidak pernah disimpan ke audit trail.

Untuk aplikasi yang sudah terinstal, pasang patch dan jalankan `php artisan migrate` serta `php artisan optimize:clear` — **jangan** gunakan `migrate:fresh`. Riwayat dimulai setelah fitur diaktifkan dan tidak merekam perubahan langsung via SQL/seeder.

Lihat juga `PANDUAN_UPDATE_LOG_HISTORY.txt` pada paket patch.

# Jasa Service AC: Case 17 - Jasa Service AC

> Asesmen Kompetensi Pengembang Web (Web Developer) | LSP UMDP | Batch 8
> Asesor: Ahmad Farisi, M.Kom.

## Identitas Asesi

| | |
|---|---|
| Nama | Ivan Armando Jauhari |
| NPM | 2327250028 |
| Case | 17: Jasa Service AC |

## Deskripsi Aplikasi

**ServiceAC** adalah aplikasi web pemesanan jasa service AC berbasis Laravel 12.
Aplikasi menghubungkan **Pelanggan** yang membutuhkan perawatan AC (cuci, isi freon,
bongkar pasang, perbaikan, maintenance rutin) dengan **Admin** yang memverifikasi
pendaftaran akun, pemesanan, dan pembayaran.

Studi kasus ini memodelkan proses bisnis end-to-end: pelanggan mendaftar akun
→ admin verifikasi → pelanggan melakukan pemesanan jasa service → admin
memverifikasi dan memberi estimasi biaya → pelanggan membayar sesuai estimasi →
admin memverifikasi pembayaran → pesanan dikerjakan → selesai.

## Fitur Utama

**Pelanggan**
- [x] Pendaftaran akun dan melihat status pendaftaran (pending / approved / rejected)
- [x] Login & logout
- [x] Pemesanan jasa service AC lengkap dengan upload foto kondisi AC
- [x] Melihat daftar & detail status pemesanan
- [x] Pembatalan pemesanan yang masih pending
- [x] Konfirmasi pembayaran menggunakan nominal estimasi admin dan upload bukti
- [x] Melihat daftar pengumuman (lengkap dengan gambar & video YouTube)
- [x] Melihat foto pilihan layanan dan video panduan lokal di halaman beranda

**Admin**
- [x] Login & logout
- [x] Verifikasi pendaftaran akun pelanggan (terima/tolak + alasan)
- [x] Verifikasi pemesanan jasa service (terima dengan estimasi biaya / tolak)
- [x] Mengubah status pesanan sesuai alur: disetujui → dikerjakan → selesai; pekerjaan dimulai setelah pembayaran disetujui
- [x] Verifikasi pembayaran (terima/tolak + catatan)
- [x] CRUD pengumuman (tambah, ubah, hapus, draft/publish)

**Fitur Umum**
- [x] Autentikasi & otorisasi berbasis role (middleware `role:admin|customer`)
- [x] Alert Bootstrap untuk status pembayaran (menunggu, disetujui, ditolak), alasan penolakan, dan kirim ulang konfirmasi
- [x] Multimedia: gambar & video YouTube pada pengumuman, foto layanan dan video MP4 lokal di beranda
- [x] Halaman error kustom 403 / 404

## Spesifikasi Teknis

| Komponen | Versi / Keterangan |
|---|---|
| PHP | ^8.2 |
| Laravel | ^12.0 (terpasang: 12.74.0) |
| Database | MySQL 5.7+ / 8.x (4 tabel domain: `users`, `announcements`, `orders`, `payments`) |
| Framework CSS | Bootstrap 5.3.3 (via CDN) + Bootstrap Icons 1.11.3 |
| Multimedia | Upload gambar (Laravel Storage), embed YouTube pengumuman, foto layanan & video MP4 lokal di beranda |
| VCS | Git & GitHub |

## Struktur Database

Minimal 4 tabel domain (di luar tabel sistem Laravel):

| Tabel | Kolom Utama | Keterangan |
|---|---|---|
| `users` | id, name, email, password, **role, phone, address, status, rejection_reason** | Menyimpan admin & customer. Kolom `status` menandai verifikasi akun. |
| `announcements` | id, title, content, image, video_url, is_published, created_by | Pengumuman yang dikelola admin. |
| `orders` | id, order_code, user_id, service_type, ac_brand, ac_unit_count, problem_description, service_address, scheduled_at, ac_photo, estimated_cost, status, admin_note | Pemesanan jasa service. |
| `payments` | id, order_id, user_id, amount, payment_method, bank_name, account_number, payment_proof, status, admin_note, paid_at | Konfirmasi pembayaran untuk setiap order. |

Relasi:
- `User` *hasMany* `Order` / `Payment` / `Announcement`
- `Order` *belongsTo* `User`, *hasOne* `Payment`
- `Payment` *belongsTo* `Order`, *belongsTo* `User`
- `Announcement` *belongsTo* `User` (author)

## Instalasi

### Persyaratan

- PHP 8.2 atau lebih tinggi (ekstensi: `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`)
- Composer 2.x
- MySQL 5.7+ (atau MariaDB 10.4+)
- Git

### Langkah

```bash
# 1. Clone repository
git clone https://github.com/ivanarmandojauhari/case-17-2327250028.git
cd case-17-2327250028/service-ac

# 2. Install dependency PHP
composer install

# 3. Setup environment
cp .env.example .env
php artisan key:generate

# 4. Konfigurasi database di .env
# DB_CONNECTION=mysql
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=service_ac
# DB_USERNAME=root
# DB_PASSWORD=

# 5. Buat database MySQL
#    CREATE DATABASE service_ac;

# 6. Jalankan migration & seeder
php artisan migrate --seed

# 7. Buat symbolic link untuk storage (agar file upload bisa diakses publik)
php artisan storage:link

# 8. Jalankan server
php artisan serve
```

Aplikasi dapat diakses di <http://127.0.0.1:8000>.

## Akun Demo

Disediakan oleh seeder `DatabaseSeeder`:

| Role | Email | Password |
|---|---|---|
| Admin | `admin@serviceac.test` | `password` |
| Pelanggan | `customer@serviceac.test` | `password` |

## Dependensi

**Composer (produksi)**
- `laravel/framework` ^12.0 — Framework PHP utama
- `laravel/tinker` ^2.9 — REPL untuk Laravel

**Composer (dev)**
- `fakerphp/faker` — Data dummy untuk factory & seeder
- `laravel/pail`, `laravel/pint`, `nunomaduro/collision`, `mockery/mockery`, `phpunit/phpunit` — logging, formatting, debugging, mocking, dan testing

**Frontend (via CDN)**
- Bootstrap 5.3.3 — framework CSS utama
- Bootstrap Icons 1.11.3 — ikon

**Frontend (build tooling)**
- Vite, Tailwind CSS 4, dan Laravel Vite Plugin — tersedia untuk proses build aset frontend

## Penggunaan AI

| Tools AI | Dipakai untuk | Link percakapan |
|---|---|---|
| Claude Code | Scaffolding migration, controller, view, middleware, dan dokumentasi | Belum tersedia |

## Screenshot

Screenshot halaman utama belum disertakan.

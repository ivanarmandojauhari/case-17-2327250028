# Jasa Service AC: Case 17 - Jasa Service AC

> Asesmen Kompetensi Pengembang Web (Web Developer) | LSP UMDP | Batch 8
> Asesor: Ahmad Farisi, M.Kom.

## Identitas Asesi

| | |
|---|---|
| Nama | Wilfrida Sisilia |
| NPM | 2327250028 |
| Case | 17: Jasa Service AC |

## Deskripsi Aplikasi

**ServiceAC** adalah aplikasi web pemesanan jasa service AC berbasis Laravel 13.
Aplikasi menghubungkan **Pelanggan** yang membutuhkan perawatan AC (cuci, isi freon,
bongkar pasang, perbaikan, maintenance rutin) dengan **Admin** yang memverifikasi
pendaftaran akun, pemesanan, dan pembayaran.

Studi kasus ini memodelkan proses bisnis end-to-end: pelanggan mendaftar akun
→ admin verifikasi → pelanggan melakukan pemesanan jasa service → admin
memverifikasi dan memberi estimasi biaya → pelanggan upload bukti pembayaran →
admin verifikasi pembayaran → teknisi mengerjakan service → selesai.

## Fitur Utama

**Pelanggan**
- [x] Pendaftaran akun dan melihat status pendaftaran (pending / approved / rejected)
- [x] Login & logout
- [x] Pemesanan jasa service AC lengkap dengan upload foto kondisi AC
- [x] Melihat daftar & detail status pemesanan
- [x] Pembatalan pemesanan yang masih pending
- [x] Konfirmasi pembayaran dengan upload bukti transfer
- [x] Melihat daftar pengumuman (lengkap dengan gambar & video YouTube)

**Admin**
- [x] Login & logout
- [x] Verifikasi pendaftaran akun pelanggan (terima/tolak + alasan)
- [x] Verifikasi pemesanan jasa service (terima dengan estimasi biaya / tolak)
- [x] Mengubah status pesanan (dikerjakan / selesai)
- [x] Verifikasi pembayaran (terima/tolak + catatan)
- [x] CRUD pengumuman (tambah, ubah, hapus, draft/publish)

**Fitur Umum**
- [x] Autentikasi & otorisasi berbasis role (middleware `role:admin|customer`)
- [x] Alert notification (sukses, error, warning, info) menggunakan Bootstrap
- [x] Multimedia: gambar (upload) & video (iframe YouTube) pada pengumuman
- [x] Halaman error kustom 403 / 404

## Spesifikasi Teknis

| Komponen | Versi / Keterangan |
|---|---|
| PHP | ^8.3 |
| Laravel | ^13.17 |
| Database | MySQL 5.7+ / 8.x (4 tabel domain: `users`, `announcements`, `orders`, `payments`) |
| Framework CSS | Bootstrap 5.3.3 (via CDN) + Bootstrap Icons 1.11.3 |
| Multimedia | Image upload (Laravel Storage) & YouTube embed |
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

- PHP 8.3 atau lebih tinggi (ekstensi: `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `gd`)
- Composer 2.x
- MySQL 5.7+ (atau MariaDB 10.4+)
- Git

### Langkah

```bash
# 1. Clone repository
git clone https://github.com/wilfridasisilia/case-17-2327250028.git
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
- `laravel/framework` ^13.17 — Framework PHP utama
- `laravel/tinker` ^3.0 — REPL untuk Laravel

**Composer (dev)**
- `fakerphp/faker` — Data dummy untuk factory & seeder
- `laravel/pail`, `laravel/pint`, `nunomaduro/collision`, `mockery/mockery`, `phpunit/phpunit`

**Frontend (via CDN)**
- Bootstrap 5.3.3 — framework CSS utama
- Bootstrap Icons 1.11.3 — ikon

## Struktur Direktori Penting

```
service-ac/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/           # Dashboard, verifikasi user/order/payment, kelola announcement
│   │   │   ├── Auth/            # Login & Register
│   │   │   └── Customer/        # Dashboard, order, payment, announcement
│   │   └── Middleware/
│   │       ├── EnsureUserRole.php
│   │       └── EnsureCustomerApproved.php
│   └── Models/                  # User, Order, Payment, Announcement
├── database/
│   ├── migrations/              # 4 migration domain + tabel Laravel bawaan
│   └── seeders/DatabaseSeeder.php
├── resources/views/
│   ├── admin/                   # View admin
│   ├── auth/                    # Login, register, status pendaftaran
│   ├── customer/                # View pelanggan
│   ├── errors/                  # 403, 404
│   ├── layouts/app.blade.php
│   └── partials/                # Navbar, sidebar admin/customer, alert
└── routes/web.php
```

## Penggunaan AI

| Tools AI | Dipakai untuk | Catatan |
|---|---|---|
| Claude Code | Scaffolding migration, controller, view, middleware, dan dokumentasi | Semua kode ditinjau dan diuji manual oleh asesi |

## Catatan Demonstrasi

Fokus demonstrasi aplikasi web sesuai DIT asesmen:

1. **Database** — 4 tabel domain + tabel sistem Laravel; relasi `users ↔ orders ↔ payments`.
2. **Framework & library** — Laravel 13 + Bootstrap 5 (CDN).
3. **Fungsionalitas** — autentikasi, otorisasi role-based, CRUD lengkap, upload media, alert notification, embed video.
4. **Repositori & dokumentasi** — tersedia di GitHub beserta `README.md` ini.

## Lisensi

Proyek ini dibuat untuk kebutuhan asesmen kompetensi LSP UMDP dan tidak ditujukan
untuk penggunaan komersial.

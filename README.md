# InventarisKu — Sistem Inventaris Laravel + Tailwind CSS

Aplikasi web manajemen inventaris: login, dashboard statistik, CRUD produk
dan kategori, pencarian + filter, peringatan stok menipis, dan pagination.
Dibangun dengan Laravel (PHP) dan Tailwind CSS oleh Fajar Faturrahman
sebagai proyek portofolio full-stack.

📖 **Dokumentasi lengkap (Bahasa Indonesia): [DOKUMENTASI.md](DOKUMENTASI.md)**

## Fitur

- 🔐 Login & logout (session auth bawaan Laravel, password ter-hash)
- 📊 Dashboard: total produk, kategori, stok, nilai persediaan,
  daftar stok menipis, produk terbaru
- 📦 CRUD produk lengkap (tambah, lihat, edit, hapus) dengan validasi
- 🗂️ CRUD kategori, kategori yang masih dipakai produk tidak bisa dihapus
- 🔍 Pencarian produk (nama/SKU/deskripsi) + filter kategori + pagination
- ⚠️ Badge "stok menipis" otomatis saat stok ≤ stok minimum
- 📱 Tampilan responsif dengan Tailwind CSS

## Instalasi cepat

Repo ini berisi lapisan aplikasi (routes, controllers, models, migrations,
seeders, views). Pasang ke instalasi Laravel baru:

```bash
composer create-project laravel/laravel inventarisku
cd inventarisku
# salin folder routes/, app/, database/, resources/ dari repo ini,
# menimpa file bawaan dengan nama yang sama

cp .env.example .env   # sesuaikan DB_* dengan MySQL/XAMPP Anda
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Buka http://127.0.0.1:8000 lalu login dengan akun demo hasil seeding:

| Email | Password |
|---|---|
| `admin@inventarisku.test` | `password` |

> Ganti password demo sebelum dipakai di lingkungan nyata.

## Struktur

```
routes/web.php                     Definisi route & middleware auth
app/Http/Controllers/              Auth, Dashboard, Product, Category
app/Models/                        Product, Category (relasi Eloquent)
database/migrations/               Skema tabel categories & products
database/seeders/DatabaseSeeder.php Data demo (admin, kategori, produk)
resources/views/                   Blade + Tailwind (layout, dashboard,
                                   products/, categories/, auth/)
```

## Teknologi

Laravel 11/12 · PHP 8.2+ · MySQL · Tailwind CSS (CDN) · Blade

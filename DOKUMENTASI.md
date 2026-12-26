# Dokumentasi InventarisKu

Sistem inventaris berbasis web dengan **Laravel + Tailwind CSS**.
Dokumen ini menjelaskan cara instalasi, cara kerja, struktur kode,
dan panduan membaca kodenya untuk belajar.

---

## 1. Gambaran Umum

InventarisKu adalah aplikasi internal untuk mengelola stok barang:

- Pengguna **login** terlebih dahulu; semua halaman dilindungi middleware `auth`.
- **Dashboard** menampilkan ringkasan: total produk, total kategori,
  total stok, nilai persediaan (Σ harga × stok), produk yang stoknya
  menipis, dan produk terbaru.
- **Produk** bisa ditambah, dilihat, diedit, dihapus (CRUD), dicari
  berdasarkan nama/SKU/deskripsi, dan difilter per kategori.
- **Kategori** bisa di-CRUD; kategori yang masih memiliki produk
  **tidak bisa dihapus** agar data produk tidak kehilangan induknya.
- Produk dianggap **stok menipis** bila `stock <= min_stock`, dan
  ditandai badge merah di daftar produk, detail, dan dashboard.

## 2. Teknologi

| Bagian | Teknologi |
|---|---|
| Backend | Laravel 11/12 (PHP 8.2+) |
| Database | MySQL / MariaDB (XAMPP bisa) |
| ORM | Eloquent |
| Tampilan | Blade + Tailwind CSS (CDN) |
| Autentikasi | Session auth bawaan Laravel |

Catatan: Tailwind dimuat via CDN di `resources/views/layouts/app.blade.php`
agar proyek langsung jalan tanpa build step. Untuk produksi, pindahkan ke
Vite (`npm install -D tailwindcss @tailwindcss/vite`) supaya CSS ter-compile
dan lebih kecil.

## 3. Instalasi

Repo ini berisi **lapisan aplikasi** saja (routes, controllers, models,
migrations, seeders, views), bukan seluruh kerangka Laravel. Pasang ke
instalasi Laravel baru:

```bash
# 1. Buat proyek Laravel baru
composer create-project laravel/laravel inventarisku
cd inventarisku

# 2. Salin folder berikut dari repo ini ke proyek tersebut
#    (timpa file bawaan yang namanya sama):
#    routes/  app/Http/Controllers/  app/Models/
#    database/migrations/  database/seeders/  resources/views/

# 3. Atur koneksi database di .env, contoh untuk XAMPP:
#    DB_CONNECTION=mysql
#    DB_HOST=127.0.0.1
#    DB_PORT=3306
#    DB_DATABASE=inventarisku
#    DB_USERNAME=root
#    DB_PASSWORD=

# 4. Buat database "inventarisku" di phpMyAdmin, lalu:
php artisan key:generate
php artisan migrate --seed

# 5. Jalankan server pengembangan
php artisan serve
```

Buka `http://127.0.0.1:8000`. Anda akan diarahkan ke halaman login.

### Akun demo (dari seeder)

| Email | Password |
|---|---|
| `admin@inventarisku.test` | `password` |

Seeder juga mengisi 4 kategori dan 8 produk contoh, termasuk beberapa
produk stok menipis supaya dashboard langsung terlihat hidup.
**Ganti password demo** sebelum aplikasi dipakai sungguhan.

## 4. Struktur Kode

```
routes/web.php
  Semua route. "/" redirect ke dashboard. Login hanya untuk tamu
  (middleware guest), sisanya wajib login (middleware auth).
  Route::resource membuat 7 route CRUD sekaligus per resource.

app/Http/Controllers/
  AuthController.php        Login, logout, regenerasi sesi.
  DashboardController.php   Statistik + stok menipis + produk terbaru.
  ProductController.php     CRUD produk, pencarian, filter, validasi.
  CategoryController.php    CRUD kategori + proteksi hapus.

app/Models/
  Product.php    Relasi belongsTo Category, accessor is_low_stock &
                 stock_value, scope search() untuk pencarian.
  Category.php   Relasi hasMany Product.

database/migrations/
  ..._create_categories_table.php   id, name unik, description.
  ..._create_products_table.php     FK category_id (restrictOnDelete),
                                    sku unik, price, stock, min_stock.

database/seeders/DatabaseSeeder.php
  Akun admin demo + kategori + produk contoh (updateOrCreate,
  aman dijalankan berulang).

resources/views/
  layouts/app.blade.php     Kerangka: navbar, flash message, footer.
  auth/login.blade.php      Form login.
  dashboard.blade.php       Kartu statistik + dua panel daftar.
  products/                 index, create, edit, show, _form (bersama).
  categories/               index, create, edit, _form (bersama).
```

## 5. Skema Database

### Tabel `categories`

| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint PK | |
| name | varchar(80) unique | Nama kategori |
| description | varchar(500) null | |
| created_at / updated_at | timestamp | |

### Tabel `products`

| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint PK | |
| category_id | bigint FK | Ke `categories.id`, `restrictOnDelete` |
| name | varchar(120) | |
| sku | varchar(50) unique | Kode unik produk |
| description | text null | |
| price | unsigned bigint | Harga Rupiah, tanpa desimal |
| stock | unsigned int | Stok saat ini |
| min_stock | unsigned int | Batas peringatan stok menipis |
| created_at / updated_at | timestamp | |

Relasi: satu kategori memiliki banyak produk (`hasMany`),
satu produk milik satu kategori (`belongsTo`).

## 6. Daftar Route

| Method | URI | Nama | Fungsi |
|---|---|---|---|
| GET | `/` | — | Redirect ke dashboard |
| GET | `/login` | `login` | Form login (tamu saja) |
| POST | `/login` | — | Proses login |
| POST | `/logout` | `logout` | Logout |
| GET | `/dashboard` | `dashboard` | Statistik & ringkasan |
| GET | `/products` | `products.index` | Daftar + cari + filter |
| GET | `/products/create` | `products.create` | Form tambah |
| POST | `/products` | `products.store` | Simpan produk |
| GET | `/products/{id}` | `products.show` | Detail produk |
| GET | `/products/{id}/edit` | `products.edit` | Form edit |
| PUT | `/products/{id}` | `products.update` | Simpan perubahan |
| DELETE | `/products/{id}` | `products.destroy` | Hapus produk |
| GET/POST/PUT/DELETE | `/categories...` | `categories.*` | CRUD kategori (tanpa show) |

Parameter pencarian di daftar produk: `?q=kata&category_id=1`.
Pagination mempertahankan parameter tersebut (`withQueryString()`).

## 7. Cara Kerja Fitur Kunci

### Login
`AuthController@login` memvalidasi email/password, lalu
`Auth::attempt()` memeriksa password terhadap hash di tabel `users`.
Setelah berhasil, ID sesi diregenerasi (anti session-fixation) dan
pengguna diarahkan ke halaman yang semula dituju (`intended`).

### Validasi
Setiap `store`/`update` memvalidasi request sebelum menyentuh database.
SKU dan nama kategori harus unik; saat edit, keunikan mengabaikan baris
yang sedang diedit (`Rule::unique(...)->ignore($id)`). Error validasi
otomatis kembali ke form dan ditampilkan per field lewat `@error`,
dengan isian lama dipertahankan lewat `old()`.

### Pencarian & filter
`Product::search($keyword)` adalah *query scope* di model yang mencari
di kolom `name`, `sku`, dan `description`. Filter kategori memakai
`when()` sehingga hanya diterapkan bila parameter ada. Kategori dimuat
sekaligus dengan `with('category')` untuk menghindari query N+1.

### Stok menipis
Accessor `is_low_stock` di model membandingkan `stock <= min_stock`.
Di dashboard, query memakai `whereColumn('stock', '<=', 'min_stock')`
agar perbandingan dilakukan database, bukan PHP.

### Keamanan bawaan yang dipakai
- `@csrf` di semua form POST/PUT/DELETE.
- Password tersimpan sebagai hash (`Hash::make` di seeder).
- Output Blade `{{ }}` ter-escape otomatis (anti XSS).
- Mass assignment dibatasi `$fillable` di model.
- Semua route aplikasi di belakang middleware `auth`.

## 8. Panduan Membaca Kode (untuk belajar)

Urutan baca yang disarankan:

1. `routes/web.php` — peta seluruh halaman.
2. `database/migrations/*` — bentuk datanya.
3. `app/Models/Product.php` — relasi, accessor, scope.
4. `app/Http/Controllers/ProductController.php` — alur CRUD + validasi.
5. `resources/views/products/index.blade.php` — bagaimana data ditampilkan.
6. `resources/views/layouts/app.blade.php` — kerangka & Tailwind.
7. Ulangi pola yang sama di Category, lalu Auth dan Dashboard.

Konsep Laravel yang dilatih proyek ini: routing & middleware, Blade
layout/partial, Eloquent relasi & scope, validasi request, flash message,
pagination, seeder, dan autentikasi sesi.

## 9. Pengembangan Lanjutan (ide)

- Upload foto produk (`storage` + `Storage::url`).
- Riwayat stok masuk/keluar (tabel `stock_movements`).
- Role admin vs staf (policy/gate).
- Export laporan ke Excel/PDF.
- Tailwind via Vite + mode gelap.
- API JSON untuk aplikasi mobile (`routes/api.php` + Sanctum).

## 10. Lisensi

Proyek portofolio pribadi. Bebas dipelajari dan dikembangkan.

<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Data awal: 1 akun admin demo, 4 kategori, 8 produk contoh.
     * Jalankan: php artisan migrate --seed
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@inventarisku.test'],
            [
                'name' => 'Admin InventarisKu',
                'password' => Hash::make('password'), // ganti setelah login pertama
            ]
        );

        $kategori = collect([
            ['name' => 'Elektronik', 'description' => 'Perangkat dan aksesori elektronik'],
            ['name' => 'Alat Tulis', 'description' => 'Perlengkapan kantor dan sekolah'],
            ['name' => 'Makanan & Minuman', 'description' => 'Produk konsumsi'],
            ['name' => 'Perabot', 'description' => 'Furnitur dan perlengkapan ruangan'],
        ])->mapWithKeys(fn ($data) => [
            $data['name'] => Category::updateOrCreate(['name' => $data['name']], $data),
        ]);

        $produk = [
            ['Elektronik', 'Mouse Wireless Logitech M331', 'ELK-001', 249000, 34, 10],
            ['Elektronik', 'Keyboard Mechanical RGB', 'ELK-002', 549000, 8, 10],
            ['Elektronik', 'Kabel HDMI 2 Meter', 'ELK-003', 75000, 120, 20],
            ['Alat Tulis', 'Buku Catatan A5', 'ATK-001', 35000, 200, 30],
            ['Alat Tulis', 'Pulpen Gel Hitam (12 pcs)', 'ATK-002', 48000, 15, 20],
            ['Makanan & Minuman', 'Kopi Bubuk Arabika 200g', 'MKN-001', 68000, 45, 15],
            ['Makanan & Minuman', 'Teh Melati Celup (25 kantong)', 'MKN-002', 22000, 5, 15],
            ['Perabot', 'Kursi Kerja Ergonomis', 'PRB-001', 1299000, 6, 3],
        ];

        foreach ($produk as [$namaKategori, $name, $sku, $price, $stock, $minStock]) {
            Product::updateOrCreate(
                ['sku' => $sku],
                [
                    'category_id' => $kategori[$namaKategori]->id,
                    'name' => $name,
                    'price' => $price,
                    'stock' => $stock,
                    'min_stock' => $minStock,
                ]
            );
        }
    }
}

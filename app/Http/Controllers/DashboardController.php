<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;

class DashboardController extends Controller
{
    /** Halaman dashboard: statistik ringkas + produk stok menipis. */
    public function index()
    {
        $stats = [
            'total_products' => Product::count(),
            'total_categories' => Category::count(),
            'total_stock' => (int) Product::sum('stock'),
            // Nilai persediaan = jumlah (harga x stok) semua produk.
            'stock_value' => (int) Product::selectRaw('SUM(price * stock) as total')
                ->value('total'),
        ];

        // Produk yang stoknya sudah menyentuh batas minimum.
        $lowStock = Product::with('category')
            ->whereColumn('stock', '<=', 'min_stock')
            ->orderBy('stock')
            ->limit(8)
            ->get();

        $latest = Product::with('category')->latest()->limit(5)->get();

        return view('dashboard', compact('stats', 'lowStock', 'latest'));
    }
}

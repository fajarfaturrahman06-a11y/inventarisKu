@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<h1 class="text-3xl font-extrabold mb-6">Dashboard</h1>

{{-- Kartu statistik --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
    @foreach ([
        ['Total Produk', number_format($stats['total_products'], 0, ',', '.')],
        ['Total Kategori', number_format($stats['total_categories'], 0, ',', '.')],
        ['Total Stok', number_format($stats['total_stock'], 0, ',', '.')],
        ['Nilai Persediaan', 'Rp' . number_format($stats['stock_value'], 0, ',', '.')],
    ] as [$label, $value])
        <div class="bg-white rounded-2xl shadow p-6">
            <p class="text-sm font-semibold text-slate-500 uppercase tracking-wide">{{ $label }}</p>
            <p class="text-3xl font-extrabold mt-2">{{ $value }}</p>
        </div>
    @endforeach
</div>

<div class="grid lg:grid-cols-2 gap-6">
    {{-- Produk stok menipis --}}
    <section class="bg-white rounded-2xl shadow p-6">
        <h2 class="text-xl font-bold mb-4">⚠️ Stok Menipis</h2>
        @forelse ($lowStock as $product)
            <div class="flex items-center justify-between py-3 border-b border-slate-100 last:border-0">
                <div>
                    <p class="font-semibold">{{ $product->name }}</p>
                    <p class="text-sm text-slate-500">{{ $product->category->name }} · {{ $product->sku }}</p>
                </div>
                <span class="bg-red-100 text-red-700 font-bold px-3 py-1 rounded-full text-sm">
                    Stok {{ $product->stock }}
                </span>
            </div>
        @empty
            <p class="text-slate-500">Semua stok aman. 🎉</p>
        @endforelse
    </section>

    {{-- Produk terbaru --}}
    <section class="bg-white rounded-2xl shadow p-6">
        <h2 class="text-xl font-bold mb-4">Produk Terbaru</h2>
        @forelse ($latest as $product)
            <div class="flex items-center justify-between py-3 border-b border-slate-100 last:border-0">
                <div>
                    <p class="font-semibold">{{ $product->name }}</p>
                    <p class="text-sm text-slate-500">{{ $product->category->name }}</p>
                </div>
                <span class="font-bold text-brand-700">
                    Rp{{ number_format($product->price, 0, ',', '.') }}
                </span>
            </div>
        @empty
            <p class="text-slate-500">Belum ada produk.</p>
        @endforelse
        <a href="{{ route('products.create') }}"
           class="inline-block mt-5 bg-brand-600 hover:bg-brand-700 text-white font-semibold px-5 py-2.5 rounded-xl transition">
            + Tambah Produk
        </a>
    </section>
</div>
@endsection

@extends('layouts.app')
@section('title', $product->name)

@section('content')
<div class="max-w-3xl mx-auto bg-white rounded-2xl shadow p-8">
    <div class="flex flex-wrap items-start justify-between gap-4 mb-6">
        <div>
            <h1 class="text-3xl font-extrabold">{{ $product->name }}</h1>
            <p class="text-slate-500 mt-1">{{ $product->sku }} · {{ $product->category->name }}</p>
        </div>
        @if ($product->is_low_stock)
            <span class="bg-red-100 text-red-700 font-bold px-4 py-1.5 rounded-full">Stok Menipis</span>
        @else
            <span class="bg-emerald-100 text-emerald-700 font-bold px-4 py-1.5 rounded-full">Stok Aman</span>
        @endif
    </div>

    <p class="text-slate-600 mb-8">{{ $product->description ?: 'Tidak ada deskripsi.' }}</p>

    <dl class="grid grid-cols-2 sm:grid-cols-4 gap-5 mb-8">
        <div><dt class="text-sm text-slate-500 font-semibold">Harga</dt>
             <dd class="text-xl font-extrabold">Rp{{ number_format($product->price, 0, ',', '.') }}</dd></div>
        <div><dt class="text-sm text-slate-500 font-semibold">Stok</dt>
             <dd class="text-xl font-extrabold">{{ $product->stock }}</dd></div>
        <div><dt class="text-sm text-slate-500 font-semibold">Stok Minimum</dt>
             <dd class="text-xl font-extrabold">{{ $product->min_stock }}</dd></div>
        <div><dt class="text-sm text-slate-500 font-semibold">Nilai Stok</dt>
             <dd class="text-xl font-extrabold">Rp{{ number_format($product->stock_value, 0, ',', '.') }}</dd></div>
    </dl>

    <div class="flex gap-3">
        <a href="{{ route('products.edit', $product) }}"
           class="bg-amber-100 hover:bg-amber-200 text-amber-800 font-semibold px-6 py-2.5 rounded-xl transition">Edit</a>
        <a href="{{ route('products.index') }}"
           class="bg-slate-100 hover:bg-slate-200 font-semibold px-6 py-2.5 rounded-xl transition">Kembali</a>
    </div>
</div>
@endsection

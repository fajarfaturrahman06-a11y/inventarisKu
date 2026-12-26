@extends('layouts.app')
@section('title', 'Produk')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-4 mb-6">
    <h1 class="text-3xl font-extrabold">Produk</h1>
    <a href="{{ route('products.create') }}"
       class="bg-brand-600 hover:bg-brand-700 text-white font-semibold px-5 py-2.5 rounded-xl transition">
        + Tambah Produk
    </a>
</div>

{{-- Pencarian + filter kategori (GET, jadi URL bisa dibagikan) --}}
<form method="GET" class="bg-white rounded-2xl shadow p-4 mb-6 flex flex-col sm:flex-row gap-3">
    <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama, SKU, deskripsi..."
           class="flex-1 rounded-xl border-2 border-slate-200 px-4 py-2.5 focus:border-brand-500 focus:outline-none">
    <select name="category_id"
            class="rounded-xl border-2 border-slate-200 px-4 py-2.5 focus:border-brand-500 focus:outline-none">
        <option value="">Semua Kategori</option>
        @foreach ($categories as $category)
            <option value="{{ $category->id }}" @selected(request('category_id') == $category->id)>
                {{ $category->name }}
            </option>
        @endforeach
    </select>
    <button class="bg-slate-900 hover:bg-slate-700 text-white font-semibold px-6 py-2.5 rounded-xl transition">
        Cari
    </button>
</form>

<div class="bg-white rounded-2xl shadow overflow-x-auto">
    <table class="w-full text-left">
        <thead class="bg-slate-50 text-slate-500 text-sm uppercase tracking-wide">
            <tr>
                <th class="px-6 py-4">Produk</th>
                <th class="px-6 py-4">Kategori</th>
                <th class="px-6 py-4">Harga</th>
                <th class="px-6 py-4">Stok</th>
                <th class="px-6 py-4 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($products as $product)
                <tr class="border-t border-slate-100 hover:bg-slate-50">
                    <td class="px-6 py-4">
                        <a href="{{ route('products.show', $product) }}" class="font-semibold hover:text-brand-700">
                            {{ $product->name }}
                        </a>
                        <p class="text-sm text-slate-500">{{ $product->sku }}</p>
                    </td>
                    <td class="px-6 py-4">
                        <span class="bg-brand-50 text-brand-700 font-medium px-3 py-1 rounded-full text-sm">
                            {{ $product->category->name }}
                        </span>
                    </td>
                    <td class="px-6 py-4 font-semibold">Rp{{ number_format($product->price, 0, ',', '.') }}</td>
                    <td class="px-6 py-4">
                        @if ($product->is_low_stock)
                            <span class="bg-red-100 text-red-700 font-bold px-3 py-1 rounded-full text-sm">
                                {{ $product->stock }} (menipis)
                            </span>
                        @else
                            {{ $product->stock }}
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex justify-end gap-2">
                            <a href="{{ route('products.edit', $product) }}"
                               class="bg-amber-100 hover:bg-amber-200 text-amber-800 font-semibold px-4 py-1.5 rounded-lg text-sm transition">Edit</a>
                            <form method="POST" action="{{ route('products.destroy', $product) }}"
                                  onsubmit="return confirm('Hapus produk {{ $product->name }}?')">
                                @csrf @method('DELETE')
                                <button class="bg-red-100 hover:bg-red-200 text-red-700 font-semibold px-4 py-1.5 rounded-lg text-sm transition">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-6 py-10 text-center text-slate-500">
                    Tidak ada produk yang cocok. Coba kata kunci lain.
                </td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-6">{{ $products->links() }}</div>
@endsection

@extends('layouts.app')
@section('title', 'Kategori')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-4 mb-6">
    <h1 class="text-3xl font-extrabold">Kategori</h1>
    <a href="{{ route('categories.create') }}"
       class="bg-brand-600 hover:bg-brand-700 text-white font-semibold px-5 py-2.5 rounded-xl transition">
        + Tambah Kategori
    </a>
</div>

<div class="bg-white rounded-2xl shadow overflow-x-auto">
    <table class="w-full text-left">
        <thead class="bg-slate-50 text-slate-500 text-sm uppercase tracking-wide">
            <tr>
                <th class="px-6 py-4">Kategori</th>
                <th class="px-6 py-4">Deskripsi</th>
                <th class="px-6 py-4">Jumlah Produk</th>
                <th class="px-6 py-4 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($categories as $category)
                <tr class="border-t border-slate-100 hover:bg-slate-50">
                    <td class="px-6 py-4 font-semibold">{{ $category->name }}</td>
                    <td class="px-6 py-4 text-slate-600">{{ $category->description ?: '—' }}</td>
                    <td class="px-6 py-4">{{ $category->products_count }}</td>
                    <td class="px-6 py-4">
                        <div class="flex justify-end gap-2">
                            <a href="{{ route('categories.edit', $category) }}"
                               class="bg-amber-100 hover:bg-amber-200 text-amber-800 font-semibold px-4 py-1.5 rounded-lg text-sm transition">Edit</a>
                            <form method="POST" action="{{ route('categories.destroy', $category) }}"
                                  onsubmit="return confirm('Hapus kategori {{ $category->name }}?')">
                                @csrf @method('DELETE')
                                <button class="bg-red-100 hover:bg-red-200 text-red-700 font-semibold px-4 py-1.5 rounded-lg text-sm transition">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="px-6 py-10 text-center text-slate-500">Belum ada kategori.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-6">{{ $categories->links() }}</div>
@endsection

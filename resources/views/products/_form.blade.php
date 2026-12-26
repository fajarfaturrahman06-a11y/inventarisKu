{{-- Form bersama untuk tambah & edit produk.
     Variabel $product ada saat edit, tidak ada saat tambah. --}}
@php $product = $product ?? null; @endphp

<div class="grid sm:grid-cols-2 gap-5">
    <div class="sm:col-span-2">
        <label class="block font-semibold mb-1" for="name">Nama Produk</label>
        <input id="name" name="name" value="{{ old('name', $product?->name) }}" required
               class="w-full rounded-xl border-2 border-slate-200 px-4 py-3 focus:border-brand-500 focus:outline-none">
        @error('name') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block font-semibold mb-1" for="sku">SKU</label>
        <input id="sku" name="sku" value="{{ old('sku', $product?->sku) }}" required placeholder="cth. ELK-001"
               class="w-full rounded-xl border-2 border-slate-200 px-4 py-3 focus:border-brand-500 focus:outline-none">
        @error('sku') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block font-semibold mb-1" for="category_id">Kategori</label>
        <select id="category_id" name="category_id" required
                class="w-full rounded-xl border-2 border-slate-200 px-4 py-3 focus:border-brand-500 focus:outline-none">
            <option value="">Pilih kategori</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}"
                    @selected(old('category_id', $product?->category_id) == $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        @error('category_id') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block font-semibold mb-1" for="price">Harga (Rp)</label>
        <input id="price" type="number" name="price" min="0" value="{{ old('price', $product?->price ?? 0) }}" required
               class="w-full rounded-xl border-2 border-slate-200 px-4 py-3 focus:border-brand-500 focus:outline-none">
        @error('price') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
    </div>

    <div class="grid grid-cols-2 gap-4">
        <div>
            <label class="block font-semibold mb-1" for="stock">Stok</label>
            <input id="stock" type="number" name="stock" min="0" value="{{ old('stock', $product?->stock ?? 0) }}" required
                   class="w-full rounded-xl border-2 border-slate-200 px-4 py-3 focus:border-brand-500 focus:outline-none">
            @error('stock') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="block font-semibold mb-1" for="min_stock">Stok Minimum</label>
            <input id="min_stock" type="number" name="min_stock" min="0" value="{{ old('min_stock', $product?->min_stock ?? 5) }}" required
                   class="w-full rounded-xl border-2 border-slate-200 px-4 py-3 focus:border-brand-500 focus:outline-none">
            @error('min_stock') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
        </div>
    </div>

    <div class="sm:col-span-2">
        <label class="block font-semibold mb-1" for="description">Deskripsi</label>
        <textarea id="description" name="description" rows="3"
                  class="w-full rounded-xl border-2 border-slate-200 px-4 py-3 focus:border-brand-500 focus:outline-none">{{ old('description', $product?->description) }}</textarea>
        @error('description') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
    </div>
</div>

<div class="flex gap-3 mt-7">
    <button class="bg-brand-600 hover:bg-brand-700 text-white font-bold px-7 py-3 rounded-xl transition">
        Simpan
    </button>
    <a href="{{ route('products.index') }}"
       class="bg-slate-100 hover:bg-slate-200 font-semibold px-7 py-3 rounded-xl transition">Batal</a>
</div>

@php $category = $category ?? null; @endphp

<div class="space-y-5">
    <div>
        <label class="block font-semibold mb-1" for="name">Nama Kategori</label>
        <input id="name" name="name" value="{{ old('name', $category?->name) }}" required
               class="w-full rounded-xl border-2 border-slate-200 px-4 py-3 focus:border-brand-500 focus:outline-none">
        @error('name') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="block font-semibold mb-1" for="description">Deskripsi</label>
        <textarea id="description" name="description" rows="3"
                  class="w-full rounded-xl border-2 border-slate-200 px-4 py-3 focus:border-brand-500 focus:outline-none">{{ old('description', $category?->description) }}</textarea>
        @error('description') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
    </div>
</div>

<div class="flex gap-3 mt-7">
    <button class="bg-brand-600 hover:bg-brand-700 text-white font-bold px-7 py-3 rounded-xl transition">Simpan</button>
    <a href="{{ route('categories.index') }}"
       class="bg-slate-100 hover:bg-slate-200 font-semibold px-7 py-3 rounded-xl transition">Batal</a>
</div>

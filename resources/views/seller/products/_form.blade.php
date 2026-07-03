@csrf

<div class="grid md:grid-cols-2 gap-5">
    <div class="md:col-span-2">
        <label class="block text-sm font-medium mb-1">Nama Produk</label>
        <input type="text" name="name" value="{{ old('name', $product->name ?? '') }}" required
            class="w-full rounded-lg border border-black/10 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-teal">
    </div>

    <div>
        <label class="block text-sm font-medium mb-1">Kategori</label>
        <input type="text" name="category" value="{{ old('category', $product->category ?? '') }}" placeholder="mis. Udang, Ikan, Cumi"
            class="w-full rounded-lg border border-black/10 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-teal">
    </div>

    <div>
        <label class="block text-sm font-medium mb-1">Gambar Produk</label>
        <input type="file" name="image" accept="image/*"
            class="w-full rounded-lg border border-black/10 px-4 py-2 text-sm">
    </div>

    <div>
        <label class="block text-sm font-medium mb-1">Harga (Rp)</label>
        <input type="number" name="price" value="{{ old('price', $product->price ?? '') }}" required min="0"
            class="w-full rounded-lg border border-black/10 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-teal">
    </div>

    <div>
        <label class="block text-sm font-medium mb-1">Stok</label>
        <input type="number" name="stock" value="{{ old('stock', $product->stock ?? '') }}" required min="0"
            class="w-full rounded-lg border border-black/10 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-teal">
    </div>

    <div class="md:col-span-2">
        <label class="block text-sm font-medium mb-1">Deskripsi</label>
        <textarea name="description" rows="4"
            class="w-full rounded-lg border border-black/10 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-teal">{{ old('description', $product->description ?? '') }}</textarea>
    </div>

    @isset($product)
    <div class="md:col-span-2 flex items-center gap-2">
        <input type="hidden" name="is_active" value="0">
        <input type="checkbox" name="is_active" value="1" id="is_active" {{ old('is_active', $product->is_active) ? 'checked' : '' }}
            class="rounded border-black/20 text-teal focus:ring-teal">
        <label for="is_active" class="text-sm">Produk aktif (tampil di katalog)</label>
    </div>
    @endisset
</div>

<button type="submit" class="mt-6 bg-coral hover:bg-orange-500 transition text-white px-6 py-2.5 rounded-full font-semibold text-sm">
    Simpan Produk
</button>

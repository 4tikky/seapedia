@extends('layouts.dashboard')

@section('title', 'Produk Saya')

@section('content')

<div class="flex justify-between items-center mb-6">
    <p class="text-sm text-ink/60">{{ $store->name }}</p>
    <a href="{{ route('seller.products.create') }}" class="bg-coral hover:bg-orange-500 transition text-white px-5 py-2.5 rounded-full font-semibold text-sm">
        + Tambah Produk
    </a>
</div>

<div class="bg-white rounded-2xl border border-black/5 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-seafoam text-left">
            <tr>
                <th class="px-5 py-3 font-semibold">Produk</th>
                <th class="px-5 py-3 font-semibold">Kategori</th>
                <th class="px-5 py-3 font-semibold">Harga</th>
                <th class="px-5 py-3 font-semibold">Stok</th>
                <th class="px-5 py-3 font-semibold">Status</th>
                <th class="px-5 py-3 font-semibold text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-black/5">
            @forelse($products as $product)
                <tr>
                    <td class="px-5 py-3 font-medium">{{ $product->name }}</td>
                    <td class="px-5 py-3 text-ink/60">{{ $product->category ?? '-' }}</td>
                    <td class="px-5 py-3">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                    <td class="px-5 py-3">{{ $product->stock }}</td>
                    <td class="px-5 py-3">
                        <span class="px-2 py-1 rounded-full text-xs font-semibold {{ $product->is_active ? 'bg-teal/10 text-teal' : 'bg-black/5 text-ink/50' }}">
                            {{ $product->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </td>
                    <td class="px-5 py-3 text-right space-x-2">
                        <a href="{{ route('seller.products.edit', $product) }}" class="text-teal font-semibold hover:underline">Edit</a>
                        <form action="{{ route('seller.products.destroy', $product) }}" method="POST" class="inline" onsubmit="return confirm('Hapus produk ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-coral font-semibold hover:underline">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-5 py-10 text-center text-ink/50">Belum ada produk. Tambahkan produk pertamamu!</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-6">
    {{ $products->links() }}
</div>

@endsection

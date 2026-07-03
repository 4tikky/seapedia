@extends('layouts.app')

@section('title', $product->name)

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 py-10">

    <a href="{{ route('products.index') }}" class="text-sm text-teal font-medium hover:underline">← Kembali ke katalog</a>

    <div class="grid md:grid-cols-2 gap-10 mt-6">
        <!-- Gambar -->
        <div class="aspect-square bg-sand/40 rounded-2xl flex items-center justify-center overflow-hidden">
            @if($product->image)
                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
            @else
                <span class="text-8xl">🐟</span>
            @endif
        </div>

        <!-- Info -->
        <div>
            @if($product->category)
                <span class="text-xs uppercase tracking-wide text-teal font-semibold">{{ $product->category }}</span>
            @endif
            <h1 class="font-display text-3xl font-semibold mt-1">{{ $product->name }}</h1>

            <div class="flex items-center gap-2 mt-2 text-sm text-ink/60">
                <span>⭐ {{ $product->averageRating() ?: '-' }}</span>
                <span>·</span>
                <span>{{ $product->reviews->count() }} ulasan</span>
                <span>·</span>
                <span>Stok {{ $product->stock }}</span>
            </div>

            <p class="font-display text-3xl font-semibold text-deep mt-4">
                Rp {{ number_format($product->price, 0, ',', '.') }}
            </p>

            <p class="text-ink/70 mt-6 leading-relaxed">{{ $product->description }}</p>

            <div class="mt-6 bg-white rounded-xl p-4 border border-black/5 flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-deep text-white flex items-center justify-center font-semibold">
                    {{ strtoupper(substr($product->store->name ?? '?', 0, 1)) }}
                </div>
                <div>
                    <p class="font-semibold">{{ $product->store->name ?? '-' }}</p>
                    <p class="text-xs text-ink/50">{{ $product->store->address ?? '-' }}</p>
                </div>
            </div>

            @auth
                <form action="{{ route('buyer.cart.add', $product) }}" method="POST" class="mt-6 flex items-center gap-3">
                    @csrf
                    <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}"
                        class="w-20 rounded-lg border border-black/10 px-3 py-2 text-sm">
                    <button type="submit" @disabled($product->stock < 1)
                        class="bg-coral hover:bg-orange-500 disabled:bg-ink/20 disabled:cursor-not-allowed transition text-white px-6 py-3 rounded-full font-semibold">
                        {{ $product->stock < 1 ? 'Stok Habis' : 'Tambah ke Keranjang' }}
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="inline-block mt-6 bg-coral hover:bg-orange-500 transition text-white px-6 py-3 rounded-full font-semibold">
                    Masuk untuk membeli
                </a>
            @endauth
        </div>
    </div>

    <!-- Produk lain dari toko yang sama -->
    @if($related->isNotEmpty())
        <div class="mt-16">
            <h2 class="font-display text-2xl font-semibold mb-6">Produk lain dari {{ $product->store->name }}</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-6">
                @foreach($related as $r)
                    <x-product-card :product="$r" />
                @endforeach
            </div>
        </div>
    @endif

    <!-- Review -->
    <div class="mt-16 max-w-2xl">
        <h2 class="font-display text-2xl font-semibold mb-6">Ulasan Pembeli</h2>
        @forelse($product->reviews as $review)
            <div class="border-b border-black/5 py-4">
                <div class="flex items-center justify-between">
                    <p class="font-semibold text-sm">{{ $review->user->name }}</p>
                    <span class="text-xs text-ink/50">{{ '⭐' }} {{ $review->rating }}/5</span>
                </div>
                <p class="text-sm text-ink/70 mt-1">{{ $review->comment }}</p>
            </div>
        @empty
            <p class="text-ink/50 text-sm">Belum ada ulasan untuk produk ini.</p>
        @endforelse
    </div>

</div>
@endsection

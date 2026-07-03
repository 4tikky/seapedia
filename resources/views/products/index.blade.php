@extends('layouts.app')

@section('title', 'Katalog Produk')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 py-10">

    <div class="mb-8">
        <h1 class="font-display text-3xl font-semibold">Katalog Produk</h1>
        <p class="text-ink/60 mt-1">
            @if(request('q'))
                Hasil pencarian untuk "{{ request('q') }}"
            @else
                Semua hasil laut segar dari seluruh Indonesia
            @endif
        </p>
    </div>

    <div class="flex flex-col md:flex-row gap-8">
        <!-- Sidebar filter -->
        <aside class="md:w-56 shrink-0">
            <form action="{{ route('products.index') }}" method="GET" class="mb-6 md:hidden">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari produk..."
                    class="w-full rounded-full px-4 py-2 border border-black/10 text-sm">
            </form>

            <p class="text-xs uppercase tracking-wide text-ink/40 font-semibold mb-3">Kategori</p>
            <ul class="space-y-1 text-sm">
                <li>
                    <a href="{{ route('products.index') }}" class="block px-3 py-2 rounded-lg {{ !request('category') ? 'bg-deep text-white' : 'hover:bg-white' }}">
                        Semua
                    </a>
                </li>
                @foreach($categories as $cat)
                    <li>
                        <a href="{{ route('products.index', ['category' => $cat]) }}"
                           class="block px-3 py-2 rounded-lg {{ request('category') == $cat ? 'bg-deep text-white' : 'hover:bg-white' }}">
                            {{ $cat }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </aside>

        <!-- Grid produk -->
        <div class="flex-1">
            @if($products->isEmpty())
                <div class="bg-white rounded-2xl p-12 text-center text-ink/50">
                    Produk tidak ditemukan.
                </div>
            @else
                <div class="grid grid-cols-2 md:grid-cols-3 gap-4 md:gap-6">
                    @foreach($products as $product)
                        <x-product-card :product="$product" />
                    @endforeach
                </div>

                <div class="mt-10">
                    {{ $products->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

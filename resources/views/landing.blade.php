@extends('layouts.app')

@section('title', 'Beranda')

@section('content')

    <!-- Hero -->
    <section class="relative bg-deep text-white overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-20 md:py-28 grid md:grid-cols-2 gap-10 items-center relative z-10">
            <div>
                <span class="inline-block text-xs tracking-[0.2em] uppercase text-sand/80 font-semibold mb-4">
                    Pasar Laut Digital
                </span>
                <h1 class="font-display text-4xl md:text-6xl font-semibold leading-[1.05]">
                    Segar dari laut,<br>
                    <span class="italic text-sand">langsung ke meja kamu.</span>
                </h1>
                <p class="mt-6 text-white/70 max-w-md">
                    SEAPEDIA menghubungkan kamu langsung dengan nelayan dan penjual hasil laut terpercaya di seluruh Indonesia.
                </p>
                <div class="mt-8 flex gap-3">
                    <a href="{{ route('products.index') }}" class="bg-coral hover:bg-orange-500 transition px-6 py-3 rounded-full font-semibold">
                        Mulai Belanja
                    </a>
                    <a href="{{ route('register') }}" class="border border-white/30 hover:bg-white/10 transition px-6 py-3 rounded-full font-semibold">
                        Buka Toko
                    </a>
                </div>
            </div>
            <div class="hidden md:flex justify-center">
                <div class="text-[10rem] leading-none select-none">🦐</div>
            </div>
        </div>

        <!-- wave divider -->
        <svg class="absolute bottom-0 left-0 w-full text-seafoam" viewBox="0 0 1440 100" fill="currentColor" preserveAspectRatio="none" style="height:60px;">
            <path d="M0,50 C240,100 480,0 720,40 C960,80 1200,20 1440,50 L1440,100 L0,100 Z"></path>
        </svg>
    </section>

    <!-- Kategori -->
    @if($categories->isNotEmpty())
    <section class="max-w-7xl mx-auto px-4 sm:px-6 -mt-2 py-8">
        <div class="flex gap-3 flex-wrap">
            @foreach($categories as $cat)
                <a href="{{ route('products.index', ['category' => $cat]) }}"
                   class="bg-white border border-black/5 hover:border-teal hover:text-teal transition px-5 py-2 rounded-full text-sm font-medium shadow-sm">
                    {{ $cat }}
                </a>
            @endforeach
        </div>
    </section>
    @endif

    <!-- Produk unggulan -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 py-8 pb-20">
        <div class="flex items-end justify-between mb-6">
            <h2 class="font-display text-2xl md:text-3xl font-semibold">Baru ditangkap hari ini</h2>
            <a href="{{ route('products.index') }}" class="text-teal text-sm font-semibold hover:underline">Lihat semua →</a>
        </div>

        @if($featured->isEmpty())
            <p class="text-ink/50">Belum ada produk. Jadilah seller pertama di SEAPEDIA!</p>
        @else
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-6">
                @foreach($featured as $product)
                    <x-product-card :product="$product" />
                @endforeach
            </div>
        @endif
    </section>

@endsection

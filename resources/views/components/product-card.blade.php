@props(['product'])

<a href="{{ route('products.show', $product) }}" class="group block bg-white rounded-2xl overflow-hidden border border-black/5 hover:shadow-lg hover:-translate-y-0.5 transition">
    <div class="aspect-square bg-sand/40 flex items-center justify-center overflow-hidden">
        @if($product->image)
            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
        @else
            <span class="text-4xl">🐟</span>
        @endif
    </div>
    <div class="p-4">
        @if($product->category)
            <span class="text-[11px] uppercase tracking-wide text-teal font-semibold">{{ $product->category }}</span>
        @endif
        <h3 class="font-semibold text-ink mt-1 line-clamp-1">{{ $product->name }}</h3>
        <p class="text-xs text-ink/60 mt-0.5">{{ $product->store->name ?? '-' }}</p>
        <p class="font-display font-semibold text-deep mt-2">
            Rp {{ number_format($product->price, 0, ',', '.') }}
        </p>
    </div>
</a>
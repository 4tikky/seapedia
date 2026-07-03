@extends('layouts.dashboard')

@section('title', 'Detail Pesanan')

@section('content')

<div class="grid md:grid-cols-3 gap-6">
    <div class="md:col-span-2 bg-white rounded-2xl border border-black/5 p-6">
        <div class="flex justify-between items-start mb-4">
            <div>
                <p class="font-mono text-xs text-ink/50">{{ $order->order_number }}</p>
                <h2 class="font-display text-xl font-semibold mt-1">{{ $order->buyer->name }}</h2>
            </div>
            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-teal/10 text-teal capitalize">
                {{ $order->status }}
            </span>
        </div>

        <div class="divide-y divide-black/5">
            @foreach($order->items as $item)
                <div class="py-3 flex justify-between text-sm">
                    <div>
                        <p class="font-medium">{{ $item->product_name }}</p>
                        <p class="text-ink/50">{{ $item->quantity }} x Rp {{ number_format($item->price, 0, ',', '.') }}</p>
                    </div>
                    <p class="font-medium">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</p>
                </div>
            @endforeach
        </div>

        <div class="border-t border-black/5 mt-4 pt-4 space-y-1 text-sm">
            <div class="flex justify-between"><span class="text-ink/60">Subtotal</span><span>Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span></div>
            <div class="flex justify-between"><span class="text-ink/60">PPN 12%</span><span>Rp {{ number_format($order->tax, 0, ',', '.') }}</span></div>
            @if($order->discount > 0)
                <div class="flex justify-between text-coral"><span>Diskon</span><span>- Rp {{ number_format($order->discount, 0, ',', '.') }}</span></div>
            @endif
            <div class="flex justify-between font-semibold text-base pt-2"><span>Total</span><span>Rp {{ number_format($order->total, 0, ',', '.') }}</span></div>
        </div>
    </div>

    <div class="space-y-4">
        <div class="bg-white rounded-2xl border border-black/5 p-6">
            <p class="text-xs uppercase tracking-wide text-ink/40 font-semibold mb-2">Alamat Pengiriman</p>
            <p class="text-sm font-medium">{{ $order->address->recipient_name }}</p>
            <p class="text-sm text-ink/60">{{ $order->address->phone }}</p>
            <p class="text-sm text-ink/60 mt-1">{{ $order->address->full_address }}, {{ $order->address->city }} {{ $order->address->postal_code }}</p>
        </div>

        @if($order->delivery)
            <div class="bg-white rounded-2xl border border-black/5 p-6">
                <p class="text-xs uppercase tracking-wide text-ink/40 font-semibold mb-2">Status Pengiriman</p>
                <p class="text-sm capitalize font-medium">{{ str_replace('_', ' ', $order->delivery->status) }}</p>
                <p class="text-sm text-ink/60 mt-1">Driver: {{ $order->delivery->driver->name ?? 'Belum diambil' }}</p>
            </div>
        @endif

        @if($order->status === 'paid')
            <form action="{{ route('seller.orders.process', $order) }}" method="POST">
                @csrf
                @method('PATCH')
                <button type="submit" class="w-full bg-coral hover:bg-orange-500 transition text-white px-6 py-2.5 rounded-full font-semibold text-sm">
                    Proses Pesanan
                </button>
            </form>
        @endif
    </div>
</div>

@endsection

@extends('layouts.dashboard')

@section('title', 'Pesanan Masuk')

@section('content')

<div class="bg-white rounded-2xl border border-black/5 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-seafoam text-left">
            <tr>
                <th class="px-5 py-3 font-semibold">No. Pesanan</th>
                <th class="px-5 py-3 font-semibold">Pembeli</th>
                <th class="px-5 py-3 font-semibold">Item</th>
                <th class="px-5 py-3 font-semibold">Total</th>
                <th class="px-5 py-3 font-semibold">Status</th>
                <th class="px-5 py-3 font-semibold text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-black/5">
            @forelse($orders as $order)
                <tr>
                    <td class="px-5 py-3 font-mono text-xs">{{ $order->order_number }}</td>
                    <td class="px-5 py-3">{{ $order->buyer->name }}</td>
                    <td class="px-5 py-3 text-ink/60">{{ $order->items->count() }} produk</td>
                    <td class="px-5 py-3 font-medium">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                    <td class="px-5 py-3">
                        <span class="px-2 py-1 rounded-full text-xs font-semibold bg-teal/10 text-teal capitalize">
                            {{ $order->status }}
                        </span>
                    </td>
                    <td class="px-5 py-3 text-right space-x-2">
                        <a href="{{ route('seller.orders.show', $order) }}" class="text-teal font-semibold hover:underline">Detail</a>
                        @if($order->status === 'paid')
                            <form action="{{ route('seller.orders.process', $order) }}" method="POST" class="inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="text-coral font-semibold hover:underline">Proses</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-5 py-10 text-center text-ink/50">Belum ada pesanan masuk.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-6">
    {{ $orders->links() }}
</div>

@endsection

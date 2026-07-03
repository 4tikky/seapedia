<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $store = $request->user()->store;

        if (! $store) {
            return redirect()->route('seller.store.edit')->with('error', 'Lengkapi data toko kamu terlebih dahulu.');
        }

        $orders = $store->orders()->with('buyer', 'items')->latest()->paginate(10);

        return view('seller.orders.index', compact('orders', 'store'));
    }

    public function show(Request $request, Order $order)
    {
        $this->authorizeOwnership($request, $order);

        $order->load('items.product', 'buyer', 'address', 'delivery');

        return view('seller.orders.show', compact('order'));
    }

    public function markProcessing(Request $request, Order $order)
    {
        $this->authorizeOwnership($request, $order);

        if ($order->status !== 'paid') {
            return back()->with('error', 'Pesanan hanya bisa diproses jika statusnya sudah dibayar.');
        }

        $order->update(['status' => 'processing']);

        // Buka slot pengiriman untuk driver
        $order->delivery()->updateOrCreate(
            ['order_id' => $order->id],
            ['status' => 'available', 'fee' => 10000, 'estimated_at' => now()->addHours(24)]
        );

        return back()->with('success', 'Pesanan ditandai sedang diproses & tersedia untuk driver.');
    }

    protected function authorizeOwnership(Request $request, Order $order): void
    {
        $store = $request->user()->store;

        if (! $store || $order->store_id !== $store->id) {
            abort(403, 'Anda tidak memiliki akses ke pesanan ini.');
        }
    }
}

<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Voucher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function index(Request $request)
    {
        $cart = $request->user()->cart;
        $items = $cart ? $cart->items()->with('product.store')->get() : collect();

        if ($items->isEmpty()) {
            return redirect()->route('buyer.cart.index')->with('error', 'Keranjang kamu masih kosong.');
        }

        $addresses = $request->user()->addresses()->orderByDesc('is_default')->get();

        $subtotal = $items->sum(fn ($item) => $item->subtotal());
        $tax = (int) round($subtotal * Order::TAX_RATE);

        $voucher = null;
        $discount = 0;

        if ($voucherId = session('checkout_voucher_id')) {
            $voucher = Voucher::find($voucherId);
            if ($voucher && $voucher->isValidFor($subtotal)) {
                $discount = $voucher->calculateDiscount($subtotal);
            } else {
                session()->forget('checkout_voucher_id');
                $voucher = null;
            }
        }

        $total = $subtotal + $tax - $discount;

        $grouped = $items->groupBy('product.store_id');

        return view('buyer.checkout.index', compact(
            'items', 'grouped', 'addresses', 'subtotal', 'tax', 'discount', 'total', 'voucher'
        ));
    }

    public function applyVoucher(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string',
        ]);

        $voucher = Voucher::where('code', strtoupper($validated['code']))->first();

        $cart = $request->user()->cart;
        $subtotal = $cart ? $cart->items->sum(fn ($item) => $item->subtotal()) : 0;

        if (! $voucher || ! $voucher->isValidFor($subtotal)) {
            return back()->with('error', 'Voucher tidak valid, sudah kedaluwarsa, atau belum memenuhi minimum belanja.');
        }

        session(['checkout_voucher_id' => $voucher->id]);

        return back()->with('success', 'Voucher berhasil diterapkan.');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'address_id' => 'required|exists:addresses,id',
        ]);

        $address = $request->user()->addresses()->findOrFail($validated['address_id']);

        $cart = $request->user()->cart;
        $items = $cart ? $cart->items()->with('product.store')->get() : collect();

        if ($items->isEmpty()) {
            return redirect()->route('buyer.cart.index')->with('error', 'Keranjang kamu masih kosong.');
        }

        // Validasi ulang stok sebelum memproses (mencegah race condition sederhana)
        foreach ($items as $item) {
            if ($item->quantity > $item->product->stock) {
                return back()->with('error', "Stok {$item->product->name} tidak mencukupi.");
            }
        }

        $subtotal = (int) $items->sum(fn ($item) => $item->subtotal());
        $tax = (int) round($subtotal * Order::TAX_RATE);

        $voucher = null;
        $discount = 0;
        if ($voucherId = session('checkout_voucher_id')) {
            $voucher = Voucher::find($voucherId);
            if ($voucher && $voucher->isValidFor($subtotal)) {
                $discount = $voucher->calculateDiscount($subtotal);
            } else {
                $voucher = null;
            }
        }

        $total = $subtotal + $tax - $discount;
        $wallet = $request->user()->wallet;

        if ($wallet->balance < $total) {
            return back()->with('error', 'Saldo wallet tidak mencukupi. Silakan top up terlebih dahulu.');
        }

        $groupedByStore = $items->groupBy('product.store_id');
        $createdOrders = [];

        DB::transaction(function () use (
            $groupedByStore, $subtotal, $tax, $discount, $total, $address, $voucher, $wallet, $request, &$createdOrders
        ) {
            // Debit wallet sekali untuk seluruh transaksi
            if (! $wallet->debit($total, 'Pembayaran belanja SEAPEDIA')) {
                abort(500, 'Gagal memproses pembayaran.');
            }

            foreach ($groupedByStore as $storeId => $storeItems) {
                $storeSubtotal = (int) $storeItems->sum(fn ($item) => $item->subtotal());
                $storeTax = (int) round($storeSubtotal * Order::TAX_RATE);

                // Distribusi diskon proporsional terhadap subtotal per toko
                $storeDiscount = $subtotal > 0
                    ? (int) round($discount * ($storeSubtotal / $subtotal))
                    : 0;

                $storeTotal = $storeSubtotal + $storeTax - $storeDiscount;

                $order = Order::create([
                    'order_number' => Order::generateOrderNumber(),
                    'user_id' => $request->user()->id,
                    'store_id' => $storeId,
                    'address_id' => $address->id,
                    'voucher_id' => $voucher?->id,
                    'subtotal' => $storeSubtotal,
                    'tax' => $storeTax,
                    'discount' => $storeDiscount,
                    'total' => $storeTotal,
                    'status' => 'paid',
                    'payment_method' => 'wallet',
                    'paid_at' => now(),
                ]);

                foreach ($storeItems as $item) {
                    $order->items()->create([
                        'product_id' => $item->product_id,
                        'product_name' => $item->product->name,
                        'price' => $item->product->price,
                        'quantity' => $item->quantity,
                        'subtotal' => $item->subtotal(),
                    ]);

                    $item->product->decrement('stock', $item->quantity);
                }

                $createdOrders[] = $order;
            }

            if ($voucher) {
                $voucher->increment('used_count');
            }

            // Kosongkan keranjang
            $request->user()->cart->items()->delete();
        });

        session()->forget('checkout_voucher_id');

        return redirect()->route('buyer.orders.index')->with('success', 'Pesanan berhasil dibuat dan dibayar dari wallet.');
    }
}
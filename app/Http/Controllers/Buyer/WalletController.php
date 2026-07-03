<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class WalletController extends Controller
{
    public function index(Request $request)
    {
        $wallet = $request->user()->wallet;
        $transactions = $wallet->transactions()->latest()->paginate(15);

        return view('buyer.wallet.index', compact('wallet', 'transactions'));
    }

    public function topup(Request $request)
    {
        $validated = $request->validate([
            'amount' => 'required|integer|min:10000|max:10000000',
        ]);

        // Simulasi top up (tidak terhubung payment gateway asli)
        $request->user()->wallet->topUp($validated['amount'], 'Top up saldo');

        return back()->with('success', 'Top up berhasil. Saldo diperbarui.');
    }
}
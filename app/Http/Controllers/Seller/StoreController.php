<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Store;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class StoreController extends Controller
{
    public function edit(Request $request)
    {
        $store = $request->user()->store;

        return view('seller.store.edit', compact('store'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'address' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
        ]);

        $store = $request->user()->store;

        if (! $store) {
            $store = new Store();
            $store->user_id = $request->user()->id;
        }

        $store->fill($validated);

        if (! $store->slug) {
            $store->slug = Str::slug($validated['name']) . '-' . $request->user()->id;
        }

        $store->save();

        return back()->with('success', 'Data toko berhasil disimpan.');
    }
}

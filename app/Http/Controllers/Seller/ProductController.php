<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $store = $request->user()->store;

        if (! $store) {
            return redirect()->route('seller.store.edit')->with('error', 'Lengkapi data toko kamu terlebih dahulu.');
        }

        $products = $store->products()->latest()->paginate(10);

        return view('seller.products.index', compact('products', 'store'));
    }

    public function create(Request $request)
    {
        $store = $request->user()->store;

        if (! $store) {
            return redirect()->route('seller.store.edit')->with('error', 'Lengkapi data toko kamu terlebih dahulu.');
        }

        return view('seller.products.create');
    }

    public function store(Request $request)
    {
        $store = $request->user()->store;

        if (! $store) {
            return redirect()->route('seller.store.edit')->with('error', 'Lengkapi data toko kamu terlebih dahulu.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'nullable|string|max:100',
            'price' => 'required|integer|min:0',
            'stock' => 'required|integer|min:0',
            'description' => 'nullable|string|max:2000',
            'image' => 'nullable|image|max:2048',
        ]);

        $validated['slug'] = Str::slug($validated['name']) . '-' . uniqid();
        $validated['store_id'] = $store->id;

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        $store->products()->create($validated);

        return redirect()->route('seller.products.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Request $request, Product $product)
    {
        $this->authorizeOwnership($request, $product);

        return view('seller.products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $this->authorizeOwnership($request, $product);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'nullable|string|max:100',
            'price' => 'required|integer|min:0',
            'stock' => 'required|integer|min:0',
            'description' => 'nullable|string|max:2000',
            'image' => 'nullable|image|max:2048',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($validated);

        return redirect()->route('seller.products.index')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Request $request, Product $product)
    {
        $this->authorizeOwnership($request, $product);

        $product->delete();

        return back()->with('success', 'Produk berhasil dihapus.');
    }

    /**
     * Pastikan produk yang diakses benar milik toko seller yang sedang login.
     * Mencegah seller A mengedit/menghapus produk milik seller B (IDOR).
     */
    protected function authorizeOwnership(Request $request, Product $product): void
    {
        $store = $request->user()->store;

        if (! $store || $product->store_id !== $store->id) {
            abort(403, 'Anda tidak memiliki akses ke produk ini.');
        }
    }
}

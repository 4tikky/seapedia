<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\Address;
use Illuminate\Http\Request;

class AddressController extends Controller
{
    public function index(Request $request)
    {
        $addresses = $request->user()->addresses()->latest()->get();

        return view('buyer.addresses.index', compact('addresses'));
    }

    public function create()
    {
        return view('buyer.addresses.create');
    }

    public function store(Request $request)
    {
        $validated = $this->validated($request);

        if ($request->boolean('is_default')) {
            $request->user()->addresses()->update(['is_default' => false]);
        }

        $request->user()->addresses()->create($validated);

        return redirect()->route('buyer.addresses.index')->with('success', 'Alamat berhasil ditambahkan.');
    }

    public function edit(Request $request, Address $address)
    {
        $this->authorizeOwnership($request, $address);

        return view('buyer.addresses.edit', compact('address'));
    }

    public function update(Request $request, Address $address)
    {
        $this->authorizeOwnership($request, $address);

        $validated = $this->validated($request);

        if ($request->boolean('is_default')) {
            $request->user()->addresses()->where('id', '!=', $address->id)->update(['is_default' => false]);
        }

        $address->update($validated);

        return redirect()->route('buyer.addresses.index')->with('success', 'Alamat berhasil diperbarui.');
    }

    public function destroy(Request $request, Address $address)
    {
        $this->authorizeOwnership($request, $address);

        $address->delete();

        return back()->with('success', 'Alamat berhasil dihapus.');
    }

    protected function validated(Request $request): array
    {
        $data = $request->validate([
            'label' => 'required|string|max:50',
            'recipient_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'full_address' => 'required|string|max:500',
            'city' => 'required|string|max:100',
            'postal_code' => 'required|string|max:10',
        ]);

        $data['is_default'] = $request->boolean('is_default');

        return $data;
    }

    protected function authorizeOwnership(Request $request, Address $address): void
    {
        if ($address->user_id !== $request->user()->id) {
            abort(403);
        }
    }
}
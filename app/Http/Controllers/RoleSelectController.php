<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RoleSelectController extends Controller
{
    public function index(Request $request)
    {
        $roles = $request->user()->roles;

        // Kalau cuma punya 1 role, langsung set otomatis & redirect
        if ($roles->count() === 1) {
            session(['active_role' => $roles->first()->name]);
            return $this->redirectByRole($roles->first()->name);
        }

        return view('role.select', compact('roles'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'role' => 'required|string',
        ]);

        // WAJIB validasi: role yang dipilih harus benar-benar dimiliki user ini
        if (! $request->user()->hasRole($validated['role'])) {
            abort(403, 'Anda tidak memiliki role tersebut.');
        }

        session(['active_role' => $validated['role']]);

        return $this->redirectByRole($validated['role']);
    }

    protected function redirectByRole(string $role)
    {
        return match ($role) {
            'admin' => redirect()->route('admin.dashboard'),
            'seller' => redirect()->route('seller.store.edit'),
            'driver' => redirect()->route('driver.jobs.available'),
            default => redirect()->route('products.index'), // buyer
        };
    }
}

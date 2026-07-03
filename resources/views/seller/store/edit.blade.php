@extends('layouts.dashboard')

@section('title', 'Toko Saya')

@section('content')
<div class="max-w-2xl bg-white rounded-2xl border border-black/5 p-8">

    @if(!$store)
        <p class="text-sm text-ink/60 mb-6">Kamu belum punya toko. Lengkapi data di bawah untuk membuat toko pertamamu.</p>
    @endif

    <form action="{{ route('seller.store.update') }}" method="POST" class="space-y-5">
        @csrf

        <div>
            <label class="block text-sm font-medium mb-1">Nama Toko</label>
            <input type="text" name="name" value="{{ old('name', $store->name ?? '') }}" required
                class="w-full rounded-lg border border-black/10 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-teal">
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Deskripsi</label>
            <textarea name="description" rows="3"
                class="w-full rounded-lg border border-black/10 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-teal">{{ old('description', $store->description ?? '') }}</textarea>
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Alamat</label>
            <input type="text" name="address" value="{{ old('address', $store->address ?? '') }}"
                class="w-full rounded-lg border border-black/10 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-teal">
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Nomor Telepon</label>
            <input type="text" name="phone" value="{{ old('phone', $store->phone ?? '') }}"
                class="w-full rounded-lg border border-black/10 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-teal">
        </div>

        <button type="submit" class="bg-coral hover:bg-orange-500 transition text-white px-6 py-2.5 rounded-full font-semibold text-sm">
            Simpan
        </button>
    </form>
</div>
@endsection

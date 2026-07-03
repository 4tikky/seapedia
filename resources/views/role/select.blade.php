@extends('layouts.app')

@section('title', 'Pilih Peran')

@section('content')
<div class="max-w-md mx-auto px-4 py-24">
    <h1 class="font-display text-2xl font-semibold text-center mb-2">Masuk sebagai apa?</h1>
    <p class="text-ink/60 text-center text-sm mb-8">Akun kamu terdaftar dengan beberapa peran. Pilih salah satu untuk melanjutkan.</p>

    <form action="{{ route('role.set') }}" method="POST" class="space-y-3">
        @csrf
        @foreach($roles as $role)
            <button name="role" value="{{ $role->name }}" type="submit"
                class="w-full flex items-center gap-3 bg-white border border-black/10 hover:border-teal hover:bg-teal/5 transition rounded-xl px-5 py-4 text-left">
                <span class="text-2xl">
                    @switch($role->name)
                        @case('buyer') 🛒 @break
                        @case('seller') 🏪 @break
                        @case('driver') 🛵 @break
                        @case('admin') 👨‍💼 @break
                    @endswitch
                </span>
                <span class="font-semibold capitalize">{{ $role->name }}</span>
            </button>
        @endforeach
    </form>
</div>
@endsection

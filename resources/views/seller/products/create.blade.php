@extends('layouts.dashboard')

@section('title', 'Tambah Produk')

@section('content')
<div class="max-w-2xl bg-white rounded-2xl border border-black/5 p-8">
    <form action="{{ route('seller.products.store') }}" method="POST" enctype="multipart/form-data">
        @include('seller.products._form')
    </form>
</div>
@endsection

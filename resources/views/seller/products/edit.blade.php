@extends('layouts.dashboard')

@section('title', 'Edit Produk')

@section('content')
<div class="max-w-2xl bg-white rounded-2xl border border-black/5 p-8">
    <form action="{{ route('seller.products.update', $product) }}" method="POST" enctype="multipart/form-data">
        @method('PUT')
        @include('seller.products._form')
    </form>
</div>
@endsection

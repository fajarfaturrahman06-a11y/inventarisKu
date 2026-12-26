@extends('layouts.app')
@section('title', 'Edit Produk')

@section('content')
<div class="max-w-3xl mx-auto bg-white rounded-2xl shadow p-8">
    <h1 class="text-2xl font-extrabold mb-6">Edit Produk</h1>
    <form method="POST" action="{{ route('products.update', $product) }}">
        @csrf
        @method('PUT') {{-- form HTML hanya GET/POST, Laravel meniru PUT lewat field tersembunyi --}}
        @include('products._form')
    </form>
</div>
@endsection

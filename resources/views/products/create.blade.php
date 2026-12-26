@extends('layouts.app')
@section('title', 'Tambah Produk')

@section('content')
<div class="max-w-3xl mx-auto bg-white rounded-2xl shadow p-8">
    <h1 class="text-2xl font-extrabold mb-6">Tambah Produk</h1>
    <form method="POST" action="{{ route('products.store') }}">
        @csrf
        @include('products._form')
    </form>
</div>
@endsection

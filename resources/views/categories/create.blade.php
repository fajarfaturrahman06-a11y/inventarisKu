@extends('layouts.app')
@section('title', 'Tambah Kategori')

@section('content')
<div class="max-w-xl mx-auto bg-white rounded-2xl shadow p-8">
    <h1 class="text-2xl font-extrabold mb-6">Tambah Kategori</h1>
    <form method="POST" action="{{ route('categories.store') }}">
        @csrf
        @include('categories._form')
    </form>
</div>
@endsection

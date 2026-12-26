@extends('layouts.app')
@section('title', 'Edit Kategori')

@section('content')
<div class="max-w-xl mx-auto bg-white rounded-2xl shadow p-8">
    <h1 class="text-2xl font-extrabold mb-6">Edit Kategori</h1>
    <form method="POST" action="{{ route('categories.update', $category) }}">
        @csrf
        @method('PUT')
        @include('categories._form')
    </form>
</div>
@endsection

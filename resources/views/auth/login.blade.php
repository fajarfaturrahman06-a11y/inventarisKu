@extends('layouts.app')
@section('title', 'Login')

@section('content')
<div class="max-w-md mx-auto mt-10 bg-white rounded-2xl shadow-lg p-8">
    <h1 class="text-2xl font-extrabold mb-1">Selamat datang</h1>
    <p class="text-slate-500 mb-6">Masuk untuk mengelola inventaris Anda.</p>

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf
        <div>
            <label for="email" class="block font-semibold mb-1">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                   class="w-full rounded-xl border-2 border-slate-200 px-4 py-3 focus:border-brand-500 focus:outline-none">
            @error('email') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="password" class="block font-semibold mb-1">Password</label>
            <input id="password" type="password" name="password" required
                   class="w-full rounded-xl border-2 border-slate-200 px-4 py-3 focus:border-brand-500 focus:outline-none">
            @error('password') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
        </div>
        <label class="flex items-center gap-2 text-sm text-slate-600">
            <input type="checkbox" name="remember" class="rounded"> Ingat saya
        </label>
        <button class="w-full bg-brand-600 hover:bg-brand-700 text-white font-bold py-3 rounded-xl transition">
            Masuk
        </button>
    </form>

    <p class="text-sm text-slate-500 mt-6 bg-slate-50 rounded-xl px-4 py-3">
        Akun demo setelah seeding:<br>
        <strong>admin@inventarisku.test</strong> / <strong>password</strong>
    </p>
</div>
@endsection

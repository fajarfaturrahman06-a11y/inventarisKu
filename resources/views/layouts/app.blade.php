<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    {{-- Aplikasi internal: jangan diindeks mesin pencari --}}
    <meta name="robots" content="noindex, nofollow">
    <meta name="description" content="InventarisKu — sistem manajemen inventaris: produk, kategori, stok, dan nilai persediaan.">
    <meta name="theme-color" content="#0f172a">
    <title>@yield('title', 'Dashboard') — InventarisKu</title>
    {{-- Percepat koneksi ke CDN Tailwind --}}
    <link rel="preconnect" href="https://cdn.tailwindcss.com">
    {{-- Tailwind CSS via CDN: cukup untuk demo/portofolio.
         Untuk produksi, gunakan Vite: npm install -D tailwindcss --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: { extend: { colors: { brand: {
                50:'#eef7ff',100:'#d9ecff',500:'#0e7fd9',600:'#0b6cb8',700:'#095a99'
            } } } }
        }
    </script>
</head>
<body class="bg-slate-100 text-slate-800 min-h-screen">

    {{-- ===== Navbar ===== --}}
    <header class="bg-slate-900 text-white shadow">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <a href="{{ route('dashboard') }}" class="text-xl font-extrabold tracking-tight">
                Inventaris<span class="text-brand-500">Ku</span>
            </a>

            @auth
                <nav class="hidden md:flex items-center gap-8 font-medium">
                    <a href="{{ route('dashboard') }}"
                       class="{{ request()->routeIs('dashboard') ? 'text-brand-500' : 'hover:text-brand-500' }}">Dashboard</a>
                    <a href="{{ route('products.index') }}"
                       class="{{ request()->routeIs('products.*') ? 'text-brand-500' : 'hover:text-brand-500' }}">Produk</a>
                    <a href="{{ route('categories.index') }}"
                       class="{{ request()->routeIs('categories.*') ? 'text-brand-500' : 'hover:text-brand-500' }}">Kategori</a>
                </nav>
                <div class="flex items-center gap-4">
                    <span class="hidden sm:block text-sm text-slate-300">{{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="bg-brand-600 hover:bg-brand-700 px-4 py-2 rounded-lg text-sm font-semibold transition">
                            Logout
                        </button>
                    </form>
                </div>
            @endauth
        </div>

        {{-- Navigasi mobile --}}
        @auth
            <nav class="md:hidden flex justify-around border-t border-slate-700 py-3 font-medium text-sm">
                <a href="{{ route('dashboard') }}">Dashboard</a>
                <a href="{{ route('products.index') }}">Produk</a>
                <a href="{{ route('categories.index') }}">Kategori</a>
            </nav>
        @endauth
    </header>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        {{-- Flash message dari controller (with('success', ...) / with('error', ...)) --}}
        @if (session('success'))
            <div class="mb-6 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 px-5 py-4 font-medium">
                {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div class="mb-6 rounded-xl bg-red-50 border border-red-200 text-red-800 px-5 py-4 font-medium">
                {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="text-center text-sm text-slate-500 pb-8">
        InventarisKu — Laravel + Tailwind CSS · {{ date('Y') }}
    </footer>
</body>
</html>

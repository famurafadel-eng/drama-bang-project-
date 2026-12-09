<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'DramaBang — Platform Streaming Drama Pendek')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        cinema: {
                            950: '#07070c',
                            900: '#0f1018',
                            800: '#181a27',
                            700: '#232638',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        body { background-color: #07070c; color: #f4f4f5; }
        .glass-nav { background: rgba(7, 7, 12, 0.85); backdrop-filter: blur(16px); }
    </style>
</head>
<body class="min-h-screen flex flex-col bg-cinema-950 text-zinc-100 antialiased selection:bg-rose-600 selection:text-white">
    <header class="sticky top-0 z-50 border-b border-white/10 glass-nav">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
            <div class="flex items-center gap-6">
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 group">
                    <span class="w-9 h-9 rounded-xl bg-gradient-to-br from-rose-600 to-amber-500 flex items-center justify-center shadow-lg shadow-rose-600/30 font-black text-white text-lg">
                        D
                    </span>
                    <span class="font-extrabold text-xl tracking-tight">
                        Drama<span class="text-rose-500">Bang</span>
                    </span>
                </a>

                <nav class="hidden md:flex items-center gap-1 text-sm font-medium whitespace-nowrap">
                    <a href="{{ route('home') }}" class="px-3 py-2 rounded-lg transition {{ request()->routeIs('home') ? 'bg-white/10 text-white' : 'text-zinc-400 hover:text-white hover:bg-white/5' }}">
                        Beranda
                    </a>
                    @auth
                        <a href="{{ route('watchlist.index') }}" class="px-3 py-2 rounded-lg transition {{ request()->routeIs('watchlist.*') ? 'bg-white/10 text-white' : 'text-zinc-400 hover:text-white hover:bg-white/5' }}">
                            Daftar Saya
                        </a>
                        <a href="{{ route('wallet.top-up') }}" class="px-3 py-2 rounded-lg transition {{ request()->routeIs('wallet.*') ? 'bg-white/10 text-white' : 'text-zinc-400 hover:text-white hover:bg-white/5' }}">
                            Top Up Koin
                        </a>
                        @if(auth()->user()->role === 'admin')
                            <a href="/admin" class="px-3 py-2 rounded-lg text-amber-400 hover:bg-amber-500/10 transition">
                                Panel Admin
                            </a>
                        @endif
                    @endauth
                </nav>
            </div>

            <form action="{{ route('home') }}" method="GET" class="hidden sm:flex flex-1 max-w-sm">
                <div class="relative w-full">
                    <input
                        type="text"
                        name="q"
                        value="{{ request('q') }}"
                        placeholder="Cari judul drama atau sinopsis..."
                        class="w-full bg-cinema-900 border border-white/10 rounded-xl pl-4 pr-10 py-2 text-sm text-zinc-100 placeholder-zinc-500 focus:outline-none focus:border-rose-500 transition"
                    >
                    <button type="submit" aria-label="Cari" class="absolute right-2.5 top-1/2 -translate-y-1/2 text-zinc-400 hover:text-white">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 1010.5 18a7.5 7.5 0 006.15-3.35z"/>
                        </svg>
                    </button>
                </div>
            </form>

            <div class="flex items-center gap-3">
                @auth
                    <a href="{{ route('wallet.top-up') }}" class="flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-amber-500/15 border border-amber-500/30 text-amber-300 text-xs sm:text-sm font-semibold hover:bg-amber-500/25 transition">
                        <img src="{{ asset('icons/coin.svg') }}" alt="Koin" class="w-4 h-4">
                        <span>{{ number_format(auth()->user()->wallet?->coin_balance ?? 0) }}</span>
                        <span class="hidden sm:inline">Koin</span>
                    </a>

                    <a href="{{ route('profile.index') }}" class="flex items-center gap-2 px-2.5 py-1.5 rounded-xl bg-white/5 hover:bg-white/10 border border-white/10 transition text-sm">
                        <img src="{{ auth()->user()->profile_picture_url }}" alt="{{ auth()->user()->name }}" class="w-6 h-6 rounded-full object-cover">
                        <span class="hidden lg:inline font-medium max-w-[110px] truncate">{{ auth()->user()->name }}</span>
                    </a>

                    <form action="{{ route('logout') }}" method="POST" class="hidden sm:block">
                        @csrf
                        <button type="submit" class="px-3 py-1.5 rounded-xl text-xs font-medium text-zinc-400 hover:text-white hover:bg-white/10 transition">
                            Keluar
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="px-4 py-2 rounded-xl text-sm font-medium text-zinc-300 hover:text-white hover:bg-white/5 transition">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}" class="px-4 py-2 rounded-xl text-sm font-semibold bg-rose-600 hover:bg-rose-500 text-white shadow-lg shadow-rose-600/25 transition">
                        Daftar
                    </a>
                @endauth
            </div>
        </div>

        {{-- Mobile quick nav --}}
        <div class="md:hidden border-t border-white/5 px-4 py-2 flex items-center justify-around text-xs text-zinc-400">
            <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'text-rose-400 font-semibold' : '' }}">Beranda</a>
            @auth
                <a href="{{ route('watchlist.index') }}" class="{{ request()->routeIs('watchlist.*') ? 'text-rose-400 font-semibold' : '' }}">Daftar Saya</a>
                <a href="{{ route('wallet.top-up') }}" class="{{ request()->routeIs('wallet.*') ? 'text-rose-400 font-semibold' : '' }}">Top Up</a>
                <a href="{{ route('profile.index') }}" class="{{ request()->routeIs('profile.*') ? 'text-rose-400 font-semibold' : '' }}">Profil</a>
            @else
                <a href="{{ route('login') }}">Masuk</a>
                <a href="{{ route('register') }}">Daftar</a>
            @endauth
        </div>
    </header>

    @if(session('success') || session('error') || $errors->any())
        <div class="max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 mt-4 space-y-2">
            @if(session('success'))
                <div class="px-4 py-3 rounded-xl bg-emerald-500/15 border border-emerald-500/30 text-emerald-200 text-sm flex items-center justify-between">
                    <span>{{ session('success') }}</span>
                </div>
            @endif
            @if(session('error'))
                <div class="px-4 py-3 rounded-xl bg-rose-500/15 border border-rose-500/30 text-rose-200 text-sm">
                    {{ session('error') }}
                </div>
            @endif
            @if($errors->any())
                <div class="px-4 py-3 rounded-xl bg-rose-500/15 border border-rose-500/30 text-rose-200 text-sm">
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
    @endif

    <main class="flex-1">
        @yield('content')
    </main>

    <footer class="mt-16 border-t border-white/10 bg-cinema-900/60">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-zinc-500">
            <div class="flex items-center gap-2">
                <span class="font-bold text-zinc-300">DramaBang</span>
                <span>• Platform Streaming Drama & Transaksi Koin Episode</span>
            </div>
            <div>Dibangun dengan Laravel {{ app()->version() }} & Filament</div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>

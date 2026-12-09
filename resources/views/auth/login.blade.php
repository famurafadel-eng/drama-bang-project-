@extends('layouts.app')

@section('title', 'Masuk — DramaBang')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 py-10">
    <div class="rounded-3xl overflow-hidden bg-cinema-900 border border-white/10 shadow-2xl grid grid-cols-1 md:grid-cols-2">
        <div class="relative hidden md:block bg-cinema-800">
            <img src="{{ asset('images/login-image.png') }}" alt="Masuk DramaBang" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-t from-cinema-950 via-cinema-950/40 to-transparent p-8 flex flex-col justify-end">
                <h2 class="text-2xl font-extrabold text-white">Lanjutkan Marathon Dramamu</h2>
                <p class="text-sm text-zinc-300 mt-1">Akses daftar favorit, progres tontonan, dan dompet koin dari satu akun.</p>
            </div>
        </div>

        <div class="p-6 sm:p-10 space-y-6">
            <div>
                <h1 class="text-2xl font-extrabold text-white">Masuk ke DramaBang</h1>
                <p class="text-sm text-zinc-400 mt-1">Belum punya akun? <a href="{{ route('register') }}" class="text-rose-400 hover:underline font-semibold">Daftar gratis (+25 Koin)</a></p>
            </div>

            <form action="{{ route('login.submit') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label for="email" class="block text-xs font-semibold text-zinc-300 mb-1.5">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                           class="w-full rounded-xl bg-cinema-800 border border-white/10 px-4 py-2.5 text-sm text-white focus:outline-none focus:border-rose-500">
                </div>

                <div>
                    <label for="password" class="block text-xs font-semibold text-zinc-300 mb-1.5">Password</label>
                    <input id="password" type="password" name="password" required
                           class="w-full rounded-xl bg-cinema-800 border border-white/10 px-4 py-2.5 text-sm text-white focus:outline-none focus:border-rose-500">
                </div>

                <label class="inline-flex items-center gap-2 text-xs text-zinc-400">
                    <input type="checkbox" name="remember" class="rounded bg-cinema-800 border-white/20 text-rose-600 focus:ring-0">
                    Ingat saya
                </label>

                <button type="submit" class="w-full py-3 rounded-xl bg-rose-600 hover:bg-rose-500 text-white font-bold text-sm shadow-lg shadow-rose-600/25 transition">
                    Masuk
                </button>
            </form>

            <div class="p-3.5 rounded-2xl bg-cinema-800/80 border border-white/10 text-xs text-zinc-400 space-y-1">
                <p class="font-semibold text-zinc-200">Akun Demo Penonton:</p>
                <p>Email: <code class="text-amber-300">user@dramabang.com</code> • Password: <code class="text-amber-300">password</code></p>
            </div>
        </div>
    </div>
</div>
@endsection

@extends('layouts.app')

@section('title', 'Daftar Akun — DramaBang')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 py-10">
    <div class="rounded-3xl overflow-hidden bg-cinema-900 border border-white/10 shadow-2xl grid grid-cols-1 md:grid-cols-2">
        <div class="relative hidden md:block bg-cinema-800">
            <img src="{{ asset('images/register-image.png') }}" alt="Daftar DramaBang" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-t from-cinema-950 via-cinema-950/40 to-transparent p-8 flex flex-col justify-end">
                <span class="inline-block w-fit px-3 py-1 rounded-full bg-amber-500 text-black text-xs font-extrabold mb-2">
                    Bonus Member Baru
                </span>
                <h2 class="text-2xl font-extrabold text-white">Langsung Dapat 25 Koin Gratis</h2>
                <p class="text-sm text-zinc-300 mt-1">Gunakan koin perdana untuk membuka episode favoritmu sekarang.</p>
            </div>
        </div>

        <div class="p-6 sm:p-10 space-y-6">
            <div>
                <h1 class="text-2xl font-extrabold text-white">Buat Akun Baru</h1>
                <p class="text-sm text-zinc-400 mt-1">Sudah punya akun? <a href="{{ route('login') }}" class="text-rose-400 hover:underline font-semibold">Masuk di sini</a></p>
            </div>

            <form action="{{ route('register.submit') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label for="name" class="block text-xs font-semibold text-zinc-300 mb-1.5">Nama Lengkap</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus
                           class="w-full rounded-xl bg-cinema-800 border border-white/10 px-4 py-2.5 text-sm text-white focus:outline-none focus:border-rose-500">
                </div>

                <div>
                    <label for="email" class="block text-xs font-semibold text-zinc-300 mb-1.5">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required
                           class="w-full rounded-xl bg-cinema-800 border border-white/10 px-4 py-2.5 text-sm text-white focus:outline-none focus:border-rose-500">
                </div>

                <div>
                    <label for="password" class="block text-xs font-semibold text-zinc-300 mb-1.5">Password</label>
                    <input id="password" type="password" name="password" required
                           class="w-full rounded-xl bg-cinema-800 border border-white/10 px-4 py-2.5 text-sm text-white focus:outline-none focus:border-rose-500">
                </div>

                <div>
                    <label for="password_confirmation" class="block text-xs font-semibold text-zinc-300 mb-1.5">Konfirmasi Password</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required
                           class="w-full rounded-xl bg-cinema-800 border border-white/10 px-4 py-2.5 text-sm text-white focus:outline-none focus:border-rose-500">
                </div>

                <button type="submit" class="w-full py-3 rounded-xl bg-rose-600 hover:bg-rose-500 text-white font-bold text-sm shadow-lg shadow-rose-600/25 transition">
                    Daftar & Klaim 25 Koin
                </button>
            </form>
        </div>
    </div>
</div>
@endsection

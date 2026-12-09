@extends('layouts.app')

@section('title', 'Daftar Saya — DramaBang')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-extrabold text-white">Daftar Saya (Watchlist)</h1>
            <p class="text-sm text-zinc-400 mt-1">Koleksi drama yang Anda simpan untuk ditonton nanti.</p>
        </div>
        <a href="{{ route('home') }}" class="px-4 py-2 rounded-xl bg-white/5 hover:bg-white/10 text-xs font-semibold text-zinc-200 transition">
            Jelajahi Katalog
        </a>
    </div>

    @if($items->isEmpty())
        <div class="p-12 rounded-3xl bg-cinema-900 border border-white/10 text-center space-y-3">
            <p class="text-zinc-300 font-semibold">Daftar Saya masih kosong.</p>
            <p class="text-sm text-zinc-500">Buka halaman detail drama lalu klik "Simpan ke Daftar Saya".</p>
            <a href="{{ route('home') }}" class="inline-block mt-2 px-5 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-500 text-white text-sm font-semibold transition">
                Cari Drama Sekarang
            </a>
        </div>
    @else
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">
            @foreach($items as $item)
                <x-series-card :series="$item->series" />
            @endforeach
        </div>
    @endif
</div>
@endsection

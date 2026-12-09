@extends('layouts.app')

@section('title', 'Profil Saya — DramaBang')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
    <section class="rounded-3xl bg-cinema-900 border border-white/10 p-6 sm:p-8 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-6">
        <div class="flex items-center gap-4">
            <img src="{{ $user->profile_picture_url }}" alt="{{ $user->name }}" class="w-16 h-16 rounded-2xl object-cover border border-white/15">
            <div>
                <h1 class="text-xl sm:text-2xl font-extrabold text-white">{{ $user->name }}</h1>
                <p class="text-sm text-zinc-400">{{ $user->email }}</p>
                <span class="inline-block mt-1 px-2.5 py-0.5 rounded-full bg-white/10 text-[11px] font-semibold uppercase text-zinc-300">
                    {{ $user->role }}
                </span>
            </div>
        </div>

        <div class="grid grid-cols-3 gap-3 w-full sm:w-auto text-center">
            <div class="px-4 py-3 rounded-2xl bg-cinema-800 border border-white/10">
                <div class="text-lg font-extrabold text-amber-400">{{ number_format($wallet->coin_balance) }}</div>
                <div class="text-[11px] text-zinc-400">Koin</div>
            </div>
            <div class="px-4 py-3 rounded-2xl bg-cinema-800 border border-white/10">
                <div class="text-lg font-extrabold text-white">{{ $stats['unlocked_count'] }}</div>
                <div class="text-[11px] text-zinc-400">Eps Dibuka</div>
            </div>
            <div class="px-4 py-3 rounded-2xl bg-cinema-800 border border-white/10">
                <div class="text-lg font-extrabold text-rose-400">{{ $stats['watchlist_count'] }}</div>
                <div class="text-[11px] text-zinc-400">Daftar Saya</div>
            </div>
        </div>
    </section>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <section class="rounded-3xl bg-cinema-900 border border-white/10 p-6 space-y-4">
            <h2 class="text-lg font-bold text-white">Perbarui Akun</h2>
            <form action="{{ route('profile.update') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label for="name" class="block text-xs font-semibold text-zinc-300 mb-1.5">Nama Lengkap</label>
                    <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required
                           class="w-full rounded-xl bg-cinema-800 border border-white/10 px-4 py-2.5 text-sm text-white focus:outline-none focus:border-rose-500">
                </div>
                <div>
                    <label for="password" class="block text-xs font-semibold text-zinc-300 mb-1.5">Password Baru (Opsional)</label>
                    <input id="password" type="password" name="password" placeholder="Kosongkan jika tidak ingin mengubah"
                           class="w-full rounded-xl bg-cinema-800 border border-white/10 px-4 py-2.5 text-sm text-white focus:outline-none focus:border-rose-500">
                </div>
                <div>
                    <label for="password_confirmation" class="block text-xs font-semibold text-zinc-300 mb-1.5">Konfirmasi Password Baru</label>
                    <input id="password_confirmation" type="password" name="password_confirmation"
                           class="w-full rounded-xl bg-cinema-800 border border-white/10 px-4 py-2.5 text-sm text-white focus:outline-none focus:border-rose-500">
                </div>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-500 text-white text-sm font-semibold transition">
                    Simpan Perubahan
                </button>
            </form>
        </section>

        <section class="rounded-3xl bg-cinema-900 border border-white/10 p-6 space-y-4">
            <h2 class="text-lg font-bold text-white">Riwayat Tontonan Terakhir</h2>
            <div class="space-y-3">
                @forelse($watchHistory as $progress)
                    @php
                        $ep = $progress->seriesEpisode;
                        $s = $ep?->series;
                    @endphp
                    @if($ep && $s)
                        <a href="{{ route('series.watch', [$s, $ep->episode_number]) }}" class="flex items-center justify-between gap-3 p-3 rounded-xl bg-cinema-800/70 hover:bg-cinema-800 border border-white/5 transition">
                            <div class="min-w-0">
                                <p class="text-sm font-bold text-white truncate">{{ $s->title }}</p>
                                <p class="text-xs text-zinc-400 truncate">Episode {{ $ep->episode_number }}: {{ $ep->title }}</p>
                            </div>
                            <span class="shrink-0 text-xs font-semibold {{ $progress->is_completed ? 'text-emerald-400' : 'text-amber-400' }}">
                                {{ $progress->is_completed ? 'Selesai' : $progress->last_watched_at }}
                            </span>
                        </a>
                    @endif
                @empty
                    <p class="text-sm text-zinc-500">Anda belum menonton episode apa pun.</p>
                @endforelse
            </div>
        </section>
    </div>
</div>
@endsection

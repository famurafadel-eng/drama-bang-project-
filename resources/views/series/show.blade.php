@extends('layouts.app')

@section('title', $series->title . ' — DramaBang')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-10">

    {{-- Header Detail Series --}}
    <section class="relative rounded-3xl overflow-hidden bg-cinema-900 border border-white/10 p-6 sm:p-8 lg:p-10">
        <div class="grid grid-cols-1 md:grid-cols-[240px_1fr] gap-8 items-start">
            <div class="aspect-[3/4] rounded-2xl overflow-hidden border border-white/10 shadow-2xl bg-cinema-800 max-w-[260px] mx-auto md:mx-0 w-full">
                <img src="{{ $series->thumbnail_url }}" alt="{{ $series->title }}" class="w-full h-full object-cover">
            </div>

            <div class="space-y-4">
                <div class="flex flex-wrap items-center gap-2 text-xs font-semibold">
                    <span class="px-3 py-1 rounded-full bg-rose-600/20 text-rose-300 border border-rose-500/30">
                        {{ $series->genre?->name ?? 'Drama' }}
                    </span>
                    <span class="px-3 py-1 rounded-full bg-white/10 text-zinc-200">
                        {{ $series->release_year }}
                    </span>
                    <span class="px-3 py-1 rounded-full bg-white/10 text-zinc-200">
                        Rating {{ $series->age_rating }}
                    </span>
                    <span class="px-3 py-1 rounded-full bg-amber-500/15 text-amber-300 border border-amber-500/30">
                        {{ $series->episodes->count() }} Episode
                    </span>
                    <span class="px-3 py-1 rounded-full bg-white/5 text-zinc-400">
                        {{ $watchlistCount }} Disimpan
                    </span>
                </div>

                <h1 class="text-2xl sm:text-4xl font-extrabold text-white">{{ $series->title }}</h1>

                <div class="text-sm sm:text-base text-zinc-300 leading-relaxed max-w-3xl">
                    {!! nl2br(e(strip_tags($series->description))) !!}
                </div>

                <div class="pt-3 flex flex-wrap items-center gap-3">
                    @if($series->episodes->isNotEmpty())
                        <a href="{{ route('series.watch', [$series, $series->episodes->first()->episode_number]) }}"
                           class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-rose-600 hover:bg-rose-500 text-white font-semibold text-sm shadow-lg shadow-rose-600/30 transition">
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                            Tonton Episode 1
                        </a>
                    @endif

                    @auth
                        <form action="{{ route('series.watchlist.toggle', $series) }}" method="POST">
                            @csrf
                            <button type="submit"
                                class="inline-flex items-center gap-2 px-5 py-3 rounded-xl border text-sm font-semibold transition {{ $isWishlisted ? 'bg-amber-500/15 border-amber-500/40 text-amber-300' : 'bg-white/5 border-white/15 text-zinc-200 hover:bg-white/10' }}">
                                <svg class="w-4 h-4 {{ $isWishlisted ? 'fill-amber-400 text-amber-400' : 'fill-none stroke-current' }}" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/>
                                </svg>
                                {{ $isWishlisted ? 'Tersimpan di Daftar Saya' : 'Simpan ke Daftar Saya' }}
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-white/5 border border-white/15 text-sm font-semibold text-zinc-300 hover:bg-white/10 transition">
                            Masuk untuk Simpan ke Daftar
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </section>

    {{-- Daftar Episode --}}
    <section class="space-y-4">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-bold text-white">Daftar Episode</h2>
            <span class="text-xs text-zinc-400">Episode bertanda gembok dapat dibuka dengan koin</span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @forelse($series->episodes as $episode)
                @php
                    $isFree = ! $episode->is_locked || $episode->unlock_cost <= 0;
                    $isUnlocked = $isFree || in_array($episode->id, $unlockedIds, true);
                    $progress = $progressByEpisode->get($episode->id);
                @endphp
                <div class="p-4 rounded-2xl bg-cinema-900 border border-white/10 hover:border-white/25 transition flex items-center justify-between gap-4">
                    <div class="min-w-0 space-y-1">
                        <div class="flex items-center gap-2">
                            <span class="px-2.5 py-0.5 rounded-md bg-white/10 text-xs font-bold text-white">
                                Eps {{ $episode->episode_number }}
                            </span>
                            @if($isFree)
                                <span class="px-2 py-0.5 rounded-md bg-emerald-500/15 text-emerald-300 text-[11px] font-semibold">
                                    Gratis
                                </span>
                            @elseif($isUnlocked)
                                <span class="px-2 py-0.5 rounded-md bg-sky-500/15 text-sky-300 text-[11px] font-semibold">
                                    Sudah Dibuka
                                </span>
                            @else
                                <span class="px-2 py-0.5 rounded-md bg-amber-500/15 text-amber-300 text-[11px] font-semibold inline-flex items-center gap-1">
                                    🔒 {{ $episode->unlock_cost }} Koin
                                </span>
                            @endif

                            @if($progress)
                                <span class="text-[11px] text-zinc-400">
                                    {{ $progress->is_completed ? '✓ Selesai' : '⏱ ' . $progress->last_watched_at }}
                                </span>
                            @endif
                        </div>

                        <h3 class="font-bold text-sm sm:text-base text-white truncate">{{ $episode->title }}</h3>
                        @if($episode->description)
                            <p class="text-xs text-zinc-400 line-clamp-2">{{ $episode->description }}</p>
                        @endif
                    </div>

                    <div class="shrink-0">
                        <a href="{{ route('series.watch', [$series, $episode->episode_number]) }}"
                           class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs font-semibold transition {{ $isUnlocked ? 'bg-rose-600 hover:bg-rose-500 text-white' : 'bg-amber-500 hover:bg-amber-400 text-black' }}">
                            {{ $isUnlocked ? 'Putar' : 'Buka' }}
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-span-full p-8 rounded-2xl bg-cinema-900 border border-white/10 text-center text-zinc-400">
                    Belum ada episode yang tersedia untuk series ini.
                </div>
            @endforelse
        </div>
    </section>

    {{-- Related Series --}}
    @if($relatedSeries->isNotEmpty())
        <section class="space-y-4">
            <h2 class="text-xl font-bold text-white">Drama Serupa</h2>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                @foreach($relatedSeries as $item)
                    <x-series-card :series="$item" />
                @endforeach
            </div>
        </section>
    @endif
</div>
@endsection

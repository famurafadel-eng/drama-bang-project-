@extends('layouts.app')

@section('title', $series->title . ' - Episode ' . $episode->episode_number . ' — DramaBang')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-6">

    {{-- Breadcrumb --}}
    <div class="flex flex-wrap items-center justify-between gap-2 text-sm text-zinc-400">
        <div class="flex items-center gap-2">
            <a href="{{ route('home') }}" class="hover:text-white">Beranda</a>
            <span>/</span>
            <a href="{{ route('series.show', $series) }}" class="hover:text-white">{{ $series->title }}</a>
            <span>/</span>
            <span class="text-white font-semibold">Episode {{ $episode->episode_number }}</span>
        </div>
        <a href="{{ route('series.show', $series) }}" class="text-xs px-3 py-1.5 rounded-lg bg-white/5 hover:bg-white/10 text-zinc-200 transition">
            ← Kembali ke Detail Series
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-[1fr_340px] gap-6 items-start">

        {{-- Video Player / Unlock Gate --}}
        <div class="space-y-4">
            @if($isUnlocked)
                <div class="rounded-3xl overflow-hidden bg-black border border-white/10 shadow-2xl">
                    <video
                        id="drama-player"
                        class="w-full aspect-video bg-black"
                        controls
                        playsinline
                        poster="{{ $series->thumbnail_url }}"
                    >
                        <source src="{{ $episode->video_url }}" type="video/mp4">
                        Browser Anda tidak mendukung pemutar video HTML5.
                    </video>
                </div>
            @else
                <div class="rounded-3xl bg-cinema-900 border border-amber-500/30 p-8 sm:p-12 text-center space-y-5 shadow-2xl">
                    <div class="w-16 h-16 mx-auto rounded-2xl bg-amber-500/15 border border-amber-500/30 flex items-center justify-center text-3xl">
                        🔒
                    </div>
                    <div class="space-y-2 max-w-md mx-auto">
                        <h2 class="text-xl sm:text-2xl font-bold text-white">
                            Episode {{ $episode->episode_number }} Terkunci
                        </h2>
                        <p class="text-sm text-zinc-400">
                            Buka episode <span class="text-white font-semibold">{{ $episode->title }}</span> menggunakan
                            <span class="text-amber-400 font-bold">{{ $episode->unlock_cost }} Koin</span> untuk langsung menonton.
                        </p>
                    </div>

                    @auth
                        <div class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-white/5 border border-white/10 text-sm">
                            <span class="text-zinc-400">Saldo Koin Anda:</span>
                            <span class="font-bold text-amber-400">{{ number_format($coinBalance) }} Koin</span>
                        </div>

                        <div class="flex flex-wrap items-center justify-center gap-3 pt-2">
                            @if($coinBalance >= $episode->unlock_cost)
                                <form action="{{ route('series.unlock', [$series, $episode->episode_number]) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="px-6 py-3 rounded-xl bg-amber-500 hover:bg-amber-400 text-black font-bold text-sm shadow-lg shadow-amber-500/25 transition">
                                        Buka Sekarang ({{ $episode->unlock_cost }} Koin)
                                    </button>
                                </form>
                            @else
                                <a href="{{ route('wallet.top-up') }}" class="px-6 py-3 rounded-xl bg-rose-600 hover:bg-rose-500 text-white font-bold text-sm shadow-lg shadow-rose-600/25 transition">
                                    Koin Kurang — Top Up / Klaim Bonus Harian
                                </a>
                            @endif
                        </div>
                    @else
                        <div class="flex flex-wrap items-center justify-center gap-3 pt-2">
                            <a href="{{ route('login') }}" class="px-6 py-3 rounded-xl bg-rose-600 hover:bg-rose-500 text-white font-bold text-sm transition">
                                Masuk untuk Membuka Episode
                            </a>
                            <a href="{{ route('register') }}" class="px-6 py-3 rounded-xl bg-white/10 hover:bg-white/20 text-white font-semibold text-sm transition">
                                Daftar (+25 Koin Gratis)
                            </a>
                        </div>
                    @endauth
                </div>
            @endif

            {{-- Info Episode & Navigasi Prev/Next --}}
            <div class="p-5 rounded-2xl bg-cinema-900 border border-white/10 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <p class="text-xs text-rose-400 font-semibold uppercase tracking-wider">
                        {{ $series->title }} • Episode {{ $episode->episode_number }}
                    </p>
                    <h1 class="text-xl font-bold text-white mt-0.5">{{ $episode->title }}</h1>
                    @if($episode->description)
                        <p class="text-sm text-zinc-400 mt-1">{{ $episode->description }}</p>
                    @endif
                    @auth
                        @if($isUnlocked)
                            <p id="progress-status" class="text-xs text-emerald-400 mt-2">
                                Progres tontonan otomatis tersimpan ke akun Anda.
                            </p>
                        @endif
                    @endauth
                </div>

                <div class="flex items-center gap-2 shrink-0">
                    @if($previousEpisode)
                        <a href="{{ route('series.watch', [$series, $previousEpisode->episode_number]) }}"
                           class="px-4 py-2 rounded-xl bg-white/5 hover:bg-white/10 border border-white/10 text-xs font-semibold text-zinc-200 transition">
                            ← Eps {{ $previousEpisode->episode_number }}
                        </a>
                    @endif
                    @if($nextEpisode)
                        <a href="{{ route('series.watch', [$series, $nextEpisode->episode_number]) }}"
                           class="px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-500 text-xs font-semibold text-white transition">
                            Eps {{ $nextEpisode->episode_number }} →
                        </a>
                    @endif
                </div>
            </div>
        </div>

        {{-- Sidebar Episode List --}}
        <aside class="rounded-2xl bg-cinema-900 border border-white/10 p-4 space-y-3">
            <h3 class="font-bold text-sm text-white uppercase tracking-wider px-1">
                Semua Episode ({{ $series->episodes->count() }})
            </h3>

            <div class="space-y-2 max-h-[520px] overflow-y-auto pr-1">
                @foreach($series->episodes as $item)
                    @php
                        $active = $item->id === $episode->id;
                        $unlocked = ! $item->is_locked || $item->unlock_cost <= 0 || in_array($item->id, $unlockedIds, true);
                    @endphp
                    <a href="{{ route('series.watch', [$series, $item->episode_number]) }}"
                       class="block p-3 rounded-xl border transition {{ $active ? 'bg-rose-600/15 border-rose-500/50 text-white' : 'bg-cinema-800/60 border-white/5 text-zinc-300 hover:border-white/20' }}">
                        <div class="flex items-center justify-between gap-2 text-xs">
                            <span class="font-bold">Episode {{ $item->episode_number }}</span>
                            @if($unlocked)
                                <span class="text-emerald-400">{{ $active ? 'Sedang diputar' : 'Terbuka' }}</span>
                            @else
                                <span class="text-amber-400">🔒 {{ $item->unlock_cost }} Koin</span>
                            @endif
                        </div>
                        <p class="text-xs text-zinc-400 truncate mt-1">{{ $item->title }}</p>
                    </a>
                @endforeach
            </div>
        </aside>
    </div>
</div>
@endsection

@push('scripts')
@auth
@if($isUnlocked)
<script>
    const video = document.getElementById('drama-player');
    const progressStatus = document.getElementById('progress-status');
    const progressUrl = @json(route('series.progress', [$series, $episode->episode_number]));
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    const resumeSeconds = {{ (int) $resumeSeconds }};

    if (video) {
        video.addEventListener('loadedmetadata', () => {
            if (resumeSeconds > 0 && resumeSeconds < video.duration) {
                video.currentTime = resumeSeconds;
            }
        });

        let lastSaved = -1;
        const sendProgress = (completed = false) => {
            const current = Math.floor(video.currentTime || 0);
            if (!completed && Math.abs(current - lastSaved) < 5) {
                return;
            }
            lastSaved = current;

            fetch(progressUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({
                    seconds: current,
                    is_completed: completed,
                }),
            }).then(() => {
                if (progressStatus) {
                    progressStatus.textContent = completed
                        ? 'Episode selesai ditonton dan tersimpan.'
                        : `Progres tersimpan di ${new Date(current * 1000).toISOString().substring(11, 19)}.`;
                }
            }).catch(() => {});
        };

        video.addEventListener('timeupdate', () => sendProgress(false));
        video.addEventListener('pause', () => sendProgress(false));
        video.addEventListener('ended', () => sendProgress(true));
    }
</script>
@endif
@endauth
@endpush

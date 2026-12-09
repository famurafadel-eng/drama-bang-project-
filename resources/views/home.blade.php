@extends('layouts.app')

@section('title', 'DramaBang — Nonton Drama Pendek Favoritmu')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-10">

    {{-- Hero Banner Carousel --}}
    @if($banners->isNotEmpty() && $search === '' && $genreSlug === '')
        <section class="relative rounded-3xl overflow-hidden border border-white/10 bg-cinema-900 shadow-2xl">
            <div id="hero-slider" class="relative h-[300px] sm:h-[400px] lg:h-[440px]">
                @foreach($banners as $idx => $banner)
                    <div class="hero-slide absolute inset-0 transition-opacity duration-700 {{ $idx === 0 ? 'opacity-100 z-10' : 'opacity-0 z-0' }}">
                        <img src="{{ $banner->image_url }}" alt="{{ $banner->title }}" class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-r from-cinema-950 via-cinema-950/75 to-transparent"></div>
                        <div class="absolute inset-0 flex flex-col justify-end p-6 sm:p-10 lg:p-12 max-w-2xl">
                            <span class="inline-flex w-fit items-center gap-1.5 px-3 py-1 rounded-full bg-rose-600/90 text-xs font-bold uppercase tracking-wider text-white mb-3">
                                Sorotan Utama
                            </span>
                            <h1 class="text-2xl sm:text-4xl font-extrabold text-white leading-tight">
                                {{ $banner->title }}
                            </h1>
                            <p class="mt-2 text-sm sm:text-base text-zinc-300">
                                Streaming drama pendek eksklusif berkualitas tinggi. Episode awal gratis, buka episode lanjutan dengan koin.
                            </p>
                            <div class="mt-5 flex flex-wrap items-center gap-3">
                                <a href="{{ $banner->link }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-500 text-white font-semibold text-sm shadow-lg shadow-rose-600/30 transition">
                                    <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                                    Tonton Sekarang
                                </a>
                                @guest
                                    <a href="{{ route('register') }}" class="px-5 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 text-white font-semibold text-sm backdrop-blur-sm transition">
                                        Daftar (+25 Koin Gratis)
                                    </a>
                                @endguest
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            @if($banners->count() > 1)
                <div class="absolute bottom-5 right-6 z-20 flex items-center gap-2">
                    @foreach($banners as $idx => $banner)
                        <button type="button" data-slide="{{ $idx }}" class="hero-dot h-2 rounded-full transition-all {{ $idx === 0 ? 'w-7 bg-rose-500' : 'w-2.5 bg-white/40 hover:bg-white/70' }}"></button>
                    @endforeach
                </div>
            @endif
        </section>
    @endif

    {{-- Continue Watching --}}
    @if($continueWatching->isNotEmpty() && $search === '' && $genreSlug === '')
        <section>
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-xl font-bold text-white flex items-center gap-2">
                    <span class="w-1.5 h-6 rounded-full bg-amber-500"></span>
                    Lanjutkan Menonton
                </h2>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                @foreach($continueWatching as $progress)
                    @php
                        $ep = $progress->seriesEpisode;
                        $s = $ep->series;
                    @endphp
                    <a href="{{ route('series.watch', [$s, $ep->episode_number]) }}" class="flex items-center gap-3.5 p-3 rounded-2xl bg-cinema-900 border border-white/10 hover:border-amber-500/50 transition group">
                        <img src="{{ $s->thumbnail_url }}" alt="{{ $s->title }}" class="w-16 h-20 rounded-xl object-cover shrink-0">
                        <div class="min-w-0 flex-1">
                            <p class="text-xs text-amber-400 font-semibold">
                                Episode {{ $ep->episode_number }} • {{ $progress->is_completed ? 'Selesai' : 'Terhenti di ' . $progress->last_watched_at }}
                            </p>
                            <h3 class="font-bold text-sm text-white group-hover:text-amber-300 truncate mt-0.5">{{ $s->title }}</h3>
                            <p class="text-xs text-zinc-400 truncate">{{ $ep->title }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    {{-- Genre Filter & Search bar --}}
    <section class="space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('home', array_filter(['q' => $search])) }}"
                   class="px-4 py-1.5 rounded-full text-xs sm:text-sm font-medium border transition {{ $genreSlug === '' ? 'bg-rose-600 border-rose-600 text-white' : 'bg-cinema-900 border-white/10 text-zinc-300 hover:border-white/30' }}">
                    Semua Genre
                </a>
                @foreach($genres as $genre)
                    <a href="{{ route('home', array_filter(['genre' => $genre->slug, 'q' => $search])) }}"
                       class="px-4 py-1.5 rounded-full text-xs sm:text-sm font-medium border transition {{ $genreSlug === $genre->slug ? 'bg-rose-600 border-rose-600 text-white' : 'bg-cinema-900 border-white/10 text-zinc-300 hover:border-white/30' }}">
                        {{ $genre->name }} ({{ $genre->series_count }})
                    </a>
                @endforeach
            </div>

            @if($search !== '' || $genreSlug !== '')
                <a href="{{ route('home') }}" class="text-xs text-rose-400 hover:text-rose-300 underline">
                    Reset Filter
                </a>
            @endif
        </div>
    </section>

    {{-- Filtered or Search Results --}}
    @if($search !== '' || $genreSlug !== '')
        <section>
            <h2 class="text-xl font-bold text-white mb-4">
                Hasil Katalog
                @if($search !== '') untuk "{{ $search }}" @endif
                <span class="text-sm font-normal text-zinc-400">({{ $catalogSeries->count() }} series)</span>
            </h2>
            @if($catalogSeries->isEmpty())
                <div class="p-10 rounded-2xl bg-cinema-900 border border-white/10 text-center text-zinc-400">
                    Drama yang Anda cari belum ditemukan. Coba kata kunci atau genre lain.
                </div>
            @else
                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">
                    @foreach($catalogSeries as $item)
                        <x-series-card :series="$item" />
                    @endforeach
                </div>
            @endif
        </section>
    @else
        {{-- Trending --}}
        @if($trendingSeries->isNotEmpty())
            <section>
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-xl font-bold text-white flex items-center gap-2">
                        <span class="w-1.5 h-6 rounded-full bg-rose-500"></span>
                        Sedang Trending
                    </h2>
                </div>
                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">
                    @foreach($trendingSeries as $item)
                        <x-series-card :series="$item" />
                    @endforeach
                </div>
            </section>
        @endif

        {{-- Top Choice --}}
        @if($topChoiceSeries->isNotEmpty())
            <section>
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-xl font-bold text-white flex items-center gap-2">
                        <span class="w-1.5 h-6 rounded-full bg-amber-500"></span>
                        Pilihan Editor (Top Choice)
                    </h2>
                </div>
                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">
                    @foreach($topChoiceSeries as $item)
                        <x-series-card :series="$item" />
                    @endforeach
                </div>
            </section>
        @endif

        {{-- All Drama --}}
        <section>
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-xl font-bold text-white flex items-center gap-2">
                    <span class="w-1.5 h-6 rounded-full bg-indigo-500"></span>
                    Semua Katalog Drama
                </h2>
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">
                @foreach($catalogSeries as $item)
                    <x-series-card :series="$item" />
                @endforeach
            </div>
        </section>
    @endif
</div>
@endsection

@push('scripts')
<script>
    const slides = document.querySelectorAll('.hero-slide');
    const dots = document.querySelectorAll('.hero-dot');
    if (slides.length > 1) {
        let current = 0;
        const showSlide = (idx) => {
            slides.forEach((el, i) => {
                el.classList.toggle('opacity-100', i === idx);
                el.classList.toggle('z-10', i === idx);
                el.classList.toggle('opacity-0', i !== idx);
                el.classList.toggle('z-0', i !== idx);
            });
            dots.forEach((dot, i) => {
                dot.classList.toggle('w-7', i === idx);
                dot.classList.toggle('bg-rose-500', i === idx);
                dot.classList.toggle('w-2.5', i !== idx);
                dot.classList.toggle('bg-white/40', i !== idx);
            });
            current = idx;
        };
        dots.forEach((dot) => {
            dot.addEventListener('click', () => showSlide(Number(dot.dataset.slide)));
        });
        setInterval(() => showSlide((current + 1) % slides.length), 6000);
    }
</script>
@endpush

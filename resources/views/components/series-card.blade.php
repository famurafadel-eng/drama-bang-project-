@props(['series'])

<a href="{{ route('series.show', $series) }}" class="group block rounded-2xl overflow-hidden bg-cinema-900 border border-white/10 hover:border-rose-500/50 transition duration-300 hover:-translate-y-1 shadow-lg shadow-black/40">
    <div class="relative aspect-[3/4] overflow-hidden bg-cinema-800">
        <img
            src="{{ $series->thumbnail_url }}"
            alt="{{ $series->title }}"
            class="w-full h-full object-cover group-hover:scale-105 transition duration-500"
        >
        <div class="absolute inset-0 bg-gradient-to-t from-cinema-950 via-cinema-950/20 to-transparent"></div>

        <div class="absolute top-2.5 left-2.5 right-12 flex flex-wrap gap-1">
            @if($series->is_trending)
                <span class="px-1.5 py-0.5 rounded-md bg-rose-600/95 text-[9px] font-bold uppercase tracking-wider text-white">
                    Trending
                </span>
            @endif
            @if($series->is_top_choice)
                <span class="px-1.5 py-0.5 rounded-md bg-amber-500/95 text-[9px] font-bold uppercase tracking-wider text-black">
                    Top
                </span>
            @endif
        </div>

        <span class="absolute top-2.5 right-2.5 px-2 py-0.5 rounded-md bg-black/70 border border-white/15 text-[11px] font-semibold text-zinc-200">
            {{ $series->age_rating }}
        </span>

        <div class="absolute bottom-2.5 left-2.5 right-2.5 flex items-center justify-between text-xs text-zinc-300">
            <span class="px-2 py-0.5 rounded-md bg-white/10 backdrop-blur-sm">
                {{ $series->genre?->name ?? 'Drama' }}
            </span>
            <span class="font-medium">{{ $series->episodes_count ?? $series->episodes->count() }} Eps</span>
        </div>
    </div>

    <div class="p-3.5">
        <h3 class="font-bold text-sm sm:text-base text-white group-hover:text-rose-400 transition line-clamp-1">
            {{ $series->title }}
        </h3>
        <p class="mt-1 text-xs text-zinc-400 line-clamp-2">
            {{ strip_tags($series->description) }}
        </p>
    </div>
</a>

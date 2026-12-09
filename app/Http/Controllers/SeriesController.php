<?php

namespace App\Http\Controllers;

use App\Models\Series;
use App\Models\SeriesEpisode;
use App\Models\UnlockedEpisode;
use App\Models\Wallet;
use App\Models\Watchlist;
use App\Models\WatchProgress;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class SeriesController extends Controller
{
    public function show(Series $series): View
    {
        $series->load(['genre', 'episodes']);
        $user = Auth::user();

        $unlockedIds = $user
            ? $user->unlockedEpisodes()->pluck('episode_id')->all()
            : [];

        $progressByEpisode = $user
            ? $user->watchProgress()->get()->keyBy('series_episode_id')
            : collect();

        $isWishlisted = $user
            ? Watchlist::where('user_id', $user->id)->where('series_id', $series->id)->exists()
            : false;

        $watchlistCount = $series->watchlists()->count();

        $relatedSeries = Series::with('genre')
            ->withCount('episodes')
            ->where('genre_id', $series->genre_id)
            ->where('id', '!=', $series->id)
            ->take(4)
            ->get();

        return view('series.show', compact(
            'series',
            'unlockedIds',
            'progressByEpisode',
            'isWishlisted',
            'watchlistCount',
            'relatedSeries'
        ));
    }

    public function watch(Series $series, int $episodeNumber): View
    {
        $series->load(['genre', 'episodes']);
        $episode = $series->episodes->firstWhere('episode_number', $episodeNumber);

        abort_if(! $episode, 404);

        $user = Auth::user();
        $isUnlocked = $episode->isUnlockedFor($user);

        $unlockedIds = $user
            ? $user->unlockedEpisodes()->pluck('episode_id')->all()
            : [];

        $currentProgress = $user
            ? WatchProgress::where('user_id', $user->id)
                ->where('series_episode_id', $episode->id)
                ->first()
            : null;

        $resumeSeconds = 0;
        if ($currentProgress?->last_watched_at) {
            $parts = array_map('intval', explode(':', (string) $currentProgress->last_watched_at));
            if (count($parts) === 3) {
                $resumeSeconds = ($parts[0] * 3600) + ($parts[1] * 60) + $parts[2];
            }
        }

        $previousEpisode = $series->episodes
            ->where('episode_number', '<', $episode->episode_number)
            ->sortByDesc('episode_number')
            ->first();

        $nextEpisode = $series->episodes
            ->where('episode_number', '>', $episode->episode_number)
            ->sortBy('episode_number')
            ->first();

        $coinBalance = $user?->wallet?->coin_balance ?? 0;

        return view('series.watch', compact(
            'series',
            'episode',
            'isUnlocked',
            'unlockedIds',
            'resumeSeconds',
            'previousEpisode',
            'nextEpisode',
            'coinBalance'
        ));
    }

    public function unlock(Series $series, int $episodeNumber): RedirectResponse
    {
        $episode = SeriesEpisode::where('series_id', $series->id)
            ->where('episode_number', $episodeNumber)
            ->firstOrFail();

        $user = Auth::user();

        if ($episode->isUnlockedFor($user)) {
            return redirect()->route('series.watch', [$series, $episodeNumber])
                ->with('success', 'Episode ini sudah terbuka.');
        }

        $result = DB::transaction(function () use ($user, $episode): string {
            $alreadyUnlocked = UnlockedEpisode::where('user_id', $user->id)
                ->where('episode_id', $episode->id)
                ->exists();

            if ($alreadyUnlocked) {
                return 'already';
            }

            $wallet = Wallet::where('user_id', $user->id)->lockForUpdate()->first();
            if (! $wallet) {
                $wallet = $user->wallet()->create(['coin_balance' => 0]);
            }

            if ($wallet->coin_balance < $episode->unlock_cost) {
                return 'insufficient';
            }

            $wallet->decrement('coin_balance', $episode->unlock_cost);

            UnlockedEpisode::create([
                'user_id' => $user->id,
                'episode_id' => $episode->id,
            ]);

            return 'unlocked';
        });

        if ($result === 'insufficient') {
            return redirect()->route('wallet.top-up')
                ->with('error', 'Saldo koin tidak mencukupi untuk membuka episode ini (' . $episode->unlock_cost . ' Koin). Silakan top up atau klaim bonus harian.');
        }

        return redirect()->route('series.watch', [$series, $episodeNumber])
            ->with('success', 'Episode ' . $episode->episode_number . ' berhasil dibuka! Selamat menonton.');
    }

    public function saveProgress(Request $request, Series $series, int $episodeNumber): JsonResponse
    {
        $validated = $request->validate([
            'seconds' => ['required', 'integer', 'min:0', 'max:86399'],
            'is_completed' => ['sometimes', 'boolean'],
        ]);

        $episode = SeriesEpisode::where('series_id', $series->id)
            ->where('episode_number', $episodeNumber)
            ->firstOrFail();

        $seconds = (int) $validated['seconds'];
        $formattedTime = gmdate('H:i:s', $seconds);

        $progress = WatchProgress::updateOrCreate(
            [
                'user_id' => Auth::id(),
                'series_episode_id' => $episode->id,
            ],
            [
                'last_watched_at' => $formattedTime,
                'is_completed' => (bool) ($validated['is_completed'] ?? false),
            ]
        );

        return response()->json([
            'status' => 'ok',
            'last_watched_at' => $progress->last_watched_at,
            'is_completed' => $progress->is_completed,
        ]);
    }

    public function toggleWatchlist(Series $series): RedirectResponse
    {
        $existing = Watchlist::where('user_id', Auth::id())
            ->where('series_id', $series->id)
            ->first();

        if ($existing) {
            $existing->delete();
            return back()->with('success', 'Dihapus dari Daftar Saya.');
        }

        Watchlist::create([
            'user_id' => Auth::id(),
            'series_id' => $series->id,
        ]);

        return back()->with('success', 'Ditambahkan ke Daftar Saya!');
    }

    public function watchlist(): View
    {
        $items = Watchlist::with(['series.genre', 'series.episodes'])
            ->where('user_id', Auth::id())
            ->latest()
            ->get()
            ->filter(fn (Watchlist $item) => $item->series !== null);

        return view('watchlist.index', compact('items'));
    }
}

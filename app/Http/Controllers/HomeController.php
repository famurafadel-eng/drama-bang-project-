<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Genre;
use App\Models\Series;
use App\Models\WatchProgress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $genreSlug = trim((string) $request->query('genre', ''));

        $banners = Banner::latest()->get();
        $genres = Genre::withCount('series')->orderBy('name')->get();

        $catalogQuery = Series::with('genre')
            ->withCount('episodes')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($sub) use ($search) {
                    $sub->where('title', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->when($genreSlug !== '', function ($query) use ($genreSlug) {
                $query->whereHas('genre', fn ($q) => $q->where('slug', $genreSlug));
            });

        $catalogSeries = $catalogQuery->latest()->get();

        $trendingSeries = Series::with('genre')
            ->withCount('episodes')
            ->where('is_trending', true)
            ->latest()
            ->take(6)
            ->get();

        $topChoiceSeries = Series::with('genre')
            ->withCount('episodes')
            ->where('is_top_choice', true)
            ->latest()
            ->take(6)
            ->get();

        $continueWatching = collect();
        if (Auth::check()) {
            $continueWatching = WatchProgress::with(['seriesEpisode.series.genre'])
                ->where('user_id', Auth::id())
                ->orderByDesc('updated_at')
                ->take(4)
                ->get()
                ->filter(fn (WatchProgress $progress) => $progress->seriesEpisode && $progress->seriesEpisode->series);
        }

        return view('home', compact(
            'banners',
            'genres',
            'catalogSeries',
            'trendingSeries',
            'topChoiceSeries',
            'continueWatching',
            'search',
            'genreSlug'
        ));
    }
}

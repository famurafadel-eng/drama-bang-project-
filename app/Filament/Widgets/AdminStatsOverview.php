<?php

namespace App\Filament\Widgets;

use App\Models\CoinTopUp;
use App\Models\Series;
use App\Models\SeriesEpisode;
use App\Models\UnlockedEpisode;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class AdminStatsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $totalRevenue = (float) CoinTopUp::where('status', 'success')->sum('amount');
        $pendingTopUps = CoinTopUp::where('status', 'pending')->count();

        return [
            Stat::make('Total Pengguna', User::where('role', 'user')->count())
                ->description('Akun penonton terdaftar')
                ->color('primary'),

            Stat::make('Katalog Drama', Series::count() . ' Series')
                ->description(SeriesEpisode::count() . ' total episode tersedia')
                ->color('info'),

            Stat::make('Transaksi Top Up Sukses', 'Rp ' . number_format($totalRevenue, 0, ',', '.'))
                ->description($pendingTopUps . ' transaksi menunggu konfirmasi')
                ->color('success'),

            Stat::make('Episode Terbuka (Koin)', UnlockedEpisode::count())
                ->description('Total transaksi buka episode')
                ->color('warning'),
        ];
    }
}

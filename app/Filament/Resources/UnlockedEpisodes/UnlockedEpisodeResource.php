<?php

namespace App\Filament\Resources\UnlockedEpisodes;

use App\Filament\Resources\UnlockedEpisodes\Pages\ListUnlockedEpisodes;
use App\Models\UnlockedEpisode;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use UnitEnum;

class UnlockedEpisodeResource extends Resource
{
    protected static ?string $model = UnlockedEpisode::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-lock-open';

    protected static ?string $navigationLabel = 'Pembelian Episode';

    protected static ?string $pluralModelLabel = 'Riwayat Pembelian Episode';

    protected static string|UnitEnum|null $navigationGroup = 'Koin';

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit(Model $record): bool
    {
        return false;
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('user.name')
                    ->label('Pengguna')
                    ->searchable(),

                TextColumn::make('seriesEpisode.series.title')
                    ->label('Series')
                    ->searchable(),

                TextColumn::make('seriesEpisode.episode_number')
                    ->label('Eps')
                    ->prefix('Eps '),

                TextColumn::make('seriesEpisode.title')
                    ->label('Judul Episode'),

                TextColumn::make('seriesEpisode.unlock_cost')
                    ->label('Biaya Koin')
                    ->suffix(' Koin'),

                TextColumn::make('created_at')
                    ->label('Waktu Transaksi')
                    ->dateTime('d-m-Y H:i:s')
                    ->sortable(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListUnlockedEpisodes::route('/'),
        ];
    }
}

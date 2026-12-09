<?php

namespace App\Filament\Resources\CoinPackages;

use App\Filament\Resources\CoinPackages\Pages\CreateCoinPackage;
use App\Filament\Resources\CoinPackages\Pages\EditCoinPackage;
use App\Filament\Resources\CoinPackages\Pages\ListCoinPackages;
use App\Models\CoinPackage;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\RawJs;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use UnitEnum;

class CoinPackageResource extends Resource
{
    protected static ?string $model = CoinPackage::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-circle-stack';

    protected static ?string $navigationLabel = 'Harga Koin';

    protected static ?string $pluralModelLabel = 'Harga Koin';

    protected static string|UnitEnum|null $navigationGroup = 'Koin';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->required()
                    ->maxLength(255)
                    ->label('Nama'),

                TextInput::make('coin_amount')
                    ->required()
                    ->numeric()
                    ->label('Jumlah Koin')
                    ->default(0),

                TextInput::make('bonus_amount')
                    ->required()
                    ->numeric()
                    ->label('Bonus Koin')
                    ->default(0),

                TextInput::make('price')
                    ->mask(RawJs::make('$money($input)'))
                    ->stripCharacters(',')
                    ->numeric()
                    ->prefix('Rp')
                    ->required()
                    ->label('Harga'),

                Toggle::make('is_active')
                    ->label('Aktif')
                    ->default(true),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                    ->label('Nama'),

                TextColumn::make('coin_amount')
                    ->label('Jumlah Koin'),

                TextColumn::make('bonus_amount')
                    ->label('Bonus Koin'),

                TextColumn::make('price')
                    ->formatStateUsing(fn ($state) => 'Rp ' . number_format($state, 0, ',', '.'))
                    ->label('Harga'),

                ToggleColumn::make('is_active')
                    ->label('Aktif'),

                TextColumn::make('display_order')
                    ->label('Urutan'),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make()
                    ->label('Ubah'),
                DeleteAction::make()
                    ->label('Hapus')
                    ->successNotificationTitle('Paket koin berhasil dihapus'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->reorderable('display_order');
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListCoinPackages::route('/'),
            'create' => CreateCoinPackage::route('/create'),
            'edit' => EditCoinPackage::route('/{record}/edit'),
        ];
    }
}
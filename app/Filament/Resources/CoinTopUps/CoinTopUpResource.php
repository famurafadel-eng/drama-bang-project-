<?php

namespace App\Filament\Resources\CoinTopUps;

use App\Filament\Resources\CoinTopUps\Pages\CreateCoinTopUp;
use App\Filament\Resources\CoinTopUps\Pages\EditCoinTopUp;
use App\Filament\Resources\CoinTopUps\Pages\ListCoinTopUps;
use App\Models\CoinPackage;
use App\Models\CoinTopUp;
use App\Models\User;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use UnitEnum;

class CoinTopUpResource extends Resource
{
    protected static ?string $model = CoinTopUp::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-currency-dollar';

    protected static ?string $navigationLabel = 'Top Up Koin';

    protected static ?string $pluralModelLabel = 'Top Up Koin';

    protected static string|UnitEnum|null $navigationGroup = 'Koin';

    public static function canEdit(Model $record): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('code')
                    ->default('TOPUP-' . Str::random(10))
                    ->readOnly(),

                Select::make('user_id')
                    ->label('User')
                    ->options(User::all()->pluck('name', 'id'))
                    ->required()
                    ->searchable(),

                Select::make('coin_package_id')
                    ->label('Paket Koin')
                    ->options(CoinPackage::all()->pluck('title', 'id'))
                    ->required()
                    ->searchable(),

                Select::make('payment_method')
                    ->label('Metode Pembayaran')
                    ->options([
                        'QRIS' => 'QRIS',
                        'Transfer Bank' => 'Transfer Bank',
                        'E-Wallet' => 'E-Wallet',
                        'Admin Manual' => 'Admin Manual',
                    ])
                    ->default('Admin Manual')
                    ->required(),

                Select::make('status')
                    ->label('Status')
                    ->options([
                        'pending' => 'Pending',
                        'success' => 'Success',
                        'failed' => 'Failed',
                    ])
                    ->default('success')
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('code')
                    ->label('Kode Transaksi')
                    ->searchable()
                    ->copyable(),

                TextColumn::make('user.name')
                    ->label('User')
                    ->searchable(),

                TextColumn::make('package.title')
                    ->label('Paket Koin'),

                TextColumn::make('coin_amount')
                    ->label('Jumlah Koin')
                    ->numeric(),

                TextColumn::make('amount')
                    ->formatStateUsing(fn ($state) => 'Rp ' . number_format((float) $state, 0, ',', '.'))
                    ->label('Total Harga'),

                TextColumn::make('payment_method')
                    ->label('Metode')
                    ->default('QRIS'),

                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'success' => 'success',
                        'pending' => 'warning',
                        'failed' => 'danger',
                        default => 'gray',
                    })
                    ->label('Status'),

                TextColumn::make('created_at')
                    ->label('Tanggal Top Up')
                    ->dateTime('d-m-Y H:i:s')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('user_id')
                    ->label('User')
                    ->options(fn () => User::pluck('name', 'id'))
                    ->searchable(),

                SelectFilter::make('coin_package_id')
                    ->label('Paket Koin')
                    ->options(fn () => CoinPackage::pluck('title', 'id'))
                    ->searchable(),

                SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'pending' => 'Pending',
                        'success' => 'Success',
                        'failed' => 'Failed',
                    ]),
            ])
            ->recordActions([
                Action::make('approve')
                    ->label('Konfirmasi')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->requiresConfirmation()
                    ->visible(fn (CoinTopUp $record): bool => $record->status === 'pending')
                    ->action(function (CoinTopUp $record): void {
                        DB::transaction(function () use ($record): void {
                            $locked = CoinTopUp::whereKey($record->id)->lockForUpdate()->firstOrFail();

                            if ($locked->status !== 'pending') {
                                return;
                            }

                            $wallet = $locked->user->wallet()->lockForUpdate()->firstOrCreate(
                                [],
                                ['coin_balance' => 0]
                            );

                            $wallet->increment('coin_balance', $locked->coin_amount);
                            $locked->update(['status' => 'success']);
                        });

                        Notification::make()
                            ->title('Top up dikonfirmasi dan koin ditambahkan')
                            ->success()
                            ->send();
                    }),

                Action::make('reject')
                    ->label('Tolak')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->visible(fn (CoinTopUp $record): bool => $record->status === 'pending')
                    ->action(function (CoinTopUp $record): void {
                        $record->update(['status' => 'failed']);

                        Notification::make()
                            ->title('Top up ditandai gagal')
                            ->warning()
                            ->send();
                    }),
            ])
            ->toolbarActions([
                //
            ]);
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
            'index' => ListCoinTopUps::route('/'),
            'create' => CreateCoinTopUp::route('/create'),
            'edit' => EditCoinTopUp::route('/{record}/edit'),
        ];
    }
}
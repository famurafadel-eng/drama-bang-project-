<?php

namespace App\Filament\Resources\CoinTopUps\Pages;

use App\Filament\Resources\CoinTopUps\CoinTopUpResource;
use App\Models\CoinPackage;
use Filament\Resources\Pages\CreateRecord;
use Override;

class CreateCoinTopUp extends CreateRecord
{
    protected static string $resource = CoinTopUpResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getCreatedNotificationTitle(): ?string
    {
        return 'Top Up Koin Berhasil';
    }

    #[Override]
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $coinPackage = CoinPackage::find($data['coin_package_id']);

        $data['coin_amount'] = $coinPackage->coin_amount + $coinPackage->bonus_amount;
        $data['amount'] = $coinPackage->price;

        return $data;
    }

    protected function afterCreate(): void
    {
        if ($this->record->status === 'success') {
            $wallet = $this->record->user->wallet()->firstOrCreate(
                [],
                ['coin_balance' => 0]
            );

            $wallet->update([
                'coin_balance' => $wallet->coin_balance + $this->record->coin_amount,
            ]);
        }
    }
}
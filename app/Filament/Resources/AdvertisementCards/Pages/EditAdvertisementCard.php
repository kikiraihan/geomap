<?php

namespace App\Filament\Resources\AdvertisementCards\Pages;

use App\Filament\Resources\AdvertisementCards\AdvertisementCardResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditAdvertisementCard extends EditRecord
{
    protected static string $resource = AdvertisementCardResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}

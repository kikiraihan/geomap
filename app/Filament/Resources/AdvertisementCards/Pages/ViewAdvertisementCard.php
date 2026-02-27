<?php

namespace App\Filament\Resources\AdvertisementCards\Pages;

use App\Filament\Resources\AdvertisementCards\AdvertisementCardResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewAdvertisementCard extends ViewRecord
{
    protected static string $resource = AdvertisementCardResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}

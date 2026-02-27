<?php

namespace App\Filament\Resources\AdvertisementCards\Pages;

use App\Filament\Resources\AdvertisementCards\AdvertisementCardResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListAdvertisementCards extends ListRecords
{
    protected static string $resource = AdvertisementCardResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}

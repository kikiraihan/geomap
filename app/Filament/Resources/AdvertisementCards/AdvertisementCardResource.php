<?php

namespace App\Filament\Resources\AdvertisementCards;

use App\Filament\Resources\AdvertisementCards\Pages\CreateAdvertisementCard;
use UnitEnum;
use App\Filament\Resources\AdvertisementCards\Pages\EditAdvertisementCard;
use App\Filament\Resources\AdvertisementCards\Pages\ListAdvertisementCards;
use App\Filament\Resources\AdvertisementCards\Pages\ViewAdvertisementCard;
use App\Filament\Resources\AdvertisementCards\Schemas\AdvertisementCardForm;
use App\Filament\Resources\AdvertisementCards\Schemas\AdvertisementCardInfolist;
use App\Filament\Resources\AdvertisementCards\Tables\AdvertisementCardsTable;
use App\Models\AdvertisementCard;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class AdvertisementCardResource extends Resource
{
    protected static ?string $model = AdvertisementCard::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedMegaphone;

    protected static ?string $recordTitleAttribute = 'title';

    protected static ?string $navigationLabel = 'Iklan Card';

    protected static ?string $modelLabel = 'Iklan Card';

    protected static ?string $pluralModelLabel = 'Iklan Card';

    protected static UnitEnum|string|null $navigationGroup = 'Konten';

    // protected static ?string $navigationParentItem = 'Blog';

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return AdvertisementCardForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return AdvertisementCardInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AdvertisementCardsTable::configure($table);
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
            'index' => ListAdvertisementCards::route('/'),
            'create' => CreateAdvertisementCard::route('/create'),
            'view' => ViewAdvertisementCard::route('/{record}'),
            'edit' => EditAdvertisementCard::route('/{record}/edit'),
        ];
    }
}

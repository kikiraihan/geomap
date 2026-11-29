<?php

namespace App\Filament\Resources\ServiceTypes;

use App\Enums\FontAwesomeIcon;
use App\Filament\Resources\ServiceTypes\Pages\CreateServiceType;
use App\Filament\Resources\ServiceTypes\Pages\EditServiceType;
use App\Filament\Resources\ServiceTypes\Pages\ListServiceTypes;
use App\Models\ServiceType;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use UnitEnum;

/**
 * Tipe layanan secara umum — pengelompokan di halaman /layanan.
 */
class ServiceTypeResource extends Resource
{
    protected static ?string $model = ServiceType::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSquares2x2;

    protected static ?string $recordTitleAttribute = 'name';

    protected static ?string $navigationLabel = 'Tipe Layanan';

    protected static ?string $modelLabel = 'Tipe Layanan';

    protected static ?string $pluralModelLabel = 'Tipe Layanan';

    protected static UnitEnum|string|null $navigationGroup = 'Layanan';

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(1)->components([
            Section::make('Tipe Layanan')->schema([
                Grid::make(2)->schema([
                    TextInput::make('name')->label('Nama')->required()->maxLength(255)->placeholder('Pembuatan Peta'),
                    TextInput::make('slug')->label('Slug')->maxLength(255)->unique(ignoreRecord: true)
                        ->helperText('Kosongkan untuk dibuat otomatis. Dipakai sebagai anchor: /layanan#slug'),
                    Select::make('icon')->label('Icon (FontAwesome)')->options(FontAwesomeIcon::options())->searchable()->allowHtml(),
                    TextInput::make('sort_order')->label('Urutan')->numeric()->default(0),
                ]),
                Textarea::make('description')->label('Deskripsi')->rows(3),
                Toggle::make('is_active')->label('Tampil di website')->default(true),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label('Nama')->searchable()->sortable(),
                TextColumn::make('services_count')->label('Jumlah layanan')->counts('services')->sortable(),
                ToggleColumn::make('is_active')->label('Tampil'),
                TextColumn::make('sort_order')->label('Urutan')->sortable(),
            ])
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->recordActions([EditAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListServiceTypes::route('/'),
            'create' => CreateServiceType::route('/create'),
            'edit' => EditServiceType::route('/{record}/edit'),
        ];
    }
}

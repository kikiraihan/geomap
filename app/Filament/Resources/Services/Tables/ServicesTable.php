<?php

namespace App\Filament\Resources\Services\Tables;

use App\Models\Service;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class ServicesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Layanan')
                    ->searchable()
                    ->sortable()
                    ->description(fn (Service $record) => $record->tagline),
                TextColumn::make('type.name')
                    ->label('Tipe')
                    ->badge()
                    ->placeholder('Tanpa tipe')
                    ->sortable(),
                TextColumn::make('price_text')
                    ->label('Harga')
                    ->state(fn (Service $record) => $record->price_text ?? Service::PRICE_TYPES[$record->price_type] ?? '-'),
                TextColumn::make('duration')
                    ->label('Estimasi')
                    ->toggleable(),
                ToggleColumn::make('is_active')->label('Tampil'),
                ToggleColumn::make('is_featured')->label('Unggulan'),
                TextColumn::make('sort_order')->label('Urutan')->sortable(),
            ])
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->filters([
                SelectFilter::make('service_type_id')->label('Tipe')->relationship('type', 'name'),
                TernaryFilter::make('is_active')->label('Tampil di website'),
            ])
            ->recordActions([EditAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }
}

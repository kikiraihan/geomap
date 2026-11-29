<?php

namespace App\Filament\Resources\Services\Tables;

use App\Models\Service;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\ReplicateAction;
use Illuminate\Database\Eloquent\Collection;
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
                    ->description(fn (Service $record) => \Illuminate\Support\Str::limit((string) $record->tagline, 60))
                    ->wrap(),
                TextColumn::make('type.name')
                    ->label('Tipe')
                    ->badge()
                    ->placeholder('Tanpa tipe')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('price_text')
                    ->label('Harga')
                    ->state(fn (Service $record) => $record->price_text ?? ($record->price_type === 'quote' ? 'Sesuai kebutuhan' : (Service::PRICE_TYPES[$record->price_type] ?? '-'))),
                TextColumn::make('duration')
                    ->label('Estimasi')
                    ->placeholder('-')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('actual_margin_pct')
                    ->label('Margin')
                    ->state(fn (Service $record) => $record->actual_margin_pct)
                    ->suffix('%')
                    ->placeholder('-')
                    ->color(fn ($state) => $state !== null && $state < 20 ? 'danger' : null)
                    ->tooltip('Internal: dari biaya modal vs harga (tidak tampil ke pelanggan)')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('badge_label')->label('Badge')->badge()->color('warning')->placeholder('-')->toggleable(isToggledHiddenByDefault: true),
                ToggleColumn::make('show_price')->label('Harga tampil')->toggleable(),
                ToggleColumn::make('is_featured')->label('Unggulan'),
                ToggleColumn::make('is_active')->label('Tampil'),
                TextColumn::make('sort_order')->label('Urutan')->sortable(),
                TextColumn::make('updated_at')->label('Diubah')->since()->sortable()->toggleable(isToggledHiddenByDefault: true),
            ])
            // Dikelompokkan per tipe layanan, seperti tampilan di /layanan.
            ->defaultGroup(
                \Filament\Tables\Grouping\Group::make('type.name')
                    ->label('Tipe')
                    ->collapsible()
                    // Urut grup mengikuti urutan Tipe Layanan, bukan abjad.
                    ->orderQueryUsing(fn ($query, string $direction) => $query->orderBy(
                        \App\Models\ServiceType::select('sort_order')->whereColumn('service_types.id', 'services.service_type_id'),
                        $direction
                    ))
            )
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->filters([
                SelectFilter::make('service_type_id')->label('Tipe')->relationship('type', 'name'),
                TernaryFilter::make('is_active')->label('Tampil di website'),
            ])
            ->recordActions([
                EditAction::make(),
                ActionGroup::make([
                    ReplicateAction::make()
                        ->label('Duplikat')
                        ->excludeAttributes(['slug'])
                        ->mutateRecordDataUsing(function (array $data): array {
                            $data['name'] .= ' (salinan)';
                            $data['is_active'] = false;

                            return $data;
                        })
                        ->successNotificationTitle('Layanan diduplikat (disembunyikan dulu)'),
                    DeleteAction::make(),
                ]),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('activate')
                        ->label('Tampilkan di website')
                        ->icon('heroicon-o-eye')
                        ->action(fn (Collection $records) => $records->each->update(['is_active' => true]))
                        ->deselectRecordsAfterCompletion(),
                    BulkAction::make('deactivate')
                        ->label('Sembunyikan dari website')
                        ->icon('heroicon-o-eye-slash')
                        ->action(fn (Collection $records) => $records->each->update(['is_active' => false]))
                        ->deselectRecordsAfterCompletion(),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}

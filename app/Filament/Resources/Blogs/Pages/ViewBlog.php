<?php

namespace App\Filament\Resources\Blogs\Pages;

use App\Filament\Resources\Blogs\BlogResource;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;
use Filament\Support\Icons\Heroicon;

class ViewBlog extends ViewRecord
{
    protected static string $resource = BlogResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('livePreview')
                ->label('Live Preview')
                ->icon(Heroicon::OutlinedEye)
                ->color('info')
                ->url(fn () => route('guest.blog.show', $this->record->id))
                ->openUrlInNewTab()
                ->disabled(fn () => ! $this->record->is_published),
            EditAction::make(),
        ];
    }
}

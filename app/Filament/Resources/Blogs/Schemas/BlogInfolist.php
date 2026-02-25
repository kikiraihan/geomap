<?php

namespace App\Filament\Resources\Blogs\Schemas;

use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class BlogInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Konten Artikel')
                    ->schema([
                        TextEntry::make('title')->label('Judul'),
                        TextEntry::make('slug')->label('Slug'),
                        ImageEntry::make('gambar')->label('Gambar')->disk('blog'),
                        TextEntry::make('text')->label('Isi')->html(),
                    ]),

                Section::make('SEO & Publikasi')
                    ->schema([
                        TextEntry::make('meta_description')->label('Meta Description'),
                        TextEntry::make('meta_keyword')->label('Meta Keyword'),
                        TextEntry::make('is_published')
                            ->label('Status')
                            ->formatStateUsing(fn (bool $state) => $state ? 'Dipublikasikan' : 'Draft'),
                        TextEntry::make('published_at')->label('Tanggal Publikasi')->dateTime('d M Y H:i'),
                        TextEntry::make('created_at')->label('Dibuat')->dateTime('d M Y H:i'),
                        TextEntry::make('updated_at')->label('Diubah')->dateTime('d M Y H:i'),
                    ]),

                Section::make('Advertisement Cards')
                    ->schema([
                        RepeatableEntry::make('advertisementCards')
                            ->label('')
                            ->schema([
                                TextEntry::make('title')->label('Judul'),
                                TextEntry::make('icon')->label('Icon'),
                                TextEntry::make('message')->label('Pesan'),
                                TextEntry::make('whatsapp_number')->label('No. WA'),
                                TextEntry::make('button_text')->label('Teks Tombol'),
                            ])
                            ->columns(3),
                    ])
                    ->collapsible(),
            ]);
    }
}


<?php

namespace App\Filament\Resources\Blogs\Schemas;

use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class BlogInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                // ── SEO & Publikasi ──────────────────────────────────
                Section::make('SEO & Publikasi')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextEntry::make('title')
                                    ->label('Judul')
                                    ->columnSpanFull(),

                                TextEntry::make('slug')
                                    ->label('Slug URL')
                                    ->columnSpanFull(),

                                TextEntry::make('meta_description')
                                    ->label('Meta Description')
                                    ->columnSpanFull(),

                                TextEntry::make('meta_keyword')
                                    ->label('Meta Keyword')
                                    ->badge()
                                    ->separator(',')
                                    ->columnSpanFull(),

                                TextEntry::make('is_published')
                                    ->label('Status')
                                    ->badge()
                                    ->formatStateUsing(fn (bool $state) => $state ? 'Dipublikasikan' : 'Draft')
                                    ->color(fn (bool $state) => $state ? 'success' : 'warning'),

                                TextEntry::make('published_at')
                                    ->label('Tanggal Publikasi')
                                    ->dateTime('d M Y H:i'),

                                TextEntry::make('created_at')
                                    ->label('Dibuat')
                                    ->dateTime('d M Y H:i'),

                                TextEntry::make('updated_at')
                                    ->label('Diubah')
                                    ->dateTime('d M Y H:i'),
                            ]),
                    ])
                    ->collapsible(),

                // ── Konten Artikel ───────────────────────────────────
                Section::make('Konten Artikel')
                    ->schema([
                        ImageEntry::make('gambar')
                            ->label('Gambar Utama')
                            ->disk('blog')
                            ->columnSpanFull(),

                        TextEntry::make('text')
                            ->label('Isi Artikel')
                            ->html()
                            ->columnSpanFull(),
                    ]),

                // ── Advertisement Cards ──────────────────────────────
                Section::make('Advertisement Cards')
                    ->description('Card promosi yang tampil di sidebar blog.')
                    ->schema([
                        RepeatableEntry::make('advertisementCards')
                            ->label('')
                            ->schema([
                                Grid::make(2)
                                    ->schema([
                                        TextEntry::make('title')
                                            ->label('Judul Card'),

                                        TextEntry::make('icon')
                                            ->label('Icon Card (FontAwesome)'),
                                    ]),

                                TextEntry::make('message')
                                    ->label('Pesan Card')
                                    ->columnSpanFull(),

                                Grid::make(2)
                                    ->schema([
                                        TextEntry::make('whatsapp_number')
                                            ->label('Nomor WhatsApp'),

                                        TextEntry::make('whatsapp_message')
                                            ->label('Pesan WhatsApp'),
                                    ]),

                                Grid::make(2)
                                    ->schema([
                                        TextEntry::make('button_text')
                                            ->label('Teks Tombol'),

                                        TextEntry::make('button_icon')
                                            ->label('Icon Tombol (FontAwesome)'),
                                    ]),

                                Grid::make(4)
                                    ->schema([
                                        TextEntry::make('card_bg_color')
                                            ->label('BG Card')
                                            ->badge(),

                                        TextEntry::make('card_text_color')
                                            ->label('Text Card')
                                            ->badge(),

                                        TextEntry::make('button_bg_color')
                                            ->label('BG Tombol')
                                            ->badge(),

                                        TextEntry::make('button_text_color')
                                            ->label('Text Tombol')
                                            ->badge(),
                                    ]),

                                TextEntry::make('sort_order')
                                    ->label('Urutan'),
                            ])
                            ->columns(1),
                    ])
                    ->collapsible()
                    ->collapsed(),
            ]);
    }
}

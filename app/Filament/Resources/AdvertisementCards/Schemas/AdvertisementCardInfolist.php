<?php

namespace App\Filament\Resources\AdvertisementCards\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class AdvertisementCardInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Pengaturan')
                    ->schema([
                        TextEntry::make('blog.title')->label('Blog Artikel'),
                        TextEntry::make('sort_order')->label('Urutan'),
                    ]),

                Section::make('Konten Card')
                    ->schema([
                        TextEntry::make('title')->label('Judul'),
                        TextEntry::make('icon')->label('Icon'),
                        TextEntry::make('message')->label('Pesan'),
                    ]),

                Section::make('WhatsApp')
                    ->schema([
                        TextEntry::make('whatsapp_number')->label('Nomor WhatsApp'),
                        TextEntry::make('whatsapp_message')->label('Pesan WhatsApp'),
                    ]),

                Section::make('Tombol')
                    ->schema([
                        TextEntry::make('button_text')->label('Teks Tombol'),
                        TextEntry::make('button_icon')->label('Icon Tombol'),
                    ]),

                Section::make('Warna')
                    ->schema([
                        TextEntry::make('card_bg_color')->label('BG Card'),
                        TextEntry::make('card_text_color')->label('Text Card'),
                        TextEntry::make('button_bg_color')->label('BG Tombol'),
                        TextEntry::make('button_text_color')->label('Text Tombol'),
                    ]),

                Section::make('Timestamps')
                    ->schema([
                        TextEntry::make('created_at')->label('Dibuat')->dateTime('d M Y H:i'),
                        TextEntry::make('updated_at')->label('Diubah')->dateTime('d M Y H:i'),
                    ]),
            ]);
    }
}

<?php

namespace App\Filament\Resources\AdvertisementCards\Schemas;

use App\Enums\BgColor;
use App\Enums\FontAwesomeIcon;
use App\Enums\TextColor;
use App\Models\Blog;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class AdvertisementCardForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make('Pengaturan')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                Select::make('blog_id')
                                    ->label('Blog Artikel')
                                    ->relationship('blog', 'title')
                                    ->searchable()
                                    ->preload()
                                    ->required()
                                    ->helperText('Pilih artikel blog terkait'),

                                TextInput::make('sort_order')
                                    ->label('Urutan')
                                    ->numeric()
                                    ->default(0)
                                    ->helperText('Semakin kecil, semakin atas'),
                            ]),
                    ]),

                Section::make('Konten Card')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('title')
                                    ->label('Judul Card')
                                    ->required()
                                    ->maxLength(255)
                                    ->placeholder('Butuh Jasa Peta?'),

                                Select::make('icon')
                                    ->label('Icon Card (FontAwesome)')
                                    ->options(FontAwesomeIcon::options())
                                    ->default('fas fa-map-marked-alt')
                                    ->searchable()
                                    ->allowHtml(),
                            ]),

                        Textarea::make('message')
                            ->label('Pesan Card')
                            ->required()
                            ->placeholder('Tim ahli GIS kami siap membantu...'),
                    ]),

                Section::make('WhatsApp')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('whatsapp_number')
                                    ->label('Nomor WhatsApp')
                                    ->required()
                                    ->maxLength(20)
                                    ->placeholder('+6285298972355')
                                    ->helperText('Format internasional, misal +6285...'),

                                TextInput::make('whatsapp_message')
                                    ->label('Pesan WhatsApp')
                                    ->maxLength(500)
                                    ->placeholder('Halo, saya ingin membuat peta'),
                            ]),
                    ]),

                Section::make('Tombol')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('button_text')
                                    ->label('Teks Tombol')
                                    ->default('Hubungi Kami')
                                    ->maxLength(100),

                                Select::make('button_icon')
                                    ->label('Icon Tombol (FontAwesome)')
                                    ->options(FontAwesomeIcon::options())
                                    ->default('fab fa-whatsapp')
                                    ->searchable()
                                    ->allowHtml(),
                            ]),
                    ]),

                Section::make('Warna')
                    ->schema([
                        Grid::make(4)
                            ->schema([
                                Select::make('card_bg_color')
                                    ->label('BG Card')
                                    ->options(BgColor::options())
                                    ->default('bg-alt')
                                    ->allowHtml(),

                                Select::make('card_text_color')
                                    ->label('Text Card')
                                    ->options(TextColor::options())
                                    ->default('text-primary-dark')
                                    ->allowHtml(),

                                Select::make('button_bg_color')
                                    ->label('BG Tombol')
                                    ->options(BgColor::options())
                                    ->default('bg-accent')
                                    ->allowHtml(),

                                Select::make('button_text_color')
                                    ->label('Text Tombol')
                                    ->options(TextColor::options())
                                    ->default('text-white')
                                    ->allowHtml(),
                            ]),
                    ])
                    ->collapsible()
                    ->collapsed(),
            ]);
    }
}

<?php

namespace App\Filament\Resources\Blogs\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class BlogForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make('SEO & Publikasi')
                    ->schema([
                        TextInput::make('title')
                            ->label('Judul')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn (Set $set, ?string $state) => $set('slug', Str::slug($state))),

                        TextInput::make('slug')
                            ->label('Slug URL')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true)
                            ->helperText('Otomatis digenerate dari judul'),

                        Textarea::make('meta_description')
                            ->label('Meta Description')
                            ->maxLength(300)
                            ->helperText('Deskripsi singkat untuk search engine (maks 300 karakter)'),

                        TagsInput::make('meta_keyword')
                            ->label('Meta Keyword')
                            ->separator(',')
                            ->helperText('Masukkan keyword lalu tekan Enter. Pisahkan dengan koma.'),

                        Toggle::make('is_published')
                            ->label('Publikasikan')
                            ->default(false)
                            ->helperText('Artikel hanya tampil di halaman publik jika dipublikasikan'),

                        DateTimePicker::make('published_at')
                            ->label('Tanggal Publikasi')
                            ->default(now()),
                    ])
                    ->collapsible(),

                Section::make('Konten Artikel')
                    ->schema([
                        FileUpload::make('gambar')
                            ->label('Gambar Utama')
                            ->image()
                            ->disk('blog')
                            ->directory('covers')
                            ->imageResizeMode('cover')
                            ->imageCropAspectRatio('16:9')
                            ->imageResizeTargetWidth('1200')
                            ->imageResizeTargetHeight('675'),

                        RichEditor::make('text')
                            ->label('Isi Artikel')
                            ->columnSpanFull()
                            ->fileAttachmentsDisk('blog')
                            ->fileAttachmentsDirectory('attachments'),
                    ]),

                Section::make('Advertisement Cards')
                    ->description('Card promosi yang tampil di sidebar blog. Jika kosong, akan tampil card default.')
                    ->schema([
                        Repeater::make('advertisementCards')
                            ->relationship()
                            ->label('Daftar Card')
                            ->schema([
                                Grid::make(2)
                                    ->schema([
                                        TextInput::make('title')
                                            ->label('Judul Card')
                                            ->required()
                                            ->maxLength(255)
                                            ->placeholder('Butuh Jasa Peta?'),

                                        TextInput::make('icon')
                                            ->label('Icon Card (FontAwesome)')
                                            ->default('fas fa-map-marked-alt')
                                            ->maxLength(100)
                                            ->helperText('Contoh: fas fa-map-marked-alt'),
                                    ]),

                                Textarea::make('message')
                                    ->label('Pesan Card')
                                    ->required()
                                    ->placeholder('Tim ahli GIS kami siap membantu...'),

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

                                Grid::make(2)
                                    ->schema([
                                        TextInput::make('button_text')
                                            ->label('Teks Tombol')
                                            ->default('Hubungi Kami')
                                            ->maxLength(100),

                                        TextInput::make('button_icon')
                                            ->label('Icon Tombol (FontAwesome)')
                                            ->default('fab fa-whatsapp')
                                            ->maxLength(100)
                                            ->helperText('Contoh: fab fa-whatsapp'),
                                    ]),

                                Grid::make(4)
                                    ->schema([
                                        TextInput::make('card_bg_color')
                                            ->label('BG Card')
                                            ->default('bg-alt')
                                            ->maxLength(30),

                                        TextInput::make('card_text_color')
                                            ->label('Text Card')
                                            ->default('text-primary-dark')
                                            ->maxLength(30),

                                        TextInput::make('button_bg_color')
                                            ->label('BG Tombol')
                                            ->default('bg-accent')
                                            ->maxLength(30),

                                        TextInput::make('button_text_color')
                                            ->label('Text Tombol')
                                            ->default('text-white')
                                            ->maxLength(30),
                                    ]),

                                TextInput::make('sort_order')
                                    ->label('Urutan')
                                    ->numeric()
                                    ->default(0)
                                    ->helperText('Semakin kecil, semakin atas'),
                            ])
                            ->defaultItems(0)
                            ->reorderable()
                            ->collapsible()
                            ->cloneable()
                            ->itemLabel(fn (array $state): ?string => $state['title'] ?? 'Card Baru'),
                    ])
                    ->collapsible()
                    ->collapsed(),
            ]);
    }
}


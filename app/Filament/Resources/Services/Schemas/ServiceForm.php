<?php

namespace App\Filament\Resources\Services\Schemas;

use App\Enums\FontAwesomeIcon;
use App\Models\Service;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class ServiceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make('Informasi Layanan')
                    ->schema([
                        Grid::make(2)->schema([
                            TextInput::make('name')
                                ->label('Nama Layanan')
                                ->required()
                                ->maxLength(255)
                                ->placeholder('Peta Penelitian (Skripsi/Tesis)'),
                            Select::make('service_type_id')
                                ->label('Tipe Layanan')
                                ->relationship('type', 'name')
                                ->searchable()
                                ->preload()
                                ->createOptionForm([
                                    TextInput::make('name')->label('Nama tipe')->required(),
                                    Select::make('icon')->label('Icon')->options(FontAwesomeIcon::options())->searchable()->allowHtml(),
                                    Textarea::make('description')->label('Deskripsi')->rows(2),
                                ])
                                ->helperText('Kelompok umum di halaman /layanan. Bisa dibuat langsung dari sini.'),
                        ]),
                        TextInput::make('tagline')
                            ->label('Tagline')
                            ->maxLength(255)
                            ->placeholder('Satu kalimat: untuk siapa & hasilnya apa'),
                        Textarea::make('description')
                            ->label('Deskripsi')
                            ->rows(4),
                    ]),

                Section::make('Harga & Estimasi')
                    ->schema([
                        Grid::make(2)->schema([
                            Select::make('price_type')
                                ->label('Jenis Harga')
                                ->options(Service::PRICE_TYPES)
                                ->default('quote')
                                ->required()
                                ->live()
                                ->helperText('"Sesuai kebutuhan" menampilkan ajakan konsultasi, tanpa angka.'),
                            Toggle::make('show_price')
                                ->label('Tampilkan harga di website')
                                ->default(true)
                                ->inline(false),
                        ]),
                        TextInput::make('price')
                            ->label('Harga (Rp)')
                            ->numeric()
                            ->prefix('Rp')
                            ->placeholder('150000')
                            ->visible(fn (Get $get) => $get('price_type') === 'fixed'),
                        Grid::make(2)->schema([
                            TextInput::make('price_min')->label('Harga minimum (Rp)')->numeric()->prefix('Rp')->placeholder('100000'),
                            TextInput::make('price_max')->label('Harga maksimum (Rp)')->numeric()->prefix('Rp')->placeholder('500000'),
                        ])->visible(fn (Get $get) => $get('price_type') === 'range'),
                        Grid::make(2)->schema([
                            TextInput::make('price_unit')
                                ->label('Keterangan harga')
                                ->placeholder('per peta · tergantung luas wilayah'),
                            TextInput::make('duration')
                                ->label('Estimasi pengerjaan')
                                ->placeholder('2–5 hari kerja'),
                        ]),
                    ]),

                Section::make('Isi Layanan')
                    ->schema([
                        TagsInput::make('features')
                            ->label('Yang didapat / cakupan')
                            ->placeholder('Ketik lalu Enter')
                            ->reorderable(),
                        TagsInput::make('deliverables')
                            ->label('File yang diterima')
                            ->placeholder('JPG, PDF, SHP …')
                            ->suggestions(['JPG', 'PNG', 'PDF', 'SHP', 'KML', 'GeoJSON', 'MXD/APRX', 'Laporan'])
                            ->reorderable(),
                        TextInput::make('whatsapp_message')
                            ->label('Pesan WhatsApp tombol "Pesan"')
                            ->maxLength(255)
                            ->placeholder('Kosong = "Halo GeoMap, saya ingin pesan layanan <nama>."'),
                    ]),

                Section::make('Tampilan')
                    ->schema([
                        Grid::make(4)->schema([
                            Toggle::make('is_active')->label('Tampil di website')->default(true),
                            Toggle::make('is_featured')->label('Layanan unggulan')->default(false),
                            TextInput::make('badge_label')->label('Label badge')->maxLength(50)->placeholder('Paling dicari'),
                            TextInput::make('sort_order')->label('Urutan')->numeric()->default(0),
                        ]),
                        TextInput::make('slug')
                            ->label('Slug')
                            ->maxLength(255)
                            ->unique(ignoreRecord: true)
                            ->helperText('Kosongkan untuk dibuat otomatis. Anchor: /layanan#slug'),
                    ])
                    ->collapsible(),
            ]);
    }
}

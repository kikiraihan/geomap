<?php

namespace App\Filament\Resources\Services\Schemas;

use App\Enums\FontAwesomeIcon;
use App\Filament\RichEditor\RichEditorPreset;
use App\Models\Service;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Repeater;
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

                // Revisi 2026-12: halaman detail /layanan/{slug} ala artikel blog
                Section::make('Halaman Detail (artikel layanan)')
                    ->description('Tampil di /layanan/{slug}. Tulis penjelasan lengkap: contoh pekerjaan untuk klien, alur, rincian harga, syarat data, dsb. Daftar /layanan cukup menampilkan ringkasan.')
                    ->schema([
                        FileUpload::make('image')
                            ->label('Gambar sampul')
                            ->helperText('Tampil di kartu daftar layanan dan di atas artikel. Rasio 16:9, maks 3 MB.')
                            ->image()
                            ->disk('public')
                            ->directory('services')
                            ->maxSize(3072)
                            ->imageResizeMode('cover')
                            ->imageCropAspectRatio('16:9')
                            ->imageResizeTargetWidth('1280')
                            ->imageResizeTargetHeight('720'),
                        Textarea::make('meta_description')
                            ->label('Ringkasan / meta description (SEO)')
                            ->helperText('Kosong = memakai tagline/deskripsi.')
                            ->rows(2)
                            ->maxLength(300),
                        RichEditorPreset::configure(RichEditor::make('content'))
                            ->label('Artikel layanan')
                            ->helperText('Kosong = halaman detail memakai deskripsi + cakupan di atas.')
                            ->columnSpanFull(),
                    ])
                    ->collapsible(),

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

                Section::make('Spesifikasi (opsional)')
                    ->description('Detail teknis yang tampil di kotak spesifikasi layanan, mis. Skala, Sistem koordinat, Ukuran cetak.')
                    ->schema([
                        Repeater::make('specs')
                            ->label('Spesifikasi')
                            ->schema([
                                Grid::make(2)->schema([
                                    TextInput::make('label')->label('Label')->required()->placeholder('Skala'),
                                    TextInput::make('value')->label('Nilai')->required()->placeholder('1 : 25.000 – 1 : 50.000'),
                                ]),
                            ])
                            ->addActionLabel('+ Tambah spesifikasi')
                            ->reorderable()
                            ->reorderableWithButtons()
                            ->defaultItems(0)
                            ->columns(1),
                    ])
                    ->collapsible()
                    ->collapsed(),

                Section::make('Biaya Internal (tidak tampil ke pelanggan)')
                    ->description('Hanya terlihat di admin — untuk memantau margin per layanan.')
                    ->schema([
                        Grid::make(2)->schema([
                            TextInput::make('cost')
                                ->label('Biaya modal per pesanan (Rp)')
                                ->numeric()
                                ->prefix('Rp')
                                ->live(onBlur: true)
                                ->placeholder('100000')
                                ->helperText('Mis. data citra, transport survei, jam kerja drafter.'),
                            TextInput::make('margin_pct')
                                ->label('Target margin')
                                ->numeric()
                                ->suffix('%')
                                ->minValue(0)
                                ->maxValue(95)
                                ->live(onBlur: true)
                                ->placeholder('40'),
                        ]),
                        Placeholder::make('margin_hint')
                            ->label('Saran harga & margin')
                            ->content(function (Get $get): string {
                                $cost = (int) $get('cost');
                                $margin = $get('margin_pct');
                                $lines = [];
                                if ($cost && $margin !== null && $margin !== '' && (int) $margin < 100) {
                                    $lines[] = 'Saran harga jual: '.Service::rupiah((int) round($cost / (1 - (int) $margin / 100))).' (biaya ÷ (1 − '.(int) $margin.'%)).';
                                }
                                $price = match ($get('price_type')) {
                                    'fixed' => (int) $get('price'),
                                    'range' => (int) $get('price_min'),
                                    default => 0,
                                };
                                if ($cost && $price) {
                                    $lines[] = 'Margin aktual dari harga sekarang: '.round((1 - $cost / $price) * 100, 1).'%.';
                                }

                                return $lines ? implode(' ', $lines) : 'Isi biaya modal dan target margin untuk melihat saran harga.';
                            }),
                    ])
                    ->collapsible()
                    ->collapsed(),

                Section::make('Tampilan')
                    ->schema([
                        Grid::make(4)->schema([
                            Toggle::make('is_active')->label('Tampil di website')->default(true),
                            Toggle::make('is_featured')->label('Tandai sebagai unggulan')->default(false)
                                ->helperText('Kartu diberi garis oranye & tombol oranye.'),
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

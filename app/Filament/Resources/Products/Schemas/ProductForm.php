<?php

namespace App\Filament\Resources\Products\Schemas;

use App\Models\Product;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make('Produk')
                    ->schema([
                        Grid::make(2)->schema([
                            TextInput::make('name')
                                ->label('Nama Produk')
                                ->required()
                                ->maxLength(255),
                            TextInput::make('slug')
                                ->label('Slug')
                                ->maxLength(255)
                                ->unique(ignoreRecord: true)
                                ->helperText('Kosongkan untuk dibuat otomatis dari nama.'),
                            TextInput::make('category')
                                ->label('Kategori')
                                ->maxLength(100)
                                ->placeholder('Peta & Data'),
                            Select::make('status')
                                ->label('Status')
                                ->options(Product::STATUSES)
                                ->default('soon')
                                ->required()
                                ->helperText('"Segera" tampil tanpa tombol buka aplikasi.'),
                        ]),
                        TextInput::make('tagline')
                            ->label('Tagline')
                            ->maxLength(255)
                            ->placeholder('Satu kalimat pendek di bawah nama'),
                        Textarea::make('description')
                            ->label('Deskripsi')
                            ->rows(4),
                    ]),

                Section::make('Detail (halaman /produk)')
                    ->schema([
                        TagsInput::make('audience')
                            ->label('Untuk siapa')
                            ->placeholder('Tambah lalu tekan Enter'),
                        TagsInput::make('features')
                            ->label('Fitur utama')
                            ->placeholder('Tambah lalu tekan Enter'),
                        TextInput::make('pricing')
                            ->label('Catatan harga')
                            ->maxLength(255),
                    ])
                    ->collapsible(),

                Section::make('Tautan & Tampilan')
                    ->schema([
                        Grid::make(2)->schema([
                            TextInput::make('url')
                                ->label('URL Aplikasi')
                                ->url()
                                ->maxLength(255)
                                ->placeholder('https://...'),
                            TextInput::make('cta_text')
                                ->label('Teks Tombol')
                                ->maxLength(100)
                                ->placeholder('Buka aplikasi'),
                            TextInput::make('monogram')
                                ->label('Monogram')
                                ->maxLength(3)
                                ->helperText('1–3 huruf, dipakai selama belum ada logo.'),
                            FileUpload::make('logo')
                                ->label('Logo')
                                ->image()
                                ->disk('public')
                                ->directory('products'),
                        ]),
                        Grid::make(3)->schema([
                            Toggle::make('is_active')
                                ->label('Tampil di website')
                                ->default(true),
                            Toggle::make('is_featured')
                                ->label('Kartu unggulan (besar)')
                                ->default(false),
                            TextInput::make('sort_order')
                                ->label('Urutan')
                                ->numeric()
                                ->default(0)
                                ->helperText('Semakin kecil, semakin awal'),
                        ]),
                    ]),
            ]);
    }
}

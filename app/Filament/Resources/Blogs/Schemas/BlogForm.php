<?php

namespace App\Filament\Resources\Blogs\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Utilities\Set;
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
            ]);
    }
}

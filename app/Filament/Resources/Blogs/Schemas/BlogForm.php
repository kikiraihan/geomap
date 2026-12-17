<?php

namespace App\Filament\Resources\Blogs\Schemas;

use App\Ai\Agents\BlogContentGenerator;
use App\Ai\Agents\BlogFullGenerator;
use App\Ai\Agents\BlogTitleGenerator;
use App\Enums\FontAwesomeIcon;
use App\Filament\RichEditor\RichEditorPreset;
use Filament\Actions\Action;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class BlogForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                // ── AI Full Generate Button ──────────────────────────
                Section::make('🤖 AI Blog Generator')
                    ->description('Gunakan AI untuk membantu menulis artikel blog secara otomatis.')
                    ->schema([
                        Actions::make([
                            Action::make('ai_full_generate')
                                ->label('🤖 Full Generate Blog')
                                ->color('success')
                                ->icon('heroicon-o-sparkles')
                                ->form([
                                    TextInput::make('topic')
                                        ->label('Topik / Tema Blog')
                                        ->placeholder('Contoh: Manfaat Peta Digital untuk Bisnis')
                                        ->required()
                                        ->helperText('Masukkan topik atau tema, AI akan generate seluruh artikel.'),
                                ])
                                ->action(function (array $data, Set $set) {
                                    try {
                                        $response = (new BlogFullGenerator)
                                            ->prompt("Buatkan artikel blog lengkap tentang topik: {$data['topic']}");

                                        $set('title', $response['title']);
                                        $set('slug', Str::slug($response['title']));
                                        $set('text', $response['text']);
                                        $set('meta_description', $response['meta_description']);
                                        $set('meta_keyword', self::parseKeywords($response['meta_keyword']));

                                        Notification::make()
                                            ->title('Artikel berhasil di-generate!')
                                            ->body('Semua field telah diisi oleh AI. Silakan review dan edit sesuai kebutuhan.')
                                            ->success()
                                            ->send();
                                    } catch (\Exception $e) {
                                        Notification::make()
                                            ->title('Gagal generate artikel')
                                            ->body('Error: ' . $e->getMessage())
                                            ->danger()
                                            ->send();
                                    }
                                }),

                            Action::make('ai_generate_content')
                                ->label('📝 Generate Konten dari Judul')
                                ->color('warning')
                                ->icon('heroicon-o-document-text')
                                ->requiresConfirmation()
                                ->modalHeading('Generate Konten dari Judul')
                                ->modalDescription('AI akan membuat konten artikel, meta description, dan meta keyword berdasarkan judul yang sudah diisi. Field konten yang ada akan ditimpa.')
                                ->action(function (Set $set, Get $get) {
                                    $title = $get('title');

                                    if (empty($title)) {
                                        Notification::make()
                                            ->title('Judul kosong')
                                            ->body('Silakan isi judul terlebih dahulu sebelum generate konten.')
                                            ->warning()
                                            ->send();
                                        return;
                                    }

                                    try {
                                        $response = (new BlogContentGenerator)
                                            ->prompt("Buatkan konten artikel blog dengan judul: {$title}");

                                        $set('text', $response['text']);
                                        $set('meta_description', $response['meta_description']);
                                        $set('meta_keyword', self::parseKeywords($response['meta_keyword']));

                                        Notification::make()
                                            ->title('Konten berhasil di-generate!')
                                            ->body('Konten artikel, meta description, dan meta keyword telah diisi oleh AI.')
                                            ->success()
                                            ->send();
                                    } catch (\Exception $e) {
                                        Notification::make()
                                            ->title('Gagal generate konten')
                                            ->body('Error: ' . $e->getMessage())
                                            ->danger()
                                            ->send();
                                    }
                                }),

                            Action::make('ai_generate_title')
                                ->label('💡 Generate Judul dari Konten')
                                ->color('info')
                                ->icon('heroicon-o-light-bulb')
                                ->requiresConfirmation()
                                ->modalHeading('Generate Judul dari Konten')
                                ->modalDescription('AI akan membuat judul, meta description, dan meta keyword berdasarkan konten artikel yang sudah diisi. Field judul yang ada akan ditimpa.')
                                ->action(function (Set $set, Get $get) {
                                    $text = $get('text');

                                    if (empty($text)) {
                                        Notification::make()
                                            ->title('Konten kosong')
                                            ->body('Silakan isi konten artikel terlebih dahulu sebelum generate judul.')
                                            ->warning()
                                            ->send();
                                        return;
                                    }

                                    // Strip HTML tags for cleaner prompt
                                    $cleanText = strip_tags($text);
                                    // Limit to first 2000 chars to avoid token limits
                                    $cleanText = Str::limit($cleanText, 2000);

                                    try {
                                        $response = (new BlogTitleGenerator)
                                            ->prompt("Buatkan judul blog berdasarkan konten artikel berikut:\n\n{$cleanText}");

                                        $set('title', $response['title']);
                                        $set('slug', Str::slug($response['title']));
                                        $set('meta_description', $response['meta_description']);
                                        $set('meta_keyword', self::parseKeywords($response['meta_keyword']));

                                        Notification::make()
                                            ->title('Judul berhasil di-generate!')
                                            ->body('Judul, slug, meta description, dan meta keyword telah diisi oleh AI.')
                                            ->success()
                                            ->send();
                                    } catch (\Exception $e) {
                                        Notification::make()
                                            ->title('Gagal generate judul')
                                            ->body('Error: ' . $e->getMessage())
                                            ->danger()
                                            ->send();
                                    }
                                }),
                        ]),
                    ])
                    ->collapsible(),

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

                        // Editor lengkap (revisi 2026-12): resize gambar, kolom/grid, blok gambar
                        // berposisi & gambar berdampingan — lihat App\Filament\RichEditor\RichEditorPreset.
                        // Lampiran tetap di disk 'blog' folder 'attachments' seperti sebelumnya.
                        RichEditorPreset::configure(RichEditor::make('text'))
                            ->label('Isi Artikel')
                            ->helperText('Gambar: klik lalu tarik sudutnya untuk perbesar/perkecil. Dua gambar sebaris: tombol Grid (kolom) atau blok "Gambar berdampingan". Geser gambar kiri/kanan dengan teks mengalir: blok "Gambar + posisi & ukuran".')
                            ->columnSpanFull(),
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

                                        Select::make('button_icon')
                                            ->label('Icon Tombol (FontAwesome)')
                                            ->options(FontAwesomeIcon::options())
                                            ->default('fab fa-whatsapp')
                                            ->searchable()
                                            ->allowHtml(),
                                    ]),

                                Grid::make(5)
                                    ->schema([
                                        ColorPicker::make('card_bg_color')
                                            ->label('BG Card')
                                            ->default('#E8DFD6'),

                                        ColorPicker::make('card_text_color')
                                            ->label('Text Card')
                                            ->default('#2B1E1A'),

                                        ColorPicker::make('icon_color')
                                            ->label('Warna Icon')
                                            ->default('#2B1E1A'),

                                        ColorPicker::make('button_bg_color')
                                            ->label('BG Tombol')
                                            ->default('#E3A12B'),

                                        ColorPicker::make('button_text_color')
                                            ->label('Text Tombol')
                                            ->default('#FFFFFF'),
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

    /**
     * Parse comma-separated keywords string into array for TagsInput.
     */
    private static function parseKeywords(string $keywords): array
    {
        return array_map('trim', explode(',', $keywords));
    }
}

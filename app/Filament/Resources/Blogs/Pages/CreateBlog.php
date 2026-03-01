<?php

namespace App\Filament\Resources\Blogs\Pages;

use App\Ai\Agents\BlogContentGenerator;
use App\Ai\Agents\BlogFullGenerator;
use App\Ai\Agents\BlogTitleGenerator;
use App\Filament\Resources\Blogs\BlogResource;
use App\Models\Blog;
use Filament\Actions\Action;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use Filament\Resources\Pages\CreateRecord\Concerns\HasWizard;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Components\Wizard\Step;
use Illuminate\Support\Str;

class CreateBlog extends CreateRecord
{
    use HasWizard;

    protected static string $resource = BlogResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Hapus field create_mode karena tidak ada di tabel blogs
        unset($data['create_mode']);

        return $data;
    }

    protected function getSteps(): array
    {
        return [
            // ── Step 1: Pilih Mode ───────────────────────────────────
            Step::make('Pilih Mode')
                ->label('Pilih Mode')
                ->description('Manual atau gunakan bantuan AI?')
                ->icon('heroicon-o-cursor-arrow-rays')
                ->schema([
                    Radio::make('create_mode')
                        ->label('Bagaimana Anda ingin membuat artikel?')
                        ->options([
                            'manual' => '✍️  Manual — Saya akan tulis sendiri',
                            'ai'     => '🤖  AI Generated — Bantu saya dengan AI',
                        ])
                        ->descriptions([
                            'manual' => 'Isi semua field sendiri mulai dari judul, konten, hingga SEO. Tekan "Selanjutnya" untuk mulai mengisi.',
                            'ai'     => 'Gunakan AI untuk generate judul, konten, dan meta secara otomatis.',
                        ])
                        ->default('manual')
                        ->live()
                        ->columns(2),

                    // Tombol AI — hanya tampil jika pilih mode AI
                    Section::make('🤖 Bantuan AI')
                        ->description('Generate artikel otomatis menggunakan AI. Pilih salah satu metode di bawah.')
                        ->schema([
                            Actions::make([
                                Action::make('ai_full_generate')
                                    ->label('🤖 Full Generate dari Topik')
                                    ->color('success')
                                    ->icon('heroicon-o-sparkles')
                                    ->form([
                                        TextInput::make('topic')
                                            ->label('Topik / Tema Blog')
                                            ->placeholder('Contoh: Manfaat Peta Digital untuk Bisnis')
                                            ->required()
                                            ->helperText('Masukkan topik, AI akan generate judul + konten + SEO lengkap.'),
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
                                                ->body('Semua field telah diisi. Lanjutkan ke step berikutnya untuk review.')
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
                                    ->label('📝 Generate dari Judul')
                                    ->color('warning')
                                    ->icon('heroicon-o-document-text')
                                    ->requiresConfirmation()
                                    ->modalHeading('Generate Konten dari Judul')
                                    ->modalDescription('AI akan membuat konten, meta description, dan meta keyword berdasarkan judul yang sudah diisi di step SEO.')
                                    ->action(function (Set $set, Get $get) {
                                        $title = $get('title');
                                        if (empty($title)) {
                                            Notification::make()
                                                ->title('Judul kosong')
                                                ->body('Isi judul dulu di Step "SEO & Publikasi".')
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
                                            Notification::make()->title('Konten berhasil di-generate!')->success()->send();
                                        } catch (\Exception $e) {
                                            Notification::make()->title('Gagal')->body($e->getMessage())->danger()->send();
                                        }
                                    }),

                                Action::make('ai_generate_title')
                                    ->label('💡 Generate Judul dari Konten')
                                    ->color('info')
                                    ->icon('heroicon-o-light-bulb')
                                    ->requiresConfirmation()
                                    ->modalHeading('Generate Judul dari Konten')
                                    ->modalDescription('AI akan membuat judul, meta description, dan meta keyword dari konten yang sudah diisi di step Konten Artikel.')
                                    ->action(function (Set $set, Get $get) {
                                        $text = $get('text');
                                        if (empty($text)) {
                                            Notification::make()
                                                ->title('Konten kosong')
                                                ->body('Isi konten dulu di Step "Konten Artikel".')
                                                ->warning()
                                                ->send();
                                            return;
                                        }
                                        $cleanText = Str::limit(strip_tags($text), 2000);
                                        try {
                                            $response = (new BlogTitleGenerator)
                                                ->prompt("Buatkan judul blog berdasarkan konten artikel berikut:\n\n{$cleanText}");
                                            $set('title', $response['title']);
                                            $set('slug', Str::slug($response['title']));
                                            $set('meta_description', $response['meta_description']);
                                            $set('meta_keyword', self::parseKeywords($response['meta_keyword']));
                                            Notification::make()->title('Judul berhasil di-generate!')->success()->send();
                                        } catch (\Exception $e) {
                                            Notification::make()->title('Gagal')->body($e->getMessage())->danger()->send();
                                        }
                                    }),
                            ]),
                        ])
                        ->hidden(fn (Get $get) => $get('create_mode') !== 'ai'),
                ]),

            // ── Step 2: SEO & Publikasi ──────────────────────────────
            Step::make('SEO & Publikasi')
                ->label('SEO & Publikasi')
                ->description('Judul, slug, meta, dan pengaturan publish')
                ->icon('heroicon-o-magnifying-glass')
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
                        ->unique(table: Blog::class, column: 'slug', ignoreRecord: true)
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
                ]),

            // ── Step 3: Konten Artikel ───────────────────────────────
            Step::make('Konten Artikel')
                ->label('Konten Artikel')
                ->description('Gambar utama dan isi artikel')
                ->icon('heroicon-o-document-text')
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

            // ── Step 4: Advertisement Cards ──────────────────────────
            Step::make('Advertisement Cards')
                ->label('Advertisement Cards')
                ->description('Card promosi di sidebar blog')
                ->icon('heroicon-o-rectangle-stack')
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
                ]),
        ];
    }

    private static function parseKeywords(string $keywords): array
    {
        return array_map('trim', explode(',', $keywords));
    }
}

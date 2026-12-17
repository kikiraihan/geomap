<?php

namespace App\Filament\Pages;

use App\Enums\FontAwesomeIcon;
use App\Models\ServiceType;
use App\Models\SiteSetting;
use App\Support\DronePage;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;

class ManageLandingPage extends Page
{
    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-view-columns'; #'heroicon-o-home-modern'; #'heroicon-o-squares-2x2';
    protected static string | \UnitEnum | null $navigationGroup = 'Konten';
    protected static ?int $navigationSort = 0;
    protected static ?string $navigationLabel = 'Landing Page';
    protected static ?string $title = 'Pengaturan Landing Page';

    protected string $view = 'filament-panels::pages.page';

    /**
     * @var array<string, mixed> | null
     */
    public ?array $data = [];

    /**
     * Map of form keys to their setting keys and groups.
     */
    protected array $settingsMap = [
        'hero' => ['key' => 'landing_hero', 'group' => 'landing'],
        'features' => ['key' => 'landing_features', 'group' => 'landing'],
        'about' => ['key' => 'landing_about', 'group' => 'landing'],
        'map_types' => ['key' => 'landing_map_types', 'group' => 'landing'],
        'data_processing' => ['key' => 'landing_data_processing', 'group' => 'landing'],
        'blog' => ['key' => 'landing_blog', 'group' => 'landing'],
        'team' => ['key' => 'landing_team', 'group' => 'landing'],
        'order_process' => ['key' => 'landing_order_process', 'group' => 'landing'],
        'seo' => ['key' => 'seo_home', 'group' => 'seo'],
        'footer' => ['key' => 'footer', 'group' => 'footer'],
        // Ditambahkan saat revamp landing page (2026-11)
        'sections' => ['key' => 'landing_sections', 'group' => 'landing'],
        'tools_strip' => ['key' => 'landing_tools_strip', 'group' => 'landing'],
        'products' => ['key' => 'landing_products', 'group' => 'landing'],
        'services_page' => ['key' => 'landing_services_page', 'group' => 'landing'],
        'tools' => ['key' => 'landing_tools', 'group' => 'landing'],
        'faq' => ['key' => 'landing_faq', 'group' => 'landing'],
        'final_cta' => ['key' => 'landing_final_cta', 'group' => 'landing'],
        // Section "Dipercaya oleh" (logo klien & mitra), ditambahkan 2026-11
        'clients' => ['key' => 'landing_clients', 'group' => 'landing'],
        'contact' => ['key' => 'site_contact', 'group' => 'contact'],
        // Halaman /pemetaan-drone (revisi 2026-12), bawaan di App\Support\DronePage
        'drone_page' => ['key' => 'landing_drone_page', 'group' => 'landing'],
    ];

    /**
     * Section landing page yang bisa disembunyikan, dengan labelnya di admin.
     * Default semuanya tampil (lihat App\Support\LandingSections).
     */
    public const SECTION_TOGGLES = [
        'tools_strip' => 'Strip Perangkat Kerja',
        'clients' => 'Klien (Dipercaya oleh)',
        'map_types' => 'Jenis Peta',
        'data_processing' => 'Pengolahan Data Spasial',
        'about' => 'Tentang Kami',
        'products' => 'Produk (section)',
        'order_process' => 'Proses Pemesanan',
        'team' => 'Tim',
        'blog' => 'Artikel Terbaru',
        'faq' => 'FAQ',
        'final_cta' => 'CTA Akhir',
    ];

    public function mount(): void
    {
        $formData = [];

        foreach ($this->settingsMap as $formKey => $setting) {
            $formData[$formKey] = SiteSetting::get($setting['key'], []);
        }

        // Langkah pemesanan lama tersimpan sebagai string; sekarang tiap langkah
        // punya judul + deskripsi, jadi string lama diubah ke bentuk baru.
        if (! empty($formData['order_process']['steps']) && is_array($formData['order_process']['steps'])) {
            $formData['order_process']['steps'] = array_map(
                fn ($step) => is_array($step) ? $step : ['title' => '', 'description' => (string) $step],
                $formData['order_process']['steps']
            );
        }

        // Toggle section: yang belum pernah disimpan dianggap tampil.
        foreach (array_keys(self::SECTION_TOGGLES) as $section) {
            $formData['sections']['show_'.$section] ??= true;
        }
        $formData['sections']['show_products_menu'] ??= true;
        $formData['sections']['show_services_menu'] ??= true;
        $formData['sections']['show_drone_menu'] ??= true;
        // Halaman drone belum pernah disimpan → isi form dengan teks bawaan, supaya
        // menyimpan tab lain tidak mengosongkan halaman /pemetaan-drone.
        $formData['drone_page'] = ($formData['drone_page'] ?? []) + DronePage::defaults();
        foreach (array_keys(DronePage::SECTIONS) as $section) {
            $formData['drone_page']['show_'.$section] ??= true;
        }
        $formData['tools']['enabled'] ??= true;
        $formData['clients']['grayscale'] ??= true;

        $this->form->fill($formData);
    }

    public function defaultForm(Schema $schema): Schema
    {
        return $schema->statePath('data');
    }

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Tabs::make('Landing Page')
                ->tabs([
                    Tab::make('Tampilan Section')
                        ->icon('heroicon-o-eye')
                        ->schema([
                            Section::make('Section yang ditampilkan')
                                ->description('Matikan untuk menyembunyikan section dari halaman utama. Hero selalu tampil.')
                                ->columns(2)
                                ->schema(collect(self::SECTION_TOGGLES)
                                    ->map(fn (string $label, string $key) => Toggle::make('sections.show_'.$key)
                                        ->label($label)
                                        ->default(true))
                                    ->values()
                                    ->all()),
                            Section::make('Menu')
                                ->schema([
                                    Toggle::make('sections.show_services_menu')
                                        ->label('Tampilkan link "Layanan" di menu atas')
                                        ->helperText('Menggantikan link Jenis Peta & Pengolahan Data. Hanya muncul kalau ada layanan aktif.')
                                        ->default(true),
                                    Toggle::make('sections.show_drone_menu')
                                        ->label('Tampilkan link "Pemetaan Drone" di menu atas')
                                        ->helperText('Halaman /pemetaan-drone tetap bisa dibuka walau link disembunyikan.')
                                        ->default(true),
                                    Toggle::make('sections.show_products_menu')
                                        ->label('Tampilkan link "Produk" di menu atas')
                                        ->helperText('Link hanya muncul kalau ada produk aktif. Halaman /produk tetap bisa dibuka.')
                                        ->default(true),
                                ]),
                        ]),

                    Tab::make('Hero')
                        ->icon('heroicon-o-photo')
                        ->schema([
                            TextInput::make('hero.heading')
                                ->label('Heading')
                                ->required(),
                            Textarea::make('hero.subheading')
                                ->label('Subheading (HTML allowed)')
                                ->rows(3),
                            TextInput::make('hero.cta_text')
                                ->label('Teks Tombol CTA'),
                            FileUpload::make('hero.background_image')
                                ->label('Background Image')
                                ->image()
                                ->disk('public')
                                ->directory('landing')
                                ->helperText('Kosongkan untuk menggunakan gambar default (landing.jpg)'),
                            Grid::make(2)->schema([
                                TextInput::make('hero.tagline')
                                    ->label('Baris oranye di bawah heading')
                                    ->placeholder('untuk skripsi, proyek & izin usaha.')
                                    ->helperText('Kosongkan untuk menyembunyikan.'),
                                TextInput::make('hero.eyebrow')
                                    ->label('Label kecil di atas judul')
                                    ->placeholder('Jasa Pemetaan & GIS'),
                                TextInput::make('hero.secondary_cta_text')
                                    ->label('Teks tombol kedua (ke Jenis Peta)')
                                    ->placeholder('Lihat jenis peta')
                                    ->helperText('Kosongkan untuk menyembunyikan tombol kedua.'),
                                Toggle::make('hero.parallax')
                                    ->label('Efek parallax pada background')
                                    ->default(true),
                                TextInput::make('hero.background_opacity')
                                    ->label('Kepekatan background (%)')
                                    ->numeric()
                                    ->minValue(5)
                                    ->maxValue(60)
                                    ->placeholder('22')
                                    ->helperText('Background tampil monokrom & samar, menyatu dengan pola kontur.'),
                            ]),
                            Repeater::make('hero.facts')
                                ->label('Fakta singkat (di bawah tombol)')
                                ->schema([
                                    TextInput::make('value')
                                        ->label('Nilai')
                                        ->required()
                                        ->placeholder('18+'),
                                    TextInput::make('label')
                                        ->label('Keterangan')
                                        ->required()
                                        ->placeholder('jenis peta'),
                                ])
                                ->columns(2)
                                ->maxItems(4)
                                ->reorderable()
                                ->defaultItems(0)
                                ->itemLabel(fn (array $state): ?string => trim(($state['value'] ?? '').' '.($state['label'] ?? '')) ?: null),
                        ]),

                    Tab::make('Perangkat Kerja')
                        ->icon('heroicon-o-wrench-screwdriver')
                        ->schema([
                            TextInput::make('tools_strip.label')
                                ->label('Label')
                                ->placeholder('Perangkat kerja kami'),
                            Repeater::make('tools_strip.items')
                                ->label('Daftar')
                                ->simple(
                                    TextInput::make('name')
                                        ->label('Nama')
                                        ->required(),
                                )
                                ->reorderable()
                                ->defaultItems(0),
                        ]),

                    Tab::make('Fitur Unggulan')
                        ->icon('heroicon-o-star')
                        ->schema([
                            Repeater::make('features.items')
                                ->label('Daftar Fitur')
                                ->schema([
                                    Select::make('icon')
                                        ->label('Icon (FontAwesome)')
                                        ->options(FontAwesomeIcon::options())
                                        ->searchable()
                                        ->allowHtml(),
                                    TextInput::make('title')
                                        ->label('Judul')
                                        ->required(),
                                    Textarea::make('description')
                                        ->label('Deskripsi')
                                        ->rows(2),
                                ])
                                ->defaultItems(3)
                                ->reorderable()
                                ->collapsible()
                                ->itemLabel(fn (array $state): ?string => $state['title'] ?? 'Fitur Baru'),
                        ]),

                    Tab::make('Tentang Kami')
                        ->icon('heroicon-o-user-group')
                        ->schema([
                            TextInput::make('about.heading')
                                ->label('Heading'),
                            Select::make('about.icon')
                                ->label('Icon (FontAwesome)')
                                ->options(FontAwesomeIcon::options())
                                ->searchable()
                                ->allowHtml(),
                            RichEditor::make('about.paragraph_1')
                                ->label('Paragraf 1'),
                            RichEditor::make('about.paragraph_2')
                                ->label('Paragraf 2'),
                            FileUpload::make('about.image')
                                ->label('Gambar')
                                ->image()
                                ->disk('public')
                                ->directory('landing')
                                ->helperText('Kosongkan untuk menggunakan gambar default (DroneRSBayangkara.jpg)'),
                            TextInput::make('about.expert_title')
                                ->label('Judul Expert Card'),
                            Textarea::make('about.expert_description')
                                ->label('Deskripsi Expert Card (HTML allowed)')
                                ->rows(3),
                            Grid::make(2)->schema([
                                TextInput::make('about.chapter_1_label')
                                    ->label('Label cerita bagian 1 (Paragraf 1)')
                                    ->placeholder('Latar'),
                                TextInput::make('about.chapter_2_label')
                                    ->label('Label cerita bagian 2 (Paragraf 2)')
                                    ->placeholder('Yang kami kerjakan'),
                            ]),
                            Repeater::make('about.gallery')
                                ->label('Galeri foto kerja tim di lapangan')
                                ->helperText('Tampil sebagai carousel di section Tentang; klik foto untuk melihat ukuran besar. Kosong = pakai Gambar di atas + foto bawaan.')
                                ->schema([
                                    FileUpload::make('image')
                                        ->label('Foto')
                                        ->image()
                                        ->required()
                                        ->disk('public')
                                        ->directory('landing/gallery')
                                        ->imageResizeMode('contain')
                                        ->imageResizeTargetWidth('1600')
                                        ->imageResizeTargetHeight('1600')
                                        ->imageResizeUpscale(false),
                                    TextInput::make('caption')
                                        ->label('Keterangan')
                                        ->placeholder('Pengukuran titik kontrol sebelum terbang drone'),
                                    TextInput::make('place')
                                        ->label('Lokasi / waktu (opsional)')
                                        ->placeholder('Makassar · 2024'),
                                ])
                                ->columns(1)
                                ->reorderable()
                                ->collapsible()
                                ->defaultItems(0)
                                ->itemLabel(fn (array $state): ?string => $state['caption'] ?? 'Foto'),
                        ]),

                    Tab::make('Jenis Peta')
                        ->icon('heroicon-o-map')
                        ->schema([
                            TextInput::make('map_types.heading')
                                ->label('Heading'),
                            Select::make('map_types.icon')
                                ->label('Icon (FontAwesome)')
                                ->options(FontAwesomeIcon::options())
                                ->searchable()
                                ->allowHtml(),
                            Textarea::make('map_types.intro_text')
                                ->label('Teks Intro')
                                ->rows(2),
                            FileUpload::make('map_types.image')
                                ->label('Gambar')
                                ->image()
                                ->disk('public')
                                ->directory('landing')
                                ->helperText('Kosongkan untuk menggunakan gambar default (map.webp)'),
                            Repeater::make('map_types.items')
                                ->label('Daftar Jenis Peta')
                                ->simple(
                                    TextInput::make('name')
                                        ->label('Nama')
                                        ->required(),
                                )
                                ->reorderable()
                                ->defaultItems(0),
                        ]),

                    Tab::make('Pengolahan Data')
                        ->icon('heroicon-o-circle-stack')
                        ->schema([
                            TextInput::make('data_processing.heading')
                                ->label('Heading'),
                            Textarea::make('data_processing.intro_text')
                                ->label('Teks Intro')
                                ->rows(2),
                            Repeater::make('data_processing.items')
                                ->label('Daftar Layanan')
                                ->simple(
                                    TextInput::make('name')
                                        ->label('Nama')
                                        ->required(),
                                )
                                ->reorderable()
                                ->defaultItems(0),
                        ]),

                    Tab::make('Blog Section')
                        ->icon('heroicon-o-document-text')
                        ->schema([
                            TextInput::make('blog.heading')
                                ->label('Heading'),
                            Textarea::make('blog.description')
                                ->label('Deskripsi')
                                ->rows(2),
                        ]),

                    Tab::make('Klien')
                        ->icon('heroicon-o-building-office-2')
                        ->schema([
                            Section::make('Teks section')
                                ->description('Section "Dipercaya oleh" tampil di bawah strip Perangkat Kerja, hanya kalau ada minimal satu klien. Field yang dikosongkan = disembunyikan.')
                                ->columns(2)
                                ->schema([
                                    TextInput::make('clients.label')
                                        ->label('Label kecil')
                                        ->placeholder('Klien & Mitra'),
                                    TextInput::make('clients.heading')
                                        ->label('Heading')
                                        ->placeholder('Dipercaya oleh'),
                                    Textarea::make('clients.description')
                                        ->label('Deskripsi')
                                        ->placeholder('Instansi, perusahaan, dan kampus yang sudah memakai peta dari GeoMap.')
                                        ->rows(2)
                                        ->columnSpanFull(),
                                    Toggle::make('clients.grayscale')
                                        ->label('Logo hitam-putih (berwarna saat disorot)')
                                        ->helperText('Matikan kalau logo harus selalu tampil berwarna.')
                                        ->default(true),
                                ]),
                            Repeater::make('clients.items')
                                ->label('Daftar klien')
                                ->schema([
                                    TextInput::make('name')
                                        ->label('Nama')
                                        ->required()
                                        ->maxLength(120),
                                    TextInput::make('url')
                                        ->label('Link (opsional)')
                                        ->url()
                                        ->placeholder('https://…'),
                                    FileUpload::make('logo')
                                        ->label('Logo')
                                        ->image()
                                        ->disk('public')
                                        ->directory('landing/clients')
                                        ->maxSize(2048)
                                        ->helperText('PNG/WebP transparan paling rapi. Kosongkan = tampil inisial nama.')
                                        ->columnSpanFull(),
                                ])
                                ->columns(2)
                                ->reorderable()
                                ->collapsible()
                                ->defaultItems(0)
                                ->itemLabel(fn (array $state): ?string => $state['name'] ?? 'Klien baru'),
                        ]),

                    Tab::make('Tim')
                        ->icon('heroicon-o-users')
                        ->schema([
                            TextInput::make('team.heading')
                                ->label('Heading'),
                            Textarea::make('team.description')
                                ->label('Deskripsi')
                                ->rows(2),
                            Repeater::make('team.members')
                                ->label('Anggota Tim')
                                ->schema([
                                    TextInput::make('name')
                                        ->label('Nama')
                                        ->required(),
                                    TextInput::make('role')
                                        ->label('Jabatan')
                                        ->required(),
                                    FileUpload::make('image')
                                        ->label('Foto')
                                        ->image()
                                        ->disk('public')
                                        ->directory('landing/team')
                                        ->helperText('Kosongkan untuk menggunakan foto default'),
                                ])
                                ->reorderable()
                                ->collapsible()
                                ->itemLabel(fn (array $state): ?string => $state['name'] ?? 'Anggota Baru'),
                        ]),

                    Tab::make('Proses Pemesanan')
                        ->icon('heroicon-o-clipboard-document-list')
                        ->schema([
                            TextInput::make('order_process.heading')
                                ->label('Heading'),
                            Textarea::make('order_process.intro_text')
                                ->label('Teks Intro (ditampilkan di bawah timeline)')
                                ->rows(3),
                            TextInput::make('order_process.cta_text')
                                ->label('Teks Tombol CTA'),
                            Repeater::make('order_process.steps')
                                ->label('Langkah-langkah')
                                ->schema([
                                    TextInput::make('title')
                                        ->label('Judul langkah (opsional)')
                                        ->placeholder('Konsultasi'),
                                    Textarea::make('description')
                                        ->label('Deskripsi')
                                        ->required()
                                        ->rows(2),
                                ])
                                ->reorderable()
                                ->collapsible()
                                ->defaultItems(0)
                                ->itemLabel(fn (array $state): ?string => ($state['title'] ?? null) ?: \Illuminate\Support\Str::limit($state['description'] ?? '', 50)),
                        ]),

                    Tab::make('Produk')
                        ->icon('heroicon-o-cube')
                        ->schema([
                            TextInput::make('products.heading')
                                ->label('Heading')
                                ->placeholder('Aplikasi dari GeoMap'),
                            Textarea::make('products.description')
                                ->label('Deskripsi')
                                ->rows(2),
                            TextInput::make('products.cta_text')
                                ->label('Teks tombol ke halaman /produk')
                                ->placeholder('Semua produk'),
                            TextInput::make('products.page_title')
                                ->label('Judul halaman /produk')
                                ->placeholder('Produk GeoMap'),
                            Textarea::make('products.page_description')
                                ->label('Deskripsi halaman /produk (juga meta description)')
                                ->rows(2),
                        ]),

                    Tab::make('Halaman Layanan')
                        ->icon('heroicon-o-briefcase')
                        ->schema([
                            TextInput::make('services_page.title')
                                ->label('Judul halaman /layanan (juga meta title)')
                                ->placeholder('Layanan Pemetaan & Analisis Spasial'),
                            Textarea::make('services_page.description')
                                ->label('Deskripsi (juga meta description)')
                                ->rows(2),
                            Textarea::make('services_page.price_note')
                                ->label('Catatan harga (di bawah daftar)')
                                ->rows(2)
                                ->placeholder('Harga final tergantung luas wilayah, ketersediaan data, dan tingkat kesulitan.'),
                            TextInput::make('services_page.cta_text')
                                ->label('Teks tombol konsultasi')
                                ->placeholder('Konsultasi gratis via WhatsApp'),
                        ]),

                    Tab::make('Halaman Drone')
                        ->icon('heroicon-o-paper-airplane')
                        ->schema([
                            Section::make('Hero')
                                ->description('Halaman /pemetaan-drone dengan animasi 3D drone. Field yang dikosongkan = disembunyikan.')
                                ->columns(2)
                                ->schema([
                                    TextInput::make('drone_page.title')->label('Judul (H1)')->placeholder('Pemetaan Drone'),
                                    TextInput::make('drone_page.title_highlight')->label('Lanjutan judul (oranye)'),
                                    Textarea::make('drone_page.description')->label('Deskripsi')->rows(3)->columnSpanFull(),
                                    TagsInput::make('drone_page.badges')->label('Badge di hero')->reorderable()->columnSpanFull(),
                                    TextInput::make('drone_page.whatsapp_message')->label('Pesan WhatsApp tombol')->columnSpanFull(),
                                    Textarea::make('drone_page.meta_description')->label('Meta description (SEO)')->rows(2)->maxLength(300),
                                    FileUpload::make('drone_page.og_image')->label('Gambar share (OG image)')->image()->disk('public')->directory('landing/drone')->maxSize(2048),
                                ]),
                            Section::make('Section yang ditampilkan')
                                ->columns(3)
                                ->schema(collect(DronePage::SECTIONS)
                                    ->map(fn (string $label, string $key) => Toggle::make('drone_page.show_'.$key)->label($label)->default(true))
                                    ->values()->all()),
                            Section::make('Tentang layanan')
                                ->collapsible()
                                ->schema([
                                    TextInput::make('drone_page.about_title')->label('Judul'),
                                    Repeater::make('drone_page.about_paragraphs')->label('Paragraf')
                                        ->simple(Textarea::make('text')->rows(3)->required())
                                        ->reorderable()->defaultItems(0),
                                    Textarea::make('drone_page.quote')->label('Kutipan')->rows(2),
                                    Repeater::make('drone_page.stats')->label('Angka spesifikasi')
                                        ->schema([
                                            TextInput::make('value')->label('Angka')->required()->placeholder('± 3 cm'),
                                            TextInput::make('label')->label('Keterangan')->required()->placeholder('resolusi piksel (GSD)'),
                                        ])->columns(2)->reorderable()->defaultItems(0)->grid(2),
                                ]),
                            Section::make('Hasil yang diterima')
                                ->collapsible()
                                ->schema([
                                    TextInput::make('drone_page.outputs_title')->label('Judul'),
                                    Textarea::make('drone_page.outputs_description')->label('Deskripsi')->rows(2),
                                    Repeater::make('drone_page.outputs')->label('Output')
                                        ->schema([
                                            Select::make('icon')->label('Icon')->options(FontAwesomeIcon::options())->searchable()->allowHtml(),
                                            TextInput::make('title')->label('Judul')->required(),
                                            Textarea::make('description')->label('Deskripsi')->rows(2)->columnSpanFull(),
                                        ])->columns(2)->reorderable()->collapsible()->defaultItems(0)
                                        ->itemLabel(fn (array $state): ?string => $state['title'] ?? null),
                                ]),
                            Section::make('Paket')
                                ->collapsible()
                                ->description('Kartu paket diambil dari menu Layanan. Kosongkan tipe = otomatis tipe yang slug-nya mengandung "drone".')
                                ->schema([
                                    Select::make('drone_page.service_type_id')->label('Tipe layanan yang ditampilkan')
                                        ->options(fn () => rescue(fn () => ServiceType::query()->orderBy('sort_order')->pluck('name', 'id')->all(), [], false))
                                        ->searchable(),
                                    TextInput::make('drone_page.packages_title')->label('Judul'),
                                    Textarea::make('drone_page.packages_description')->label('Deskripsi')->rows(2),
                                ]),
                            Section::make('Cara kerja')
                                ->collapsible()
                                ->schema([
                                    TextInput::make('drone_page.steps_title')->label('Judul'),
                                    Textarea::make('drone_page.steps_description')->label('Deskripsi')->rows(2),
                                    Repeater::make('drone_page.steps')->label('Tahap')
                                        ->schema([
                                            TextInput::make('title')->label('Judul')->required(),
                                            Textarea::make('description')->label('Deskripsi')->rows(2),
                                        ])->reorderable()->collapsible()->defaultItems(0)
                                        ->itemLabel(fn (array $state): ?string => $state['title'] ?? null),
                                ]),
                            Section::make('Pemanfaatan')
                                ->collapsible()
                                ->schema([
                                    TextInput::make('drone_page.use_cases_title')->label('Judul'),
                                    Repeater::make('drone_page.use_cases')->label('Daftar')
                                        ->schema([
                                            TextInput::make('title')->label('Judul')->required(),
                                            TextInput::make('description')->label('Keterangan singkat'),
                                        ])->columns(2)->reorderable()->defaultItems(0),
                                ]),
                            Section::make('FAQ & CTA')
                                ->collapsible()
                                ->schema([
                                    Repeater::make('drone_page.faq')->label('FAQ')
                                        ->schema([
                                            TextInput::make('question')->label('Pertanyaan')->required(),
                                            Textarea::make('answer')->label('Jawaban')->rows(2)->required(),
                                        ])->reorderable()->collapsible()->defaultItems(0)
                                        ->itemLabel(fn (array $state): ?string => $state['question'] ?? null),
                                    TextInput::make('drone_page.cta_title')->label('Judul CTA akhir'),
                                    Textarea::make('drone_page.cta_text')->label('Teks CTA akhir')->rows(2),
                                ]),
                        ]),

                    Tab::make('Tools')
                        ->icon('heroicon-o-beaker')
                        ->schema([
                            Toggle::make('tools.enabled')
                                ->label('Tampilkan menu "Tools" (mode segera hadir)')
                                ->helperText('Saat diklik, menu Tools membuka modal "segera hadir".')
                                ->default(true),
                            TextInput::make('tools.menu_label')
                                ->label('Label menu')
                                ->placeholder('Tools'),
                            TextInput::make('tools.badge')
                                ->label('Badge di menu')
                                ->placeholder('SEGERA'),
                            TextInput::make('tools.stamp')
                                ->label('Teks cap di modal')
                                ->placeholder('SEDANG DISURVEI'),
                            TextInput::make('tools.title')
                                ->label('Judul modal')
                                ->placeholder('Tools GeoMap segera hadir'),
                            Textarea::make('tools.description')
                                ->label('Deskripsi modal')
                                ->rows(2),
                            Repeater::make('tools.items')
                                ->label('Daftar tools yang akan datang')
                                ->simple(
                                    TextInput::make('name')
                                        ->label('Nama tool')
                                        ->required(),
                                )
                                ->reorderable()
                                ->defaultItems(0),
                            TextInput::make('tools.cta_text')
                                ->label('Teks tombol (ke WhatsApp)')
                                ->placeholder('Kabari saya lewat WhatsApp'),
                            TextInput::make('tools.cta_message')
                                ->label('Pesan WhatsApp tombol')
                                ->placeholder('Halo, kabari saya kalau Tools GeoMap sudah rilis'),
                        ]),

                    Tab::make('FAQ')
                        ->icon('heroicon-o-question-mark-circle')
                        ->schema([
                            TextInput::make('faq.heading')
                                ->label('Heading')
                                ->placeholder('Sebelum memesan'),
                            Repeater::make('faq.items')
                                ->label('Pertanyaan')
                                ->schema([
                                    TextInput::make('question')
                                        ->label('Pertanyaan')
                                        ->required(),
                                    Textarea::make('answer')
                                        ->label('Jawaban')
                                        ->required()
                                        ->rows(3),
                                ])
                                ->reorderable()
                                ->collapsible()
                                ->defaultItems(0)
                                ->itemLabel(fn (array $state): ?string => $state['question'] ?? 'Pertanyaan Baru'),
                        ]),

                    Tab::make('CTA Akhir')
                        ->icon('heroicon-o-megaphone')
                        ->schema([
                            TextInput::make('final_cta.heading')
                                ->label('Heading')
                                ->placeholder('Punya wilayah yang perlu dipetakan?'),
                            TextInput::make('final_cta.cta_text')
                                ->label('Teks tombol')
                                ->placeholder('Mulai konsultasi gratis'),
                        ]),

                    Tab::make('Kontak')
                        ->icon('heroicon-o-phone')
                        ->schema([
                            TextInput::make('contact.whatsapp_number')
                                ->label('Nomor WhatsApp')
                                ->placeholder(config('site.whatsapp_number'))
                                ->helperText('Format internasional, misal +6285... Kosongkan untuk memakai nilai .env (WHATSAPP_NUMBER).'),
                            TextInput::make('contact.whatsapp_message')
                                ->label('Pesan awal WhatsApp')
                                ->placeholder(config('site.whatsapp_message')),
                        ]),

                    Tab::make('SEO')
                        ->icon('heroicon-o-magnifying-glass')
                        ->schema([
                            TextInput::make('seo.title')
                                ->label('Meta Title')
                                ->helperText('Title tag untuk halaman utama'),
                            Textarea::make('seo.description')
                                ->label('Meta Description')
                                ->rows(3),
                            TagsInput::make('seo.keywords')
                                ->label('Meta Keywords')
                                ->separator(','),
                        ]),

                    Tab::make('Footer')
                        ->icon('heroicon-o-bars-3')
                        ->schema([
                            TextInput::make('footer.company_name')
                                ->label('Nama Perusahaan'),
                            Textarea::make('footer.description')
                                ->label('Deskripsi')
                                ->rows(3),
                            Textarea::make('footer.founder_info')
                                ->label('Info Founder (HTML allowed)')
                                ->rows(2),
                            TextInput::make('footer.instagram_url')
                                ->label('Instagram URL')
                                ->url(),
                            TextInput::make('footer.instagram_handle')
                                ->label('Instagram Handle')
                                ->placeholder('@geomap_web.id'),
                        ]),
                ])
                ->vertical()
                ->persistTabInQueryString(),
        ]);
    }

    public function content(Schema $schema): Schema
    {
        return $schema
            ->components([
                $this->getFormContentComponent(),
            ]);
    }

    public function getFormContentComponent(): Form
    {
        return Form::make([EmbeddedSchema::make('form')])
            ->id('form')
            ->livewireSubmitHandler('save')
            ->footer([
                Actions::make($this->getFormActions())
                    ->sticky()
                    ->key('form-actions'),
            ]);
    }

    /**
     * @return array<Action>
     */
    protected function getFormActions(): array
    {
        return [
            Action::make('save')
                ->label('Simpan Perubahan')
                ->submit('save')
                ->keyBindings(['mod+s']),
        ];
    }

    public function save(): void
    {
        $data = $this->form->getState();

        foreach ($this->settingsMap as $formKey => $setting) {
            if (isset($data[$formKey])) {
                SiteSetting::set($setting['key'], $data[$formKey], $setting['group']);
            }
        }

        Notification::make()
            ->title('Landing page berhasil disimpan')
            ->success()
            ->send();
    }
}

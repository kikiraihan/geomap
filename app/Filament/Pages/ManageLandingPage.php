<?php

namespace App\Filament\Pages;

use App\Enums\FontAwesomeIcon;
use App\Models\SiteSetting;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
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
    ];

    public function mount(): void
    {
        $formData = [];

        foreach ($this->settingsMap as $formKey => $setting) {
            $formData[$formKey] = SiteSetting::get($setting['key'], []);
        }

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
                                ->simple(
                                    Textarea::make('description')
                                        ->label('Deskripsi')
                                        ->required()
                                        ->rows(2),
                                )
                                ->reorderable()
                                ->defaultItems(0),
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

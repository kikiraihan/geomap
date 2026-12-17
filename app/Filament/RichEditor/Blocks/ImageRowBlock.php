<?php

namespace App\Filament\RichEditor\Blocks;

use App\Filament\RichEditor\RichEditorPreset;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\RichEditor\RichContentCustomBlock;
use Filament\Schemas\Components\Grid;

/**
 * Blok editor "Gambar berdampingan" (revisi 2026-12): 2–4 gambar dalam satu baris,
 * masing-masing dengan keterangan. Di layar HP otomatis bertumpuk.
 */
class ImageRowBlock extends RichContentCustomBlock
{
    public const RATIOS = ['auto' => 'Asli (tinggi bebas)', '4/3' => '4 : 3', '16/9' => '16 : 9', '1/1' => 'Persegi', '3/4' => 'Potret 3 : 4'];

    public static function getId(): string
    {
        return 'gm_gallery';
    }

    public static function getLabel(): string
    {
        return 'Gambar berdampingan (2–4 dalam satu baris)';
    }

    public static function getIcon(): string
    {
        return 'heroicon-o-view-columns';
    }

    public static function configureEditorAction(Action $action): Action
    {
        return $action
            ->modalDescription('Susun beberapa gambar sejajar dalam satu baris. Urutan bisa digeser.')
            ->modalWidth('3xl')
            ->schema([
                Repeater::make('images')
                    ->label('Gambar')
                    ->schema([
                        FileUpload::make('image')
                            ->label('Gambar')
                            ->image()
                            ->disk(RichEditorPreset::DISK)
                            ->directory(RichEditorPreset::DIRECTORY)
                            ->maxSize(4096)
                            ->required(),
                        TextInput::make('caption')->label('Keterangan')->maxLength(200),
                    ])
                    ->minItems(2)
                    ->maxItems(4)
                    ->defaultItems(2)
                    ->reorderable()
                    ->grid(2)
                    ->addActionLabel('+ Tambah gambar'),
                Grid::make(2)->schema([
                    Select::make('ratio')->label('Bentuk gambar')->options(self::RATIOS)->default('4/3')->native(false),
                    Toggle::make('gap')->label('Beri jarak antar gambar')->default(true)->inline(false),
                ]),
                TextInput::make('caption')->label('Keterangan bersama (opsional)')->maxLength(250),
            ]);
    }

    public static function getPreviewLabel(array $config): string
    {
        return 'Gambar berdampingan · '.count(static::images($config)).' gambar';
    }

    public static function toPreviewHtml(array $config): ?string
    {
        return static::render($config);
    }

    public static function toHtml(array $config, array $data): ?string
    {
        return static::render($config);
    }

    /**
     * @param  array<string, mixed>  $config
     * @return array<int, array{src: string, caption: string}>
     */
    protected static function images(array $config): array
    {
        return collect($config['images'] ?? [])
            ->filter(fn ($i) => is_array($i))
            ->map(fn ($i) => ['src' => RichEditorPreset::imageUrl($i['image'] ?? null), 'caption' => trim((string) ($i['caption'] ?? ''))])
            ->filter(fn ($i) => $i['src'])
            ->take(4)
            ->values()
            ->all();
    }

    /**
     * @param  array<string, mixed>  $config
     */
    protected static function render(array $config): string
    {
        $images = static::images($config);
        if ($images === []) {
            return '';
        }

        $ratio = array_key_exists((string) ($config['ratio'] ?? ''), self::RATIOS) ? (string) $config['ratio'] : '4/3';
        $style = '--cols:'.count($images).($ratio !== 'auto' ? ';--ratio:'.$ratio : '');
        $class = 'gm-gallery'.($ratio !== 'auto' ? ' is-cropped' : '').(($config['gap'] ?? true) ? '' : ' no-gap');

        $html = '<div class="'.$class.'" style="'.$style.'">';
        foreach ($images as $img) {
            $html .= '<figure><img src="'.e($img['src']).'" alt="'.e($img['caption']).'" loading="lazy" decoding="async">'
                .($img['caption'] !== '' ? '<figcaption>'.e($img['caption']).'</figcaption>' : '')
                .'</figure>';
        }
        $html .= '</div>';

        $caption = trim((string) ($config['caption'] ?? ''));
        if ($caption !== '') {
            $html = '<figure class="gm-gallery-wrap">'.$html.'<figcaption>'.e($caption).'</figcaption></figure>';
        }

        return $html;
    }
}

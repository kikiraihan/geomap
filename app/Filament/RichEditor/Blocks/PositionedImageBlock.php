<?php

namespace App\Filament\RichEditor\Blocks;

use App\Filament\RichEditor\RichEditorPreset;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\RichEditor\RichContentCustomBlock;
use Filament\Schemas\Components\Grid;

/**
 * Blok editor "Gambar + posisi" (revisi 2026-12): satu gambar dengan lebar (25–100%)
 * dan posisi (kiri dengan teks mengalir, tengah, kanan, penuh) + keterangan.
 * Semua nilai config di-escape / divalidasi ke daftar yang diizinkan sebelum dirender.
 */
class PositionedImageBlock extends RichContentCustomBlock
{
    public const WIDTHS = ['25' => '25% (kecil)', '33' => '33%', '50' => '50% (setengah)', '66' => '66%', '75' => '75%', '100' => '100% (penuh)'];

    public const ALIGNS = [
        'left' => 'Kiri — teks mengalir di kanan',
        'center' => 'Tengah',
        'right' => 'Kanan — teks mengalir di kiri',
    ];

    public static function getId(): string
    {
        return 'gm_image';
    }

    public static function getLabel(): string
    {
        return 'Gambar + posisi & ukuran';
    }

    public static function getIcon(): string
    {
        return 'heroicon-o-photo';
    }

    public static function configureEditorAction(Action $action): Action
    {
        return $action
            ->modalDescription('Atur ukuran dan posisi gambar di dalam artikel.')
            ->schema([
                FileUpload::make('image')
                    ->label('Gambar')
                    ->image()
                    ->disk(RichEditorPreset::DISK)
                    ->directory(RichEditorPreset::DIRECTORY)
                    ->maxSize(4096)
                    ->required(),
                Grid::make(2)->schema([
                    Select::make('width')->label('Lebar')->options(self::WIDTHS)->default('50')->required()->native(false),
                    Select::make('align')->label('Posisi')->options(self::ALIGNS)->default('center')->required()->native(false),
                ]),
                TextInput::make('alt')->label('Teks alternatif (SEO)')->maxLength(200),
                TextInput::make('caption')->label('Keterangan di bawah gambar')->maxLength(250),
                TextInput::make('url')->label('Link saat diklik (opsional)')->url()->maxLength(500),
            ]);
    }

    public static function getPreviewLabel(array $config): string
    {
        $w = self::WIDTHS[(string) ($config['width'] ?? '')] ?? '';
        $a = self::ALIGNS[(string) ($config['align'] ?? '')] ?? '';

        return trim('Gambar · '.strtok($w, ' ').' · '.strtok($a, ' —'));
    }

    public static function toPreviewHtml(array $config): ?string
    {
        return static::render($config, preview: true);
    }

    public static function toHtml(array $config, array $data): ?string
    {
        return static::render($config);
    }

    /**
     * @param  array<string, mixed>  $config
     */
    protected static function render(array $config, bool $preview = false): string
    {
        $src = RichEditorPreset::imageUrl($config['image'] ?? null);
        if (! $src) {
            return '';
        }

        $width = array_key_exists((string) ($config['width'] ?? ''), self::WIDTHS) ? (string) $config['width'] : '50';
        $align = array_key_exists((string) ($config['align'] ?? ''), self::ALIGNS) ? (string) $config['align'] : 'center';
        $alt = e((string) ($config['alt'] ?? $config['caption'] ?? ''));
        $caption = trim((string) ($config['caption'] ?? ''));
        $url = RichEditorPreset::safeUrl($config['url'] ?? null);

        $img = '<img src="'.e($src).'" alt="'.$alt.'" loading="lazy" decoding="async">';
        if ($url && ! $preview) {
            $img = '<a href="'.e($url).'" target="_blank" rel="noopener">'.$img.'</a>';
        }

        // Pratinjau di editor: tanpa float supaya kotak blok tetap rapi.
        $style = $preview
            ? 'max-width:'.$width.'%;margin:0 auto'
            : '--w:'.$width.'%';

        return '<figure class="gm-figure gm-align-'.$align.'" style="'.$style.'">'.$img
            .($caption !== '' ? '<figcaption>'.e($caption).'</figcaption>' : '')
            .'</figure>';
    }
}

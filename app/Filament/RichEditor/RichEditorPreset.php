<?php

namespace App\Filament\RichEditor;

use App\Filament\RichEditor\Blocks\ImageRowBlock;
use App\Filament\RichEditor\Blocks\PositionedImageBlock;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\RichEditor\RichContentRenderer;
use Filament\Forms\Components\RichEditor\ToolbarButtonGroup;
use Illuminate\Support\Facades\Storage;

/**
 * Editor artikel lengkap untuk Blog & Layanan (revisi 2026-12):
 * - gambar bisa diperbesar/diperkecil langsung (drag handle) — `resizableImages()`
 * - layout kolom (grid) → dua gambar/teks dalam satu baris
 * - blok "Gambar + posisi & ukuran" (kiri/tengah/kanan, 25–100%, keterangan)
 * - blok "Gambar berdampingan" (2–4 gambar sejajar)
 * - perataan teks, tabel, details, highlight, lead, dsb.
 *
 * Konten tetap disimpan sebagai HTML (kolom lama tidak berubah). Halaman publik
 * merender lewat RichEditorPreset::render() supaya blok kustom ikut tampil.
 */
class RichEditorPreset
{
    /** Disk & folder lampiran — sama dengan lampiran blog sebelumnya. */
    public const DISK = 'blog';

    public const DIRECTORY = 'attachments';

    /**
     * @return array<class-string>
     */
    public static function blocks(): array
    {
        return [PositionedImageBlock::class, ImageRowBlock::class];
    }

    public static function configure(RichEditor $editor): RichEditor
    {
        return $editor
            ->toolbarButtons([
                ['bold', 'italic', 'underline', 'strike', 'link', 'highlight', 'clearFormatting'],
                ['h2', 'h3', 'h4', 'lead', 'small'],
                [ToolbarButtonGroup::make('Perataan', ['alignStart', 'alignCenter', 'alignEnd', 'alignJustify'])],
                ['blockquote', 'bulletList', 'orderedList', 'horizontalRule', 'details'],
                ['attachFiles', 'grid', 'table', 'customBlocks'],
                ['undo', 'redo'],
            ])
            ->floatingToolbars([
                'paragraph' => ['bold', 'italic', 'underline', 'strike', 'link', 'highlight'],
                'heading' => ['h2', 'h3', 'h4'],
                'table' => [
                    'tableAddColumnBefore', 'tableAddColumnAfter', 'tableDeleteColumn',
                    'tableAddRowBefore', 'tableAddRowAfter', 'tableDeleteRow',
                    'tableMergeCells', 'tableSplitCell', 'tableToggleHeaderRow', 'tableDelete',
                ],
                'grid' => ['gridAddColumnBefore', 'gridAddColumnAfter', 'gridDeleteColumn', 'gridDelete'],
            ])
            ->resizableImages()
            ->fileAttachmentsDisk(self::DISK)
            ->fileAttachmentsDirectory(self::DIRECTORY)
            ->fileAttachmentsVisibility('public')
            ->fileAttachmentsAcceptedFileTypes(['image/jpeg', 'image/png', 'image/webp', 'image/gif'])
            ->fileAttachmentsMaxSize(4096)
            ->customBlocks(self::blocks())
            ->minimalCustomBlockControls()
            ->extraInputAttributes(['style' => 'min-height: 28rem;']);
    }

    /**
     * HTML siap tampil. Konten dengan blok kustom dirender (dan disanitasi) oleh
     * RichContentRenderer; konten lama tanpa blok kustom ditampilkan apa adanya
     * seperti sebelumnya, supaya artikel lama (SEO) tidak berubah.
     */
    public static function render(?string $html): string
    {
        $html = (string) $html;

        if (! str_contains($html, 'data-type="customBlock"')) {
            return $html;
        }

        return RichContentRenderer::make($html)
            ->fileAttachmentsDisk(self::DISK)
            ->fileAttachmentsVisibility('public')
            ->customBlocks(self::blocks())
            ->toHtml();
    }

    public static function imageUrl(mixed $path): ?string
    {
        if (is_array($path)) {
            $path = reset($path) ?: null;
        }
        if (! is_string($path) || $path === '') {
            return null;
        }
        if (preg_match('#^https?://#i', $path)) {
            return $path;
        }

        return Storage::disk(self::DISK)->url(ltrim($path, '/'));
    }

    public static function safeUrl(mixed $url): ?string
    {
        return is_string($url) && preg_match('#^(https?://|/(?!/))#i', $url) ? $url : null;
    }
}

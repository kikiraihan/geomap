<?php

namespace App\Support;

use App\Models\Blog;
use Illuminate\Support\Facades\Storage;
use Throwable;

/**
 * Thumbnail kecil untuk gambar blog (dipakai di daftar /blog dan landing page).
 *
 * Gambar asli tetap utuh di disk `blog`; salinan JPEG lebar maks. THUMB_WIDTH px
 * disimpan di `thumbs/<path-asli>.jpg` pada disk yang sama. Dibuat saat gambar
 * diunggah/diganti (Blog::saved) dan bisa diisi ulang dengan `php artisan blog:thumbnails`.
 * Selama thumbnail belum ada, halaman memakai gambar asli — tidak pernah kosong.
 */
class BlogThumbnail
{
    public const THUMB_WIDTH = 720;

    public const QUALITY = 78;

    public static function pathFor(string $original): string
    {
        return 'thumbs/'.ltrim($original, '/').'.jpg';
    }

    public static function exists(?string $original): bool
    {
        return filled($original) && Storage::disk('blog')->exists(self::pathFor($original));
    }

    /**
     * URL thumbnail kalau sudah ada, kalau belum URL gambar asli / placeholder.
     */
    public static function url(Blog $blog): string
    {
        $original = $blog->getAttributes()['gambar'] ?? null;

        if (self::exists($original)) {
            return Storage::disk('blog')->url(self::pathFor($original));
        }

        return $blog->gambar_url;
    }

    /**
     * Buat (ulang) thumbnail. Mengembalikan false kalau file asli tidak ada,
     * bukan gambar, atau GD gagal — tidak pernah melempar exception.
     */
    public static function generate(?string $original, bool $force = false): bool
    {
        if (blank($original) || ! function_exists('imagecreatefromstring')) {
            return false;
        }

        $disk = Storage::disk('blog');
        $target = self::pathFor($original);

        if (! $force && $disk->exists($target)) {
            return true;
        }

        try {
            if (! $disk->exists($original)) {
                return false;
            }

            $src = @imagecreatefromstring($disk->get($original));
            if (! $src) {
                return false;
            }

            $w = imagesx($src);
            $h = imagesy($src);
            $newW = min(self::THUMB_WIDTH, $w);
            $newH = (int) max(1, round($h * $newW / $w));

            $dst = imagecreatetruecolor($newW, $newH);
            // Latar putih untuk PNG/WebP transparan (JPEG tidak punya alpha).
            imagefill($dst, 0, 0, imagecolorallocate($dst, 255, 255, 255));
            imagecopyresampled($dst, $src, 0, 0, 0, 0, $newW, $newH, $w, $h);
            imageinterlace($dst, true); // progressive JPEG

            ob_start();
            imagejpeg($dst, null, self::QUALITY);
            $jpeg = (string) ob_get_clean();

            imagedestroy($src);
            imagedestroy($dst);

            return $jpeg !== '' && $disk->put($target, $jpeg);
        } catch (Throwable $e) {
            report($e);

            return false;
        }
    }

    public static function delete(?string $original): void
    {
        if (filled($original)) {
            Storage::disk('blog')->delete(self::pathFor($original));
        }
    }
}

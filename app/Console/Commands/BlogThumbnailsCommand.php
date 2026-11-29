<?php

namespace App\Console\Commands;

use App\Models\Blog;
use App\Support\BlogThumbnail;
use Illuminate\Console\Command;

/**
 * Isi thumbnail gambar blog yang belum ada (artikel lama sebelum fitur ini).
 * Dijalankan otomatis oleh `make deploy`; aman diulang — yang sudah ada dilewati.
 */
class BlogThumbnailsCommand extends Command
{
    protected $signature = 'blog:thumbnails {--force : Buat ulang semua thumbnail}';

    protected $description = 'Buat thumbnail kecil untuk gambar blog (daftar /blog & landing page)';

    public function handle(): int
    {
        $made = $skipped = $failed = 0;

        Blog::query()->whereNotNull('gambar')->where('gambar', '!=', '')
            ->select(['id', 'gambar'])
            ->orderBy('id')
            ->chunk(50, function ($blogs) use (&$made, &$skipped, &$failed) {
                foreach ($blogs as $blog) {
                    $original = $blog->getAttributes()['gambar'];

                    if (! $this->option('force') && BlogThumbnail::exists($original)) {
                        $skipped++;

                        continue;
                    }

                    BlogThumbnail::generate($original, (bool) $this->option('force')) ? $made++ : $failed++;
                }
            });

        $this->info("Thumbnail dibuat: {$made}, sudah ada: {$skipped}, gagal/tidak ada file: {$failed}");

        return self::SUCCESS;
    }
}

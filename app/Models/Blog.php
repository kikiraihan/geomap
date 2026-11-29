<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use App\Support\BlogThumbnail;

class Blog extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'text',
        'gambar',
        'meta_description',
        'meta_keyword',
        'is_published',
        'published_at',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'published_at' => 'datetime',
        'is_published' => 'boolean',
    ];

    /**
     * Boot the model — auto-generate slug from title.
     */
    protected static function booted(): void
    {
        static::creating(function (Blog $blog) {
            if (empty($blog->slug)) {
                $blog->slug = Str::slug($blog->title);
            }
        });

        static::updating(function (Blog $blog) {
            if ($blog->isDirty('title') && ! $blog->isDirty('slug')) {
                $blog->slug = Str::slug($blog->title);
            }
        });

        // Thumbnail kecil untuk daftar blog (lihat App\Support\BlogThumbnail).
        static::saved(function (Blog $blog) {
            if ($blog->wasChanged('gambar') || $blog->wasRecentlyCreated) {
                BlogThumbnail::delete($blog->getOriginal('gambar'));
                BlogThumbnail::generate($blog->getAttributes()['gambar'] ?? null);
            }
        });

        static::deleted(function (Blog $blog) {
            BlogThumbnail::delete($blog->getAttributes()['gambar'] ?? null);
        });
    }

    /**
     * Scope: only published blogs.
     */
    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }

    /**
     * Get the gambar URL — resolves from the 'blog' disk safely.
     */
    public function getGambarUrlAttribute(): string
    {
        if (! empty($this->attributes['gambar'])) {
            return Storage::disk('blog')->url($this->attributes['gambar']);
        }

        return asset('images/sistem/kosong2.png');
    }

    /**
     * URL thumbnail kecil (fallback: gambar asli / placeholder).
     */
    public function getThumbUrlAttribute(): string
    {
        return BlogThumbnail::url($this);
    }

    /**
     * Perkiraan waktu baca (menit). Memakai kolom `text_length` hasil
     * selectRaw kalau ada, supaya daftar blog tidak perlu memuat isi artikel.
     */
    public function getReadMinutesAttribute(): int
    {
        $chars = $this->attributes['text_length'] ?? strlen(strip_tags((string) ($this->attributes['text'] ?? '')));

        // ± 6 karakter per kata (HTML ikut terhitung), 200 kata per menit.
        return max(1, (int) round(((int) $chars) / 6 / 200));
    }

    /**
     * Get the advertisement cards for this blog.
     */
    public function advertisementCards(): HasMany
    {
        return $this->hasMany(AdvertisementCard::class)->orderBy('sort_order');
    }
}

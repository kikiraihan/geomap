<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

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
     * Get the advertisement cards for this blog.
     */
    public function advertisementCards(): HasMany
    {
        return $this->hasMany(AdvertisementCard::class)->orderBy('sort_order');
    }
}

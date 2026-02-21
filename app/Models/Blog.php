<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Blog extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'text',
        'gambar',
        'meta_description',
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
     * Get the gambar URL.
     * Supports both old format (from 'gambar' disk) and new format (from 'public' disk).
     */
    public function getGambarUrlAttribute(): string
    {
        if ($this->attributes['gambar']) {
            // If it starts with 'blog-images/' it's from the new Filament upload
            if (str_starts_with($this->attributes['gambar'], 'blog-images/')) {
                return asset('storage/' . $this->attributes['gambar']);
            }
            // Legacy: try as a direct URL or storage path
            return asset('storage/' . $this->attributes['gambar']);
        }

        return asset('images/sistem/kosong2.png');
    }
}

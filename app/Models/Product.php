<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Product extends Model
{
    public const STATUSES = [
        'live' => 'Live',
        'beta' => 'Beta',
        'soon' => 'Segera',
    ];

    protected $fillable = [
        'name',
        'slug',
        'url',
        'tagline',
        'description',
        'category',
        'status',
        'audience',
        'features',
        'pricing',
        'cta_text',
        'monogram',
        'logo',
        'is_featured',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'audience' => 'array',
        'features' => 'array',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    /**
     * Slug otomatis dari nama, dijaga tetap unik.
     */
    protected static function booted(): void
    {
        static::saving(function (Product $product) {
            if (blank($product->slug)) {
                $base = Str::slug($product->name) ?: 'produk';
                $slug = $base;
                $i = 2;
                while (static::where('slug', $slug)->whereKeyNot($product->getKey())->exists()) {
                    $slug = $base.'-'.$i++;
                }
                $product->slug = $slug;
            }
        });
    }

    /**
     * Scope: produk yang tampil di website, urut sesuai sort_order.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('sort_order')->orderBy('id');
    }

    /**
     * Produk aktif untuk halaman publik. Aman dipanggil sebelum migrasi
     * dijalankan (mis. jeda antara `git pull` dan `migrate` saat deploy):
     * tabel yang belum ada dianggap "belum ada produk".
     *
     * @return \Illuminate\Support\Collection<int, Product>
     */
    public static function forSite(): \Illuminate\Support\Collection
    {
        try {
            return static::query()->active()->get();
        } catch (\Illuminate\Database\QueryException $e) {
            report($e);

            return collect();
        }
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? Str::title((string) $this->status);
    }

    /**
     * Produk berstatus "segera" tampil tanpa tombol buka aplikasi.
     */
    public function getIsOpenableAttribute(): bool
    {
        return $this->status !== 'soon' && filled($this->url);
    }

    public function getLogoUrlAttribute(): ?string
    {
        return filled($this->logo) ? Storage::disk('public')->url($this->logo) : null;
    }

    public function getMonogramTextAttribute(): string
    {
        if (filled($this->monogram)) {
            return Str::upper($this->monogram);
        }

        return Str::upper(collect(preg_split('/\s+/', trim($this->name)))
            ->take(2)
            ->map(fn ($w) => Str::substr($w, 0, 1))
            ->implode(''));
    }
}

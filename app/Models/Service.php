<?php

namespace App\Models;

use App\Models\Concerns\HasUniqueSlug;
use App\Support\SiteContact;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Database\QueryException;

/**
 * Satu layanan GeoMap yang bisa dipesan (halaman /layanan, admin → Layanan).
 */
class Service extends Model
{
    use HasUniqueSlug;

    public const PRICE_TYPES = [
        'fixed' => 'Harga tetap',
        'range' => 'Kisaran harga',
        'quote' => 'Sesuai kebutuhan (tanpa angka)',
    ];

    protected $fillable = [
        'service_type_id', 'name', 'slug', 'tagline', 'description',
        // Revisi 2026-12: halaman detail ala blog (sampul + artikel panjang)
        'image', 'content', 'meta_description',
        'price_type', 'price', 'price_min', 'price_max', 'price_unit', 'duration',
        'features', 'deliverables', 'specs', 'cost', 'margin_pct', 'whatsapp_message',
        'show_price', 'is_featured', 'badge_label', 'is_active', 'sort_order',
    ];

    /** Biaya & margin internal tidak boleh ikut terserialisasi ke luar admin. */
    protected $hidden = ['cost', 'margin_pct'];

    protected $casts = [
        'features' => 'array',
        'deliverables' => 'array',
        'specs' => 'array',
        'cost' => 'integer',
        'margin_pct' => 'integer',
        'price' => 'integer',
        'price_min' => 'integer',
        'price_max' => 'integer',
        'show_price' => 'boolean',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function type(): BelongsTo
    {
        return $this->belongsTo(ServiceType::class, 'service_type_id');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('sort_order')->orderBy('id');
    }

    /**
     * Tipe aktif beserta layanan aktifnya, untuk halaman publik. Layanan tanpa tipe
     * dikumpulkan di tipe "Lainnya". Aman sebelum migrasi dijalankan.
     *
     * @return Collection<int, array{type: ?ServiceType, services: Collection}>
     */
    public static function catalog(): Collection
    {
        try {
            // Artikel detail (`content`) tidak dimuat di katalog — hanya dipakai halaman detail.
            $services = static::query()->active()
                ->select(['id', 'service_type_id', 'name', 'slug', 'tagline', 'description', 'image', 'meta_description',
                    'price_type', 'price', 'price_min', 'price_max', 'price_unit', 'duration', 'features', 'deliverables',
                    'specs', 'whatsapp_message', 'show_price', 'is_featured', 'badge_label', 'is_active', 'sort_order'])
                ->with('type')->get()
                ->filter(fn (Service $s) => $s->type === null || $s->type->is_active);
        } catch (QueryException $e) {
            report($e);

            return collect();
        }

        $groups = $services->groupBy(fn (Service $s) => $s->service_type_id ?? 0);

        return $groups
            ->map(fn ($items, $typeId) => ['type' => $items->first()->type, 'services' => $items->values()])
            ->sortBy(fn ($g) => $g['type'] ? [$g['type']->sort_order, $g['type']->id] : [PHP_INT_MAX, PHP_INT_MAX])
            ->values();
    }

    /**
     * Ada layanan aktif yang bisa ditampilkan? (untuk link menu). Aman sebelum migrasi.
     */
    public static function hasPublic(): bool
    {
        try {
            return static::query()->where('is_active', true)->exists();
        } catch (QueryException $e) {
            return false;
        }
    }

    public static function rupiah(?int $value): string
    {
        return 'Rp '.number_format((int) $value, 0, ',', '.');
    }

    /**
     * Teks harga untuk publik, atau null kalau harga tidak ditampilkan.
     */
    public function getPriceTextAttribute(): ?string
    {
        if (! $this->show_price) {
            return null;
        }

        return match ($this->price_type) {
            'fixed' => $this->price ? self::rupiah($this->price) : null,
            'range' => $this->price_min && $this->price_max
                ? self::rupiah($this->price_min).' – '.self::rupiah($this->price_max)
                : ($this->price_min ? 'Mulai '.self::rupiah($this->price_min) : null),
            default => null,
        };
    }

    /**
     * Saran harga jual dari biaya modal + target margin (internal, admin saja):
     * harga = biaya ÷ (1 − margin%).
     */
    public function getSuggestedPriceAttribute(): ?int
    {
        if (! $this->cost || $this->margin_pct === null || $this->margin_pct >= 100) {
            return null;
        }

        return (int) round($this->cost / (1 - $this->margin_pct / 100));
    }

    /**
     * Margin aktual dari harga yang dipasang (fixed, atau batas bawah kisaran) — internal.
     */
    public function getActualMarginPctAttribute(): ?float
    {
        $price = $this->price_type === 'fixed' ? $this->price : ($this->price_type === 'range' ? $this->price_min : null);

        if (! $this->cost || ! $price) {
            return null;
        }

        return round((1 - $this->cost / $price) * 100, 1);
    }

    /**
     * URL gambar sampul (disk public), atau null kalau belum ada.
     */
    public function getImageUrlAttribute(): ?string
    {
        return filled($this->attributes['image'] ?? null)
            ? Storage::disk('public')->url($this->attributes['image'])
            : null;
    }

    /**
     * Punya artikel detail? Dipakai untuk menampilkan link "Lihat detail".
     * Halaman detail tetap bisa dibuka walau kosong (isi dari ringkasan).
     */
    public function getHasContentAttribute(): bool
    {
        return filled(trim(strip_tags((string) ($this->attributes['content'] ?? ''), '<img><iframe>')));
    }

    public function getUrlAttribute(): string
    {
        return route('guest.services.show', ['slug' => $this->slug]);
    }

    /**
     * Ringkasan teks polos untuk kartu & meta description.
     */
    public function excerpt(int $limit = 160): string
    {
        $source = $this->meta_description ?: ($this->tagline ?: ($this->description ?: strip_tags((string) $this->content)));
        $plain = trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags((string) $source), ENT_QUOTES | ENT_HTML5, 'UTF-8')));

        return Str::limit($plain, $limit);
    }

    /**
     * Perkiraan waktu baca artikel detail (menit), sama seperti Blog.
     */
    public function getReadMinutesAttribute(): int
    {
        return max(1, (int) round(strlen(strip_tags((string) ($this->attributes['content'] ?? ''))) / 6 / 200));
    }

    public function getWhatsappUrlAttribute(): string
    {
        return SiteContact::whatsappUrl($this->whatsapp_message ?: 'Halo GeoMap, saya ingin pesan layanan '.$this->name.'.');
    }
}

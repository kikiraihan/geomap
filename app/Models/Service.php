<?php

namespace App\Models;

use App\Models\Concerns\HasUniqueSlug;
use App\Support\SiteContact;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Collection;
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
        'price_type', 'price', 'price_min', 'price_max', 'price_unit', 'duration',
        'features', 'deliverables', 'whatsapp_message',
        'show_price', 'is_featured', 'badge_label', 'is_active', 'sort_order',
    ];

    protected $casts = [
        'features' => 'array',
        'deliverables' => 'array',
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
            $services = static::query()->active()->with('type')->get()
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

    public function getWhatsappUrlAttribute(): string
    {
        return SiteContact::whatsappUrl($this->whatsapp_message ?: 'Halo GeoMap, saya ingin pesan layanan '.$this->name.'.');
    }
}

<?php

namespace App\Models\Concerns;

use Illuminate\Support\Str;

/**
 * Isi `slug` otomatis dari `name` (kalau kosong) dan jaga tetap unik di tabelnya.
 */
trait HasUniqueSlug
{
    protected static function bootHasUniqueSlug(): void
    {
        static::saving(function ($model) {
            if (filled($model->slug)) {
                return;
            }

            $base = Str::slug($model->name) ?: 'item';
            $slug = $base;
            $i = 2;
            while (static::where('slug', $slug)->whereKeyNot($model->getKey())->exists()) {
                $slug = $base.'-'.$i++;
            }
            $model->slug = $slug;
        });
    }
}

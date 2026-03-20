<?php

namespace App\Enums;

enum TextColor: string
{
    case PrimaryDark = 'text-primary-dark';
    case Accent      = 'text-accent';
    case White       = 'text-white';
    case Black       = 'text-black';
    case Gray700     = 'text-gray-700';
    case Gray500     = 'text-gray-500';

    public function label(): string
    {
        return match ($this) {
            self::PrimaryDark => 'Primary Dark (Coklat Tua)',
            self::Accent      => 'Accent (Kuning/Amber)',
            self::White       => 'Putih',
            self::Black       => 'Hitam',
            self::Gray700     => 'Abu-abu Gelap',
            self::Gray500     => 'Abu-abu',
        };
    }

    public function hex(): string
    {
        return match ($this) {
            self::PrimaryDark => '#2B1E1A',
            self::Accent      => '#E3A12B',
            self::White       => '#FFFFFF',
            self::Black       => '#000000',
            self::Gray700     => '#374151',
            self::Gray500     => '#6B7280',
        };
    }

    /**
     * Returns options array for Filament Select with color swatch preview.
     *
     * @return array<string, string>
     */
    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn (self $case) => [
                $case->value => "<span style='display:inline-flex;align-items:center;gap:8px'>"
                    . "<span style='display:inline-block;width:16px;height:16px;border-radius:50%;background:{$case->hex()};border:1px solid rgba(0,0,0,.15);flex-shrink:0'></span>"
                    . "<span style='color:{$case->hex()};font-weight:600;text-shadow:0 0 3px rgba(0,0,0,.2)'>{$case->label()}</span>"
                    . "</span>",
            ])
            ->toArray();
    }
}

<?php

namespace App\Enums;

enum BgColor: string
{
    case Alt           = 'bg-alt';
    case PrimaryDark   = 'bg-primary-dark';
    case SecondaryBrown = 'bg-secondary-brown';
    case Accent        = 'bg-accent';
    case White         = 'bg-white';
    case Black         = 'bg-black';

    public function label(): string
    {
        return match ($this) {
            self::Alt           => 'Alt (Krem)',
            self::PrimaryDark   => 'Primary Dark (Coklat Tua)',
            self::SecondaryBrown => 'Secondary Brown (Coklat)',
            self::Accent        => 'Accent (Kuning/Amber)',
            self::White         => 'Putih',
            self::Black         => 'Hitam',
        };
    }

    public function hex(): string
    {
        return match ($this) {
            self::Alt           => '#E8DFD6',
            self::PrimaryDark   => '#2B1E1A',
            self::SecondaryBrown => '#4A342E',
            self::Accent        => '#E3A12B',
            self::White         => '#FFFFFF',
            self::Black         => '#000000',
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
                    . "<span style='display:inline-block;width:16px;height:16px;border-radius:3px;background:{$case->hex()};border:1px solid rgba(0,0,0,.15);flex-shrink:0'></span>"
                    . "<span>{$case->label()}</span>"
                    . "</span>",
            ])
            ->toArray();
    }
}

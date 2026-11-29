<?php

namespace App\Support;

use App\Models\SiteSetting;

/**
 * Kontak WhatsApp situs. Nilai dari admin (Landing Page → Kontak) menang;
 * kalau kosong jatuh ke config/site.php (.env WHATSAPP_NUMBER / WHATSAPP_MESSAGE).
 */
class SiteContact
{
    public static function whatsappNumber(): string
    {
        $value = SiteSetting::get('site_contact', [])['whatsapp_number'] ?? null;

        return filled($value) ? (string) $value : (string) config('site.whatsapp_number');
    }

    public static function whatsappMessage(): string
    {
        $value = SiteSetting::get('site_contact', [])['whatsapp_message'] ?? null;

        return filled($value) ? (string) $value : (string) config('site.whatsapp_message');
    }

    public static function whatsappUrl(?string $message = null): string
    {
        $number = preg_replace('/\D+/', '', self::whatsappNumber());

        return 'https://api.whatsapp.com/send?phone='.$number.'&text='.urlencode($message ?? self::whatsappMessage());
    }

    /**
     * Nomor untuk ditampilkan: +6285298972355 → 0852-9897-2355.
     */
    public static function whatsappDisplay(): string
    {
        $digits = preg_replace('/\D+/', '', self::whatsappNumber());
        if (str_starts_with($digits, '62')) {
            $digits = '0'.substr($digits, 2);
        }

        return trim(implode('-', [substr($digits, 0, 4), substr($digits, 4, 4), substr($digits, 8)]), '-');
    }
}

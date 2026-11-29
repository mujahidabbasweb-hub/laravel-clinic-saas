<?php

namespace App\Support;

/** Free click-to-chat links (https://wa.me). No API, no cost, no tokens. */
class WhatsApp
{
    public static function url(?string $phone, string $text): string
    {
        $digits = preg_replace('/\D+/', '', (string) $phone);

        if ($digits !== '') {
            if (str_starts_with($digits, '00')) {
                $digits = substr($digits, 2);
            } elseif (str_starts_with($digits, '0')) {
                $digits = '92'.substr($digits, 1); // default country code: Pakistan
            }
        }

        return 'https://wa.me/'.$digits.'?text='.rawurlencode($text);
    }
}

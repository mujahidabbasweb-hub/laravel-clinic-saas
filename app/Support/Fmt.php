<?php

namespace App\Support;

use Carbon\Carbon;

class Fmt
{
    public static function money($value, int $decimals = 0): string
    {
        return config('clinic.currency').' '.number_format((float) $value, $decimals);
    }

    public static function time(?string $time): string
    {
        return $time ? Carbon::parse($time)->format('h:i A') : '';
    }
}

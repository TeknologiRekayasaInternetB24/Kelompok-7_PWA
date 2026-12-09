<?php

namespace App\Support\Asrama;

use Carbon\Carbon;

class Wib
{
    public const TZ = 'Asia/Jakarta';

    public static function now(): Carbon
    {
        return Carbon::now(self::TZ)->locale('id');
    }

    public static function today(): Carbon
    {
        return self::now()->startOfDay();
    }

    public static function parse(?string $date, ?Carbon $fallback = null): Carbon
    {
        try {
            return $date ? Carbon::createFromFormat('Y-m-d', $date, self::TZ)->startOfDay()->locale('id') : ($fallback ?? self::today());
        } catch (\Throwable) {
            return $fallback ?? self::today();
        }
    }
}

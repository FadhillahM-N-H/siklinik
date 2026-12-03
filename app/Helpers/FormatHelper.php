<?php

namespace App\Helpers;

use Carbon\Carbon;

class FormatHelper
{
    public static function rupiah($angka): string
    {
        return 'Rp' . number_format((float) $angka, 0, ',', '.');
    }

    public static function tanggal($tanggal, string $format = 'd M Y'): string
    {
        if (!$tanggal) return '-';
        Carbon::setLocale('id');
        return Carbon::parse($tanggal)->translatedFormat($format);
    }
}
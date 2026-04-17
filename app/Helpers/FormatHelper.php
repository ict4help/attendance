<?php

namespace App\Helpers;

class FormatHelper
{
    public static function money($value)
    {
        $fmt = new \NumberFormatter(app()->getLocale(), \NumberFormatter::DECIMAL);

        $fmt->setAttribute(\NumberFormatter::FRACTION_DIGITS, 2);

        return $fmt->format($value);
}
}
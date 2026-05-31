<?php

namespace App\Helpers;

class FormatHelper
{
    public static function money($value)
    {
        if ($value === null) {
            return '0.00';
        }

        try {
            $fmt = new \NumberFormatter(app()->getLocale(), \NumberFormatter::DECIMAL);
            $fmt->setAttribute(\NumberFormatter::FRACTION_DIGITS, 0);

            $result = $fmt->format($value);

            // fallback dacă formatter-ul eșuează
            if ($result === false) {
                throw new \Exception();
            }

            return $result;

        } catch (\Throwable $e) {
            // fallback manual (SAFE pentru PDF)
            $locale = app()->getLocale();

            if ($locale === 'ro') {
                return number_format((float)$value, 2, ',', '.');
            }

            return number_format((float)$value, 2, '.', ',');
        }
    }
}
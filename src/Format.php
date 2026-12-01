<?php

namespace BradTipper\DashboardFramework;

/** How card values are shown. */
final class Format
{
    /**
     * Whole numbers get thousands separators, decimals two places, and a missing
     * value a dash. Strings are shown as they are, so format money, percentages
     * and dates before returning them.
     */
    public static function value(int|float|string|null $value): string
    {
        if ($value === null || $value === '') {
            return '—';
        }
        if (is_int($value)) {
            return number_format($value);
        }
        if (is_float($value)) {
            return number_format($value, 2);
        }
        return $value;
    }
}

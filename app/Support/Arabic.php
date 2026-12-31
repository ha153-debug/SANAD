<?php

namespace App\Support;

/**
 * Small helpers for Arabic text: search matching, digits and counted nouns.
 */
class Arabic
{
    /** Letters that people type interchangeably => the form used for comparison. */
    private const LETTERS = ['أ' => 'ا', 'إ' => 'ا', 'آ' => 'ا', 'ٱ' => 'ا', 'ى' => 'ي', 'ة' => 'ه', 'ـ' => ''];

    public static function fold(string $text): string
    {
        return strtr(mb_strtolower($text), self::LETTERS);
    }

    /** SQL expression that folds a column the same way as fold(). $column must never come from user input. */
    public static function foldColumn(string $column): string
    {
        foreach (self::LETTERS as $from => $to) {
            $column = "REPLACE($column, '$from', '$to')";
        }

        return "LOWER($column)";
    }

    /** LIKE pattern for a folded term, with % and _ treated as ordinary characters (ESCAPE '!'). */
    public static function pattern(string $term): string
    {
        return '%'.strtr(self::fold($term), ['!' => '!!', '%' => '!%', '_' => '!_']).'%';
    }

    /** Arabic-Indic and Persian digits => 0-9. */
    public static function digits(mixed $value): mixed
    {
        return is_string($value) ? strtr($value, array_combine(
            preg_split('//u', '٠١٢٣٤٥٦٧٨٩۰۱۲۳۴۵۶۷۸۹', -1, PREG_SPLIT_NO_EMPTY),
            array_merge(range('0', '9'), range('0', '9'))
        )) : $value;
    }

    public static function years(int $age): string
    {
        return match (true) {
            $age < 1 => 'أقل من سنة',
            $age === 1 => 'سنة واحدة',
            $age === 2 => 'سنتان',
            $age <= 10 => $age.' سنوات',
            default => $age.' سنة',
        };
    }
}

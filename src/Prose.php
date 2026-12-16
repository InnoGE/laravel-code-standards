<?php

declare(strict_types=1);

namespace InnoGE\CodeStandards;

final class Prose
{
    private const string ABBREVIATION = '/\b(e\.g|i\.e|etc|vs|incl|approx|no|nr|z\.\s?b|d\.\s?h|ca|bzw|ggf|inkl|abs|art)\.\s/iu';

    public static function sentences(string $comment): int
    {
        $text = self::text($comment);

        if ($text === '' || self::isCommentedOutCode($text)) {
            return 0;
        }

        $text = (string) preg_replace(self::ABBREVIATION, '$1 ', $text);

        return count((array) preg_split('/[.!?]["\')`]*\s+(?=[\p{Lu}`"\'(\[])|\n\s*\n/u', $text, flags: PREG_SPLIT_NO_EMPTY));
    }

    private static function text(string $comment): string
    {
        $lines = preg_replace('/^\s*(\/\*\*?|\*\/|\*|\/\/|#)\s?|\s*\*\/\s*$/m', '', $comment);
        [$prose] = (array) preg_split('/^\s*@/m', (string) $lines, 2);

        return trim((string) $prose);
    }

    private static function isCommentedOutCode(string $text): bool
    {
        return preg_match('/[;{}]\s*$/m', $text) === 1 && preg_match('/[$>(=]/', $text) === 1;
    }
}

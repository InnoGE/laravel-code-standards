<?php

declare(strict_types=1);

namespace InnoGE\CodeStandards;

final class NativeFunctions
{
    /** Same argument order as the `Str` method, so Rector can rewrite the call. */
    public const array STRING = [
        'lcfirst' => 'lcfirst',
        'ltrim' => 'ltrim',
        'rtrim' => 'rtrim',
        'str_contains' => 'contains',
        'str_ends_with' => 'endsWith',
        'str_repeat' => 'repeat',
        'str_replace' => 'replace',
        'str_starts_with' => 'startsWith',
        'str_word_count' => 'wordCount',
        'strlen' => 'length',
        'strpos' => 'position',
        'strrev' => 'reverse',
        'strtolower' => 'lower',
        'strtoupper' => 'upper',
        'substr' => 'substr',
        'substr_count' => 'substrCount',
        'trim' => 'trim',
        'ucfirst' => 'ucfirst',
        'ucwords' => 'ucwords',
    ];

    public const array COLLECTION = [
        'array_chunk' => 'chunk',
        'array_column' => 'pluck',
        'array_combine' => 'combine',
        'array_diff' => 'diff',
        'array_filter' => 'filter',
        'array_flip' => 'flip',
        'array_intersect' => 'intersect',
        'array_keys' => 'keys',
        'array_map' => 'map',
        'array_merge' => 'merge',
        'array_reduce' => 'reduce',
        'array_slice' => 'slice',
        'array_sum' => 'sum',
        'array_unique' => 'unique',
        'array_values' => 'values',
        'in_array' => 'contains',
        'uasort' => 'sortBy',
        'uksort' => 'sortKeysUsing',
        'usort' => 'sortBy',
    ];
}

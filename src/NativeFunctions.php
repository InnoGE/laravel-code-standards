<?php

declare(strict_types=1);

namespace InnoGE\CodeStandards;

use PhpParser\Node\Arg;
use PhpParser\Node\Expr\ConstFetch;
use PhpParser\Node\Expr\FuncCall;
use PhpParser\Node\Name;

final class NativeFunctions
{
    public const array STRING = [
        'lcfirst' => 'lcfirst',
        'ltrim' => 'ltrim',
        'rtrim' => 'rtrim',
        'str_contains' => 'contains',
        'str_ends_with' => 'endsWith',
        'str_pad' => 'padRight',
        'str_repeat' => 'repeat',
        'str_replace' => 'replace',
        'str_starts_with' => 'startsWith',
        'strlen' => 'length',
        'strpos' => 'position',
        'strrev' => 'reverse',
        'strtolower' => 'lower',
        'strtoupper' => 'upper',
        'substr' => 'substr',
        'substr_count' => 'substrCount',
        'trim' => 'trim',
        'ucfirst' => 'ucfirst',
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

    public static function strMethodFor(FuncCall $call): ?string
    {
        $function = $call->name instanceof Name ? $call->name->toLowerString() : '';
        $countsReplacements = $function === 'str_replace' && count($call->args) > 3;

        if ($function === 'str_pad') {
            return self::padMethodFor($call);
        }

        return $countsReplacements ? null : self::STRING[$function] ?? null;
    }

    private static function padMethodFor(FuncCall $call): string
    {
        foreach ($call->args as $argument) {
            $constant = $argument instanceof Arg && $argument->value instanceof ConstFetch ? $argument->value->name->toString() : '';

            if ($constant === 'STR_PAD_LEFT') {
                return 'padLeft';
            }

            if ($constant === 'STR_PAD_BOTH') {
                return 'padBoth';
            }
        }

        return self::STRING['str_pad'];
    }
}

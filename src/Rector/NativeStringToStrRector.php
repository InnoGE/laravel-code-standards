<?php

declare(strict_types=1);

namespace InnoGE\CodeStandards\Rector;

use InnoGE\CodeStandards\NativeFunctions;
use PhpParser\Node;
use PhpParser\Node\Arg;
use PhpParser\Node\Expr\FuncCall;
use PhpParser\Node\Expr\StaticCall;
use PhpParser\Node\Name\FullyQualified;
use PhpParser\Node\Scalar\String_;
use Rector\Rector\AbstractRector;

final class NativeStringToStrRector extends AbstractRector
{
    private const array METHODS_COUNTING_CHARACTERS_INSTEAD_OF_BYTES = ['length', 'padBoth', 'padLeft', 'padRight', 'position', 'reverse', 'substr', 'substrCount'];

    private const array METHODS_REJECTING_AN_EMPTY_NEEDLE = ['contains', 'endsWith', 'startsWith'];

    public function getNodeTypes(): array
    {
        return [FuncCall::class];
    }

    public function refactor(Node $node): ?Node
    {
        if (! $node instanceof FuncCall) {
            return null;
        }

        $method = NativeFunctions::strMethodFor($node);

        if ($method === null || ! $this->behavesTheSame($method, $node->args)) {
            return null;
        }

        return new StaticCall(new FullyQualified('Illuminate\Support\Str'), $method, $node->args);
    }

    /** @param  array<Node>  $arguments */
    private function behavesTheSame(string $method, array $arguments): bool
    {
        if (in_array($method, self::METHODS_COUNTING_CHARACTERS_INSTEAD_OF_BYTES, true)) {
            return false;
        }

        foreach ($arguments as $argument) {
            if ($argument instanceof Arg && $argument->name !== null) {
                return false;
            }
        }

        return ! in_array($method, self::METHODS_REJECTING_AN_EMPTY_NEEDLE, true) || $this->isNonEmptyString($arguments[1] ?? null);
    }

    private function isNonEmptyString(?Node $argument): bool
    {
        return $argument instanceof Arg && $argument->value instanceof String_ && $argument->value->value !== '';
    }
}

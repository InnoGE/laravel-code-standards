<?php

declare(strict_types=1);

namespace InnoGE\CodeStandards\Rector;

use InnoGE\CodeStandards\NativeFunctions;
use PhpParser\Node;
use PhpParser\Node\Expr\FuncCall;
use PhpParser\Node\Expr\StaticCall;
use PhpParser\Node\Name;
use PhpParser\Node\Name\FullyQualified;
use Rector\Rector\AbstractRector;

final class NativeStringToStrRector extends AbstractRector
{
    public function getNodeTypes(): array
    {
        return [FuncCall::class];
    }

    public function refactor(Node $node): ?Node
    {
        if (! $node instanceof FuncCall || ! $node->name instanceof Name) {
            return null;
        }

        $method = NativeFunctions::STRING[$node->name->toLowerString()] ?? null;

        if ($method === null || $this->hasNamedArguments($node)) {
            return null;
        }

        return new StaticCall(new FullyQualified('Illuminate\Support\Str'), $method, $node->args);
    }

    private function hasNamedArguments(FuncCall $node): bool
    {
        foreach ($node->args as $argument) {
            if ($argument instanceof Node\Arg && $argument->name !== null) {
                return true;
            }
        }

        return false;
    }
}

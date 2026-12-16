<?php

declare(strict_types=1);

namespace InnoGE\CodeStandards\Rules;

use InnoGE\CodeStandards\NativeFunctions;
use PhpParser\Node;
use PhpParser\Node\Expr\Array_;
use PhpParser\Node\Expr\FuncCall;
use PhpParser\Node\Name;
use PHPStan\Analyser\Scope;
use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleErrorBuilder;

/** @implements Rule<FuncCall> */
final class NativeFunctionRule implements Rule
{
    public function getNodeType(): string
    {
        return FuncCall::class;
    }

    public function processNode(Node $node, Scope $scope): array
    {
        if (! $node->name instanceof Name) {
            return [];
        }

        $function = $node->name->toLowerString();

        if (isset(NativeFunctions::STRING[$function])) {
            return [RuleErrorBuilder::message('Use Str::'.NativeFunctions::STRING[$function]."() instead of {$function}().")
                ->identifier('innoge.nativeString')
                ->build()];
        }

        if (! isset(NativeFunctions::COLLECTION[$function]) || $this->checksLiteralList($function, $node)) {
            return [];
        }

        return [RuleErrorBuilder::message('Use the Collection method '.NativeFunctions::COLLECTION[$function]."() instead of {$function}().")
            ->identifier('innoge.nativeArray')
            ->build()];
    }

    private function checksLiteralList(string $function, FuncCall $node): bool
    {
        return $function === 'in_array'
            && ! $node->isFirstClassCallable()
            && ($node->getArgs()[1] ?? null)?->value instanceof Array_;
    }
}

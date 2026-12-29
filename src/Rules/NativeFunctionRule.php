<?php

declare(strict_types=1);

namespace InnoGE\CodeStandards\Rules;

use InnoGE\CodeStandards\EnumCaseChecks;
use InnoGE\CodeStandards\NativeFunctions;
use PhpParser\Node;
use PhpParser\Node\Arg;
use PhpParser\Node\Expr\Array_;
use PhpParser\Node\Expr\FuncCall;
use PhpParser\Node\Name;
use PhpParser\Node\Stmt\Enum_;
use PhpParser\NodeFinder;
use PHPStan\Analyser\Scope;
use PHPStan\Node\FileNode;
use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleErrorBuilder;

/** @implements Rule<FileNode> */
final class NativeFunctionRule implements Rule
{
    public function __construct(private bool $preferHelpers = false) {}

    public function getNodeType(): string
    {
        return FileNode::class;
    }

    public function processNode(Node $node, Scope $scope): array
    {
        $finder = new NodeFinder;
        $errors = [];
        $enumChecks = [];

        foreach ($finder->findInstanceOf($node->getNodes(), Enum_::class) as $enum) {
            array_push($enumChecks, ...array_filter(EnumCaseChecks::findInEnum($enum, FuncCall::class), EnumCaseChecks::isInArrayOnThis(...)));
        }

        foreach ($finder->findInstanceOf($node->getNodes(), FuncCall::class) as $call) {
            $function = $call->name instanceof Name ? $call->name->toLowerString() : '';
            $strMethod = NativeFunctions::strMethodFor($call);
            $collectionMethod = $this->checksLiteralList($function, $call) || in_array($call, $enumChecks, true) ? null : NativeFunctions::COLLECTION[$function] ?? null;

            if ($strMethod !== null) {
                $suggestion = $this->preferHelpers ? "str()->{$strMethod}()" : "Str::{$strMethod}()";
                $errors[] = RuleErrorBuilder::message("InnoGE: Use {$suggestion} instead of {$function}().")
                    ->identifier('innoge.nativeString')
                    ->line($call->getStartLine())
                    ->build();
            }

            if ($collectionMethod !== null) {
                $errors[] = RuleErrorBuilder::message("InnoGE: Use the Collection method {$collectionMethod}() instead of {$function}().")
                    ->identifier('innoge.nativeArray')
                    ->line($call->getStartLine())
                    ->build();
            }
        }

        return $errors;
    }

    private function checksLiteralList(string $function, FuncCall $call): bool
    {
        $list = $call->args[1] ?? null;

        return $function === 'in_array' && $list instanceof Arg && $list->value instanceof Array_;
    }
}

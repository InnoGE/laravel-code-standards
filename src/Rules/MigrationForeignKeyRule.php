<?php

declare(strict_types=1);

namespace InnoGE\CodeStandards\Rules;

use PhpParser\Node;
use PhpParser\Node\Expr\MethodCall;
use PhpParser\Node\Identifier;
use PHPStan\Analyser\Scope;
use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleErrorBuilder;

/** @implements Rule<MethodCall> */
final class MigrationForeignKeyRule implements Rule
{
    public function getNodeType(): string
    {
        return MethodCall::class;
    }

    public function processNode(Node $node, Scope $scope): array
    {
        if (! $node->name instanceof Identifier
            || ! in_array($node->name->toLowerString(), ['constrained', 'references'], true)
            || ! $scope->getClassReflection()?->is('Illuminate\Database\Migrations\Migration')) {
            return [];
        }

        return [RuleErrorBuilder::message('InnoGE: No database foreign keys or cascades: use foreignIdFor() without constrained().')
            ->identifier('innoge.migrationForeignKey')
            ->line($node->name->getStartLine())
            ->build()];
    }
}

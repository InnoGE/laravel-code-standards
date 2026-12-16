<?php

declare(strict_types=1);

namespace InnoGE\CodeStandards\Rules;

use PhpParser\Node;
use PhpParser\Node\Stmt\ClassMethod;
use PHPStan\Analyser\Scope;
use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleErrorBuilder;

/** @implements Rule<ClassMethod> */
final class MigrationDownRule implements Rule
{
    public function getNodeType(): string
    {
        return ClassMethod::class;
    }

    public function processNode(Node $node, Scope $scope): array
    {
        if ($node->name->toLowerString() !== 'down' || ! $scope->getClassReflection()?->is('Illuminate\Database\Migrations\Migration')) {
            return [];
        }

        return [RuleErrorBuilder::message('InnoGE: Migrations have no down() method, we only deploy forward.')
            ->identifier('innoge.migrationDown')
            ->build()];
    }
}

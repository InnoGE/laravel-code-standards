<?php

declare(strict_types=1);

namespace InnoGE\CodeStandards\Rules;

use PhpParser\Node;
use PhpParser\Node\Expr\MethodCall;
use PhpParser\Node\Identifier;
use PhpParser\Node\Stmt\Class_;
use PhpParser\NodeFinder;
use PHPStan\Analyser\Scope;
use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleErrorBuilder;

/** @implements Rule<Class_> */
final class MigrationRule implements Rule
{
    private const array FOREIGN_KEY_METHODS = ['constrained', 'cascadeondelete', 'references'];

    public function getNodeType(): string
    {
        return Class_::class;
    }

    public function processNode(Node $node, Scope $scope): array
    {
        if ($node->extends?->toString() !== 'Illuminate\Database\Migrations\Migration') {
            return [];
        }

        $errors = [];
        $down = $node->getMethod('down');

        if ($down !== null) {
            $errors[] = RuleErrorBuilder::message('Migrations have no down() method, we only deploy forward.')
                ->identifier('innoge.migrationDown')
                ->line($down->getStartLine())
                ->build();
        }

        $foreignKey = (new NodeFinder)->findFirst($node->getMethod('up')->stmts ?? [], fn (Node $call): bool => $call instanceof MethodCall
            && $call->name instanceof Identifier
            && in_array($call->name->toLowerString(), self::FOREIGN_KEY_METHODS, true));

        if ($foreignKey !== null) {
            $errors[] = RuleErrorBuilder::message('No database foreign keys or cascades: use foreignIdFor() without constrained().')
                ->identifier('innoge.migrationForeignKey')
                ->line($foreignKey->getStartLine())
                ->build();
        }

        return $errors;
    }
}

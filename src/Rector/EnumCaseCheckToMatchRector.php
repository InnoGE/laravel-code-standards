<?php

declare(strict_types=1);

namespace InnoGE\CodeStandards\Rector;

use InnoGE\CodeStandards\EnumCaseChecks;
use PhpParser\Node;
use PhpParser\Node\Expr;
use PhpParser\Node\Expr\BooleanNot;
use PhpParser\Node\Expr\ClassConstFetch;
use PhpParser\Node\Expr\ConstFetch;
use PhpParser\Node\Expr\Match_;
use PhpParser\Node\Expr\Variable;
use PhpParser\Node\Identifier;
use PhpParser\Node\MatchArm;
use PhpParser\Node\Name;
use PhpParser\Node\Stmt\Enum_;
use PhpParser\Node\Stmt\EnumCase;
use PhpParser\Node\Stmt\Return_;
use Rector\Rector\AbstractRector;

final class EnumCaseCheckToMatchRector extends AbstractRector
{
    public function getNodeTypes(): array
    {
        return [Enum_::class];
    }

    public function refactor(Node $node): ?Node
    {
        if (! $node instanceof Enum_) {
            return null;
        }

        $cases = [];

        foreach ($node->stmts as $stmt) {
            if ($stmt instanceof EnumCase) {
                $cases[] = $stmt->name->toString();
            }
        }

        $changed = false;

        foreach (EnumCaseChecks::findInEnum($node, Return_::class) as $return) {
            $check = $return->expr instanceof BooleanNot ? $return->expr->expr : $return->expr;
            $negated = $check !== $return->expr;
            $listed = $check === null ? null : $this->listedCases($check, $cases);

            if ($listed === null) {
                continue;
            }

            $rest = array_values(array_diff($cases, $listed));
            $return->expr = new Match_(new Variable('this'), [
                $this->arm($listed, ! $negated),
                ...($rest === [] ? [] : [$this->arm($rest, $negated)]),
            ]);
            $changed = true;
        }

        return $changed ? $node : null;
    }

    /**
     * @param  list<string>  $cases
     * @return list<string>|null
     */
    private function listedCases(Expr $check, array $cases): ?array
    {
        $values = EnumCaseChecks::listedValues($check);
        $listed = [];

        if ($values === null) {
            return null;
        }

        foreach ($values as $value) {
            $isSelf = $value instanceof ClassConstFetch && $value->class instanceof Name && $value->class->toLowerString() === 'self';
            $case = $isSelf && $value->name instanceof Identifier ? $value->name->toString() : null;

            if ($case === null || ! in_array($case, $cases, true)) {
                return null;
            }

            $listed[] = $case;
        }

        return $listed === [] ? null : array_values(array_unique($listed));
    }

    /** @param  list<string>  $cases */
    private function arm(array $cases, bool $result): MatchArm
    {
        return new MatchArm(
            array_map(fn (string $case): ClassConstFetch => new ClassConstFetch(new Name('self'), $case), $cases),
            new ConstFetch(new Name($result ? 'true' : 'false')),
        );
    }
}

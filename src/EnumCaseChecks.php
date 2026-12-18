<?php

declare(strict_types=1);

namespace InnoGE\CodeStandards;

use PhpParser\Node;
use PhpParser\Node\Expr;
use PhpParser\Node\Expr\Array_;
use PhpParser\Node\Expr\BinaryOp\BooleanOr;
use PhpParser\Node\Expr\BinaryOp\Equal;
use PhpParser\Node\Expr\BinaryOp\Identical;
use PhpParser\Node\Expr\ClassConstFetch;
use PhpParser\Node\Expr\ConstFetch;
use PhpParser\Node\Expr\FuncCall;
use PhpParser\Node\Expr\Variable;
use PhpParser\Node\Name;
use PhpParser\Node\Stmt\Class_;
use PhpParser\Node\Stmt\Enum_;
use PhpParser\NodeFinder;

final class EnumCaseChecks
{
    /**
     * @template T of Node
     *
     * @param  class-string<T>  $class
     * @return list<T>
     */
    public static function findInEnum(Enum_ $enum, string $class): array
    {
        $finder = new NodeFinder;
        $inAnonymousClasses = $finder->findInstanceOf($finder->findInstanceOf($enum->stmts, Class_::class), $class);

        return array_values(array_filter($finder->findInstanceOf($enum->stmts, $class), fn (Node $node): bool => ! in_array($node, $inAnonymousClasses, true)));
    }

    /** @phpstan-assert-if-true FuncCall $node */
    public static function isInArrayOnThis(Node $node): bool
    {
        return $node instanceof FuncCall
            && $node->name instanceof Name
            && $node->name->toLowerString() === 'in_array'
            && self::isThis(self::argument($node, 0));
    }

    /** @return list<Expr> */
    public static function operands(Expr $node): array
    {
        return $node instanceof BooleanOr ? [...self::operands($node->left), ...self::operands($node->right)] : [$node];
    }

    public static function comparedConstant(Expr $node): ?ClassConstFetch
    {
        if (! $node instanceof Identical && ! $node instanceof Equal) {
            return null;
        }

        $constant = self::isThis($node->left) ? $node->right : (self::isThis($node->right) ? $node->left : null);

        return $constant instanceof ClassConstFetch ? $constant : null;
    }

    /** @return list<Expr>|null */
    public static function listedValues(Expr $check): ?array
    {
        if ($check instanceof BooleanOr) {
            $constants = array_map(self::comparedConstant(...), self::operands($check));

            return in_array(null, $constants, true) ? null : $constants;
        }

        if (! self::isInArrayOnThis($check)) {
            return null;
        }

        $list = self::argument($check, 1);
        $strict = self::argument($check, 2);

        if (! $list instanceof Array_ || ($strict !== null && ! $strict instanceof ConstFetch)) {
            return null;
        }

        $values = [];

        foreach ($list->items as $item) {
            if ($item->unpack) {
                return null;
            }

            $values[] = $item->value;
        }

        return $values;
    }

    private static function argument(FuncCall $call, int $position): ?Expr
    {
        return $call->getArgs()[$position]->value ?? null;
    }

    private static function isThis(?Expr $expr): bool
    {
        return $expr instanceof Variable && $expr->name === 'this';
    }
}

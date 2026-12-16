<?php

declare(strict_types=1);

namespace InnoGE\CodeStandards\Rules;

use PhpParser\Node;
use PhpParser\Node\Expr\MethodCall;
use PhpParser\Node\Expr\Variable;
use PhpParser\Node\Identifier;
use PhpParser\Node\Scalar\String_;
use PHPStan\Analyser\Scope;
use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleErrorBuilder;
use PHPStan\Type\ObjectType;

/** @implements Rule<MethodCall> */
final class ModelGetAttributeRule implements Rule
{
    public function getNodeType(): string
    {
        return MethodCall::class;
    }

    public function processNode(Node $node, Scope $scope): array
    {
        if (! $node->name instanceof Identifier || $node->name->toLowerString() !== 'getattribute' || $node->isFirstClassCallable()) {
            return [];
        }

        $attribute = ($node->getArgs()[0] ?? null)?->value;
        $isSharedTrait = $scope->isInTrait() && $node->var instanceof Variable && $node->var->name === 'this';

        if (! $attribute instanceof String_ || $isSharedTrait) {
            return [];
        }

        $model = new ObjectType('Illuminate\Database\Eloquent\Model');

        if (! $model->isSuperTypeOf($scope->getType($node->var))->yes() || $model->getClassReflection()?->hasNativeProperty($attribute->value)) {
            return [];
        }

        return [RuleErrorBuilder::message("InnoGE: Read the attribute as a property (->{$attribute->value}) instead of getAttribute().")
            ->identifier('innoge.getAttribute')
            ->build()];
    }
}

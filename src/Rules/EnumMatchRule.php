<?php

declare(strict_types=1);

namespace InnoGE\CodeStandards\Rules;

use InnoGE\CodeStandards\EnumCaseChecks;
use PhpParser\Node;
use PhpParser\Node\Expr\BinaryOp\BooleanOr;
use PhpParser\Node\Expr\FuncCall;
use PhpParser\Node\Stmt\Enum_;
use PHPStan\Analyser\Scope;
use PHPStan\Node\InClassNode;
use PHPStan\Rules\IdentifierRuleError;
use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleErrorBuilder;

/** @implements Rule<InClassNode> */
final class EnumMatchRule implements Rule
{
    public function getNodeType(): string
    {
        return InClassNode::class;
    }

    public function processNode(Node $node, Scope $scope): array
    {
        $enum = $node->getOriginalNode();

        if (! $enum instanceof Enum_) {
            return [];
        }

        $errors = [];
        $chains = EnumCaseChecks::findInEnum($enum, BooleanOr::class);
        $innerChains = [];

        foreach (array_filter(EnumCaseChecks::findInEnum($enum, FuncCall::class), EnumCaseChecks::isInArrayOnThis(...)) as $call) {
            $errors[] = $this->error('in_array($this, …)', $call);
        }

        foreach ($chains as $chain) {
            array_push($innerChains, $chain->left, $chain->right);
        }

        foreach ($chains as $chain) {
            $comparisons = array_filter(array_map(EnumCaseChecks::comparedConstant(...), EnumCaseChecks::operands($chain)));

            if (count($comparisons) >= 2 && ! in_array($chain, $innerChains, true)) {
                $errors[] = $this->error('comparing $this to several cases', $chain);
            }
        }

        return $errors;
    }

    private function error(string $instead, Node $check): IdentifierRuleError
    {
        return RuleErrorBuilder::message("InnoGE: Decide per case with an exhaustive match (\$this) instead of {$instead}.")
            ->identifier('innoge.enumMatch')
            ->line($check->getStartLine())
            ->build();
    }
}

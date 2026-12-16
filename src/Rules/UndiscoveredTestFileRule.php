<?php

declare(strict_types=1);

namespace InnoGE\CodeStandards\Rules;

use PhpParser\Node;
use PhpParser\Node\Expr\FuncCall;
use PhpParser\Node\Name;
use PhpParser\NodeFinder;
use PHPStan\Analyser\Scope;
use PHPStan\Node\FileNode;
use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleErrorBuilder;

/** @implements Rule<FileNode> */
final class UndiscoveredTestFileRule implements Rule
{
    private const array TEST_FUNCTIONS = ['test', 'it', 'arch', 'describe'];

    public function getNodeType(): string
    {
        return FileNode::class;
    }

    public function processNode(Node $node, Scope $scope): array
    {
        if (! str_contains($scope->getFile(), '/tests/') || str_ends_with($scope->getFile(), 'Test.php')) {
            return [];
        }

        $test = (new NodeFinder)->findFirst($node->getNodes(), fn (Node $call): bool => $call instanceof FuncCall
            && $call->name instanceof Name
            && in_array($call->name->toLowerString(), self::TEST_FUNCTIONS, true)
            && $call->getArgs() !== []);

        if ($test === null) {
            return [];
        }

        return [RuleErrorBuilder::message('These tests never run: PHPUnit only discovers files ending in Test.php. Rename '.basename($scope->getFile()).'.')
            ->identifier('innoge.undiscoveredTestFile')
            ->line($test->getStartLine())
            ->build()];
    }
}

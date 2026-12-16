<?php

declare(strict_types=1);

namespace InnoGE\CodeStandards\Rules;

use PhpParser\Node;
use PhpParser\Node\Expr\FuncCall;
use PhpParser\Node\Name;
use PhpParser\Node\Stmt\Class_;
use PhpParser\Node\Stmt\ClassMethod;
use PhpParser\Node\Stmt\Function_;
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

        $test = (new NodeFinder)->findFirst(
            array_filter($node->getNodes(), fn (Node $statement): bool => ! $statement instanceof Function_),
            fn (Node $candidate): bool => $this->isPestTest($candidate) || $this->isPhpUnitTest($candidate),
        );

        if ($test === null) {
            return [];
        }

        return [RuleErrorBuilder::message('InnoGE: These tests never run: PHPUnit only discovers files ending in Test.php. Rename '.basename($scope->getFile()).'.')
            ->identifier('innoge.undiscoveredTestFile')
            ->line($test->getStartLine())
            ->build()];
    }

    private function isPestTest(Node $node): bool
    {
        return $node instanceof FuncCall
            && $node->name instanceof Name
            && in_array($node->name->toLowerString(), self::TEST_FUNCTIONS, true)
            && ($node->args !== [] || $node->name->toLowerString() === 'arch');
    }

    private function isPhpUnitTest(Node $node): bool
    {
        return $node instanceof Class_
            && $node->extends !== null
            && ! $node->isAbstract()
            && array_filter($node->getMethods(), fn (ClassMethod $method): bool => str_starts_with($method->name->toLowerString(), 'test')) !== [];
    }
}

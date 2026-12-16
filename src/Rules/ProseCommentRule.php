<?php

declare(strict_types=1);

namespace InnoGE\CodeStandards\Rules;

use InnoGE\CodeStandards\Prose;
use PhpParser\Comment;
use PhpParser\Comment\Doc;
use PhpParser\Node;
use PhpParser\NodeFinder;
use PHPStan\Analyser\Scope;
use PHPStan\Node\FileNode;
use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleErrorBuilder;

/** @implements Rule<FileNode> */
final class ProseCommentRule implements Rule
{
    public function getNodeType(): string
    {
        return FileNode::class;
    }

    public function processNode(Node $node, Scope $scope): array
    {
        $errors = [];

        foreach ($this->commentBlocks($node) as $line => $text) {
            $sentences = Prose::sentences($text);

            if ($sentences > 1) {
                $errors[] = RuleErrorBuilder::message("Comment has {$sentences} sentences. Keep one sentence for a constraint the code cannot express, or remove it.")
                    ->identifier('innoge.proseComment')
                    ->line($line)
                    ->build();
            }
        }

        return $errors;
    }

    /** @return array<int, string> */
    private function commentBlocks(FileNode $file): array
    {
        $comments = [];

        foreach ((new NodeFinder)->find($file->getNodes(), fn (Node $node): bool => $node->getComments() !== []) as $node) {
            foreach ($node->getComments() as $comment) {
                $comments[$comment->getStartFilePos()] = $comment;
            }
        }

        ksort($comments);

        $blocks = [];
        $start = $end = -2;

        foreach ($comments as $comment) {
            $continues = $this->isLineComment($comment) && $comment->getStartLine() === $end + 1 && isset($blocks[$start]);
            $start = $continues ? $start : $comment->getStartLine();
            $blocks[$start] = ($continues ? $blocks[$start]."\n" : '').$comment->getText();
            $end = $this->isLineComment($comment) ? $comment->getEndLine() : -2;
        }

        return $blocks;
    }

    private function isLineComment(Comment $comment): bool
    {
        return ! $comment instanceof Doc && ! str_starts_with($comment->getText(), '/*');
    }
}

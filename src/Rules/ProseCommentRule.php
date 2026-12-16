<?php

declare(strict_types=1);

namespace InnoGE\CodeStandards\Rules;

use PhpParser\Node;
use PHPStan\Analyser\Scope;
use PHPStan\Node\FileNode;
use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleErrorBuilder;
use PhpToken;

/** @implements Rule<FileNode> */
final class ProseCommentRule implements Rule
{
    private const string ABBREVIATION = '/\b(e\.g|i\.e|etc|vs|incl|approx|no|nr|dr|prof|st|max|min|z\.\s?b|d\.\s?h|u\.\s?a|ca|bzw|ggf|inkl|zzgl|gem|vgl|evtl|usw|bspw|abs|art)\.\s/iu';

    public function getNodeType(): string
    {
        return FileNode::class;
    }

    public function processNode(Node $node, Scope $scope): array
    {
        $errors = [];

        foreach ($this->commentBlocks($scope->getFile()) as $line => $comment) {
            if ($this->hasSeveralSentences($comment)) {
                $errors[] = RuleErrorBuilder::message('InnoGE: Comment has more than one sentence. Keep one for a constraint the code cannot express, or remove it.')
                    ->identifier('innoge.proseComment')
                    ->line($line)
                    ->build();
            }
        }

        return $errors;
    }

    /** @return array<int, string> */
    private function commentBlocks(string $file): array
    {
        $blocks = [];
        $start = $codeLine = $commentLine = -1;

        foreach (PhpToken::tokenize((string) file_get_contents($file)) as $token) {
            if ($token->is(T_WHITESPACE)) {
                continue;
            }

            if (! $token->is([T_COMMENT, T_DOC_COMMENT])) {
                $codeLine = $token->line + substr_count(rtrim($token->text), "\n");

                continue;
            }

            $isOwnLine = $token->line !== $codeLine && ! str_starts_with($token->text, '/*');
            $start = $isOwnLine && $token->line === $commentLine + 1 ? $start : $token->line;
            $commentLine = $isOwnLine ? $token->line : -1;
            $blocks[$start] = ($blocks[$start] ?? '')."\n".$token->text;
        }

        return $blocks;
    }

    private function hasSeveralSentences(string $comment): bool
    {
        $lines = preg_replace('/^\h*(\/\*\*?|\*\/|\*|\/\/|#)\h?|\h*\*\/\h*$/m', '', $comment);
        [$prose] = (array) preg_split('/^\h*@/m', (string) $lines, 2);
        $prose = (string) preg_replace(self::ABBREVIATION, '$1 ', trim((string) $prose));

        return count((array) preg_split('/(?<!\d)[.!?]["\')`]*\s+(?=[\p{Lu}`"\'(\[$])|\n\s*\n/u', $prose, flags: PREG_SPLIT_NO_EMPTY)) > 1;
    }
}

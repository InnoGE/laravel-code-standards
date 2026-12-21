<?php

declare(strict_types=1);

namespace InnoGE\CodeStandards\Tests;

use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use InnoGE\CodeStandards\NativeFunctions;
use PhpParser\Node\Arg;
use PhpParser\Node\Expr\ConstFetch;
use PhpParser\Node\Expr\FuncCall;
use PhpParser\Node\Name;
use PHPUnit\Framework\TestCase;

final class RulesTest extends TestCase
{
    public function test_the_rules_report_the_expected_lines(): void
    {
        $root = dirname(__DIR__);
        shell_exec("{$root}/vendor/bin/phpstan clear-result-cache -c {$root}/tests/Fixtures/phpstan.neon");
        $result = json_decode((string) shell_exec("{$root}/vendor/bin/phpstan analyse -c {$root}/tests/Fixtures/phpstan.neon --no-progress --error-format=json"), true);

        $this->assertSame([], $result['errors']);

        $reported = [];

        foreach ($result['files'] as $file => ['messages' => $messages]) {
            foreach ($messages as $message) {
                $reported[] = str_replace("{$root}/tests/Fixtures/", '', $file).":{$message['line']} {$message['identifier']}";
            }
        }

        $this->assertEqualsCanonicalizing([
            'NativeFunctions.php:3 innoge.nativeString',
            'NativeFunctions.php:4 innoge.nativeString',
            'NativeFunctions.php:6 innoge.nativeArray',
            'NativeFunctions.php:8 innoge.nativeArray',
            'NativeFunctions.php:10 innoge.nativeString',
            'NativeFunctions.php:11 innoge.nativeString',
            'NativeFunctions.php:12 innoge.nativeString',
            'GetAttribute.php:32 innoge.getAttribute',
            'Prose.php:3 innoge.proseComment',
            'Prose.php:18 innoge.proseComment',
            'Prose.php:32 innoge.proseComment',
            'Prose.php:40 innoge.proseComment',
            'ProseAtTheTop.php:2 innoge.proseComment',
            'tests/ArchitectureTests.php:3 innoge.undiscoveredTestFile',
            'tests/OrderTests.php:5 innoge.undiscoveredTestFile',
            'tests/PresetTests.php:3 innoge.undiscoveredTestFile',
            'migration.php:13 innoge.migrationForeignKey',
            'migration.php:20 innoge.migrationForeignKey',
            'migration.php:23 innoge.migrationDown',
            'EnumMatch.php:11 innoge.enumMatch',
            'EnumMatch.php:16 innoge.enumMatch',
            'EnumMatch.php:21 innoge.enumMatch',
            'EnumMatch.php:26 innoge.enumMatch',
            'EnumMatch.php:30 innoge.enumMatch',
            'EnumMatch.php:35 innoge.enumMatch',
            'EnumMatch.php:45 innoge.enumMatch',
            'EnumMatch.php:50 innoge.enumMatch',
            'EnumMatch.php:65 innoge.nativeArray',
            'EnumMatch.php:76 innoge.nativeArray',
        ], $reported);
    }

    public function test_str_pad_suggests_the_method_for_its_direction(): void
    {
        $suggestionFor = fn (string ...$constants): ?string => NativeFunctions::strMethodFor(new FuncCall(
            new Name('str_pad'),
            array_map(fn (string $constant): Arg => new Arg(new ConstFetch(new Name($constant))), $constants),
        ));

        $this->assertSame('padRight', $suggestionFor());
        $this->assertSame('padRight', $suggestionFor('STR_PAD_RIGHT'));
        $this->assertSame('padLeft', $suggestionFor('STR_PAD_LEFT'));
        $this->assertSame('padBoth', $suggestionFor('STR_PAD_BOTH'));
    }

    public function test_every_suggested_method_exists_in_the_oldest_supported_laravel(): void
    {
        foreach (NativeFunctions::STRING as $method) {
            $this->assertTrue(method_exists(Str::class, $method), "Str::{$method}()");
        }

        foreach (NativeFunctions::COLLECTION as $method) {
            $this->assertTrue(method_exists(Collection::class, $method), "Collection::{$method}()");
        }
    }

    public function test_the_string_message_names_str_or_the_str_helper(): void
    {
        $root = dirname(__DIR__);
        $firstMessage = function (string $config) use ($root): string {
            shell_exec("{$root}/vendor/bin/phpstan clear-result-cache -c {$root}/tests/Fixtures/{$config}");
            $result = json_decode((string) shell_exec("{$root}/vendor/bin/phpstan analyse -c {$root}/tests/Fixtures/{$config} {$root}/tests/Fixtures/NativeFunctions.php --no-progress --error-format=json"), true);

            return $result['files']["{$root}/tests/Fixtures/NativeFunctions.php"]['messages'][0]['message'];
        };

        $this->assertSame('InnoGE: Use Str::trim() instead of trim().', $firstMessage('phpstan.neon'));
        $this->assertSame('InnoGE: Use str()->trim() instead of trim().', $firstMessage('phpstan-helpers.neon'));
    }

    public function test_the_rector_set_only_rewrites_calls_that_behave_the_same(): void
    {
        $this->assertRectorRewrites('config/rector.php', 'tests/Fixtures/Rector');
    }

    public function test_the_helpers_set_rewrites_mapped_facades_and_str_to_helpers(): void
    {
        $this->assertRectorRewrites('tests/Fixtures/Rector/Helpers/rector.php', 'tests/Fixtures/Rector/Helpers');
    }

    private function assertRectorRewrites(string $config, string $fixtures): void
    {
        $root = dirname(__DIR__);
        $file = sys_get_temp_dir().'/innoge-standards-'.getmypid().'.php';
        copy("{$root}/{$fixtures}/before.php", $file);

        shell_exec("{$root}/vendor/bin/rector process {$file} --config {$root}/{$config} --no-progress-bar --clear-cache");
        $rewritten = (string) file_get_contents($file);
        unlink($file);

        $this->assertStringEqualsFile("{$root}/{$fixtures}/after.php", $rewritten);
    }
}

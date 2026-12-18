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

    public function test_the_rector_set_only_rewrites_calls_that_behave_the_same(): void
    {
        $root = dirname(__DIR__);
        $file = sys_get_temp_dir().'/innoge-standards-'.getmypid().'.php';
        copy("{$root}/tests/Fixtures/Rector/before.php", $file);

        shell_exec("{$root}/vendor/bin/rector process {$file} --config {$root}/config/rector.php --no-progress-bar --clear-cache");
        $rewritten = (string) file_get_contents($file);
        unlink($file);

        $this->assertStringEqualsFile("{$root}/tests/Fixtures/Rector/after.php", $rewritten);
    }
}

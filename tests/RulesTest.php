<?php

declare(strict_types=1);

namespace InnoGE\CodeStandards\Tests;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class RulesTest extends TestCase
{
    /** @return iterable<string, array{string, list<string>}> */
    public static function fixtures(): iterable
    {
        yield 'native functions' => ['NativeFunctions.php', [
            '3 innoge.nativeString', '4 innoge.nativeString', '6 innoge.nativeArray', '8 innoge.nativeArray',
        ]];
        yield 'getAttribute on models only' => ['GetAttribute.php', ['32 innoge.getAttribute']];
        yield 'comments with more than one sentence' => ['Prose.php', ['3 innoge.proseComment', '18 innoge.proseComment']];
        yield 'test file PHPUnit does not discover' => ['tests/ArchitectureTests.php', ['3 innoge.undiscoveredTestFile']];
        yield 'discovered test file' => ['tests/ArchitectureTest.php', []];
        yield 'helper file without tests' => ['tests/Pest.php', []];
        yield 'migration' => ['migration.php', ['13 innoge.migrationForeignKey', '17 innoge.migrationDown']];
    }

    /** @param  list<string>  $expected */
    #[DataProvider('fixtures')]
    public function test_it_reports_the_expected_lines(string $fixture, array $expected): void
    {
        $root = dirname(__DIR__);
        $json = shell_exec("{$root}/vendor/bin/phpstan analyse -c {$root}/standards.neon --no-progress --error-format=json {$root}/tests/Fixtures/{$fixture} 2>/dev/null");
        $result = json_decode((string) $json, true);

        $this->assertSame([], $result['errors']);

        $messages = array_merge(...array_column(array_values($result['files']), 'messages'));
        usort($messages, fn (array $a, array $b): int => $a['line'] <=> $b['line']);

        $this->assertSame($expected, array_map(fn (array $message): string => "{$message['line']} {$message['identifier']}", $messages));
    }

    public function test_the_rector_set_rewrites_string_functions(): void
    {
        $root = dirname(__DIR__);
        $file = sys_get_temp_dir().'/innoge-standards-'.getmypid().'.php';
        file_put_contents($file, "<?php\n\n\$a = trim(\$b, '/');\n\$c = str_replace('a', 'b', \$a);\n\$e = str_repeat(times: 2, string: 'x');\n\$d = mb_strlen(\$c);\n");

        shell_exec("{$root}/vendor/bin/rector process {$file} --config {$root}/config/rector.php --no-progress-bar --clear-cache 2>&1");
        $rewritten = file_get_contents($file);
        unlink($file);

        $this->assertStringContainsString("Str::trim(\$b, '/')", $rewritten);
        $this->assertStringContainsString("Str::replace('a', 'b', \$a)", $rewritten);
        $this->assertStringContainsString('mb_strlen($c)', $rewritten);
        $this->assertStringContainsString("str_repeat(times: 2, string: 'x')", $rewritten);
    }
}

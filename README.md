# InnoGE Laravel Code Standards

The InnoGE code standards for Laravel apps, checked by PHPStan and fixed by Rector where it is safe.

| Rule | Identifier | Auto-fix |
|---|---|---|
| `Str::` instead of native string functions | `innoge.nativeString` | Rector, where safe |
| Collections instead of native array functions (`in_array()` on a literal list is fine) | `innoge.nativeArray` | |
| Exhaustive `match ($this)` instead of `in_array($this, …)` or `$this === self::A \|\| $this === self::B` in enums | `innoge.enumMatch` | Rector, for `return` |
| Properties instead of `getAttribute('name')` on models | `innoge.getAttribute` | |
| Comments and docblocks of more than one sentence | `innoge.proseComment` | |
| Test files PHPUnit never discovers (`ArchitectureTests.php`) | `innoge.undiscoveredTestFile` | |
| `down()` methods in migrations | `innoge.migrationDown` | |
| Database foreign keys and cascades in migrations | `innoge.migrationForeignKey` | |

## Installation

```bash
composer require --dev innoge/laravel-code-standards
```

The rules are a PHPStan extension and run with your normal `phpstan analyse`. With
[phpstan/extension-installer](https://github.com/phpstan/extension-installer) they load on their own, otherwise add the
include to `phpstan.neon`. Add migrations and tests to the paths. The ignore entry keeps your PHPStan level out of the
tests, so only these rules apply there:

```neon
includes:
    - vendor/innoge/laravel-code-standards/extension.neon

parameters:
    paths:
        - app
        - database/migrations
        - tests

    ignoreErrors:
        -
            message: '#^(?!InnoGE:)#'
            path: tests/*
            reportUnmatched: false
```

Skip the ignore entry if you already analyse your tests.

Let your normal Rector run fix the string functions and the enum checks. It only rewrites calls that behave the same,
and it imports class names. In `rector.php`:

```php
->withSets([__DIR__.'/vendor/innoge/laravel-code-standards/config/rector.php'])
```

## Existing projects

Fix the strings and enum checks first, then freeze the rest in your existing baseline:

```bash
vendor/bin/rector process
vendor/bin/rector process tests --config vendor/innoge/laravel-code-standards/config/rector.php
vendor/bin/pint
vendor/bin/phpstan analyse --generate-baseline
```

PHPStan then fails on every new violation, and also when a fixed one is still in the baseline. Keep
`reportUnmatchedIgnoredErrors` on its default `true` for that.

## Exceptions

Rector leaves these calls to you, because the `Str` method behaves differently:

- `strlen()`, `str_pad()`, `substr()`, `substr_count()`, `strpos()` and `strrev()` count bytes, `Str` counts characters.
  Change all offsets of one calculation together, or none.
- `str_contains()`, `str_starts_with()` and `str_ends_with()` with a variable needle: the native function returns `true`
  for an empty needle, `Str` returns `false`.

Where bytes matter, keep the native function with `// @phpstan-ignore innoge.nativeString`. `Str::trim()` also removes
unicode whitespace and `Str::lower()` replaces invalid UTF-8. Where that matters, skip the file in `rector.php` too,
because Rector ignores PHPStan comments:

```php
->withSkip([NativeStringToStrRector::class => [__DIR__.'/app/Support/LatinImport.php']])
```

Docblocks that generate API docs (Scramble) are excluded by path:

```neon
parameters:
    ignoreErrors:
        - identifier: innoge.proseComment
          path: app/Http/Resources/Api/*
```

## AI agents

The package ships a Laravel Boost guideline with the same rules. Add `innoge/laravel-code-standards` to `packages` in
`boost.json` and run `php artisan boost:update`.

## Not covered

One-sentence comments that narrate the code, `foreach` loops a Collection could replace and `implode()`/`explode()`
need judgement and stay with the reviewer. `getAttribute()` is only found when PHPStan knows the type, so calls on
`$this->resource` or on relations can slip through.

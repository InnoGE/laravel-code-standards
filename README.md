# InnoGE Laravel Code Standards

The house rules our code reviews kept repeating, as machine checks. Rules come from 3,206 past review findings: a
quarter of them were these few patterns.

| Rule | Identifier | Auto-fix |
|---|---|---|
| `Str::` instead of native string functions | `innoge.nativeString` | Rector |
| Collections instead of native array functions (`in_array()` on a literal list is fine) | `innoge.nativeArray` | |
| Properties instead of `getAttribute('name')` on models | `innoge.getAttribute` | |
| Comments and docblocks of more than one sentence | `innoge.proseComment` | |
| Test files PHPUnit never discovers (`ArchitectureTests.php`) | `innoge.undiscoveredTestFile` | |
| `down()` methods in migrations | `innoge.migrationDown` | |
| Database foreign keys and cascades in migrations | `innoge.migrationForeignKey` | |

## Installation

```bash
composer require --dev innoge/laravel-code-standards
```

The standards run separately from your PHPStan level, so they also cover tests and migrations. Create
`phpstan-standards.neon`:

```neon
includes:
    - vendor/innoge/laravel-code-standards/standards.neon
    - phpstan-standards-baseline.neon

parameters:
    paths:
        - app
        - database/migrations
        - tests
```

Add the script and run it in `run-checks` and CI:

```json
"standards": "@php vendor/bin/phpstan analyse -c phpstan-standards.neon"
```

Let Rector fix the string functions on `composer format`. In `rector.php`:

```php
->withSets([__DIR__.'/vendor/innoge/laravel-code-standards/config/rector.php'])
->withImportNames(importShortClasses: false)
```

## Existing projects

Fix the strings with Rector first, then freeze the rest once and let it only shrink:

```bash
touch phpstan-standards-baseline.neon
vendor/bin/rector process && vendor/bin/pint
vendor/bin/phpstan analyse -c phpstan-standards.neon --generate-baseline phpstan-standards-baseline.neon
```

## Exceptions

`Str::length()` counts characters and `Str::trim()` also removes unicode whitespace. Where bytes matter, keep the native
function with `// @phpstan-ignore innoge.nativeString`. Docblocks that generate API docs (Scramble) are excluded by path:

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
need judgement and stay with the reviewer.

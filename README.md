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

## Helpers instead of facades

A project that prefers Laravel's helpers can opt in. Add the helpers set next to the normal one:

```php
->withSets([
    __DIR__.'/vendor/innoge/laravel-code-standards/config/rector.php',
    __DIR__.'/vendor/innoge/laravel-code-standards/config/rector-helpers.php',
])
```

It rewrites `Auth::user()` to `auth()->user()` for `Auth`, `Cache`, `Config`, `Cookie`, `Lang` (`trans()`), `Log`
(`logger()`), `Redirect`, `Request`, `Response`, `Session`, `URL`, `Validator` and `View`, `Str::lower($a)` to
`str()->lower($a)`, and the string functions to `str()->trim($a)`. It leaves the test methods (`fake()`, `spy()`,
`shouldReceive()` and friends) and methods only the facade has, like `Cookie::get()`. `DB`, `Route`, `Gate`, `Storage`,
`Http`, `Event`, `Mail` and the other facades stay, because their fakes or helpers work differently.
`FacadeToHelperRector` takes your own facade to helper map as configuration, the default is
`FacadeToHelperRector::HELPERS`. Pint removes the facade imports that are no longer used.

Let PHPStan suggest `str()->trim()` instead of `Str::trim()`:

```neon
parameters:
    innoge:
        preferHelpers: true
```

The Boost guideline keeps `Str::`. Override it with a copy in `.ai/guidelines/innoge/laravel-code-standards/core.blade.php`
whose strings line reads: "**Strings and helpers**: `str()->trim()` instead of native functions and `Str::`, and
`auth()`, `cache()`, `config()`, `session()` and the other helpers instead of their facades. Facades stay where Laravel
has no helper and for `fake()`."

## Existing projects

Let the tools fix what they can, then fix the rest by hand. Do not freeze violations in a baseline: a baseline hides
them until someone touches the file, and the rules exist to keep that from happening.

```bash
vendor/bin/rector process
vendor/bin/rector process tests --config vendor/innoge/laravel-code-standards/config/rector.php
vendor/bin/pint
vendor/bin/phpstan analyse
```

What is usually left:

- Native array functions: use the Collection method the message names (`collect($items)->keys()->all()`).
- `down()` in merged migrations: delete the method. It never runs, because we only deploy forward, so the schema does
  not change.
- Foreign keys and cascades in merged migrations: before the first production deploy, remove them from the migration
  and rebuild the other databases with `migrate:fresh`. After it, add a migration that drops the constraints. Either
  way, find what the cascade deleted and delete it in the Action instead, with a test.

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

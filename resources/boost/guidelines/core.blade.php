## InnoGE Code Standards

PHPStan and Rector check most of these rules in the normal run. They win over any other guideline in this file, including "Prefer PHPDoc blocks over inline comments".

- **Readable code first**: write code that reads like a sentence, the Laravel way, in as few lines as possible. Code is the single source of truth.
- **Comments**: they cost lines and go stale, so rename or extract before you explain. Docblocks carry types only, such as `@param`, `@return`, `@property`, `@var` and array shapes. The one exception is a single sentence, inline or in a docblock, for a constraint the code cannot express: a legal rule, a third-party quirk, a decision that looks wrong without it. Docblocks that generate API docs are exempt.
- **Strings**: `Str::` methods instead of native functions (`Str::trim()`, `Str::contains()`, `Str::length()`), in tests too.
- **Arrays**: Collection methods instead of `array_map()`, `array_filter()`, `usort()` and friends. `in_array()` is fine on a literal list.
- **Enums**: decide per case with an exhaustive `match ($this)` without `default`, never with `in_array($this, …)` or `$this === self::A || $this === self::B`, so a new case cannot be forgotten.
- **Models**: read attributes as properties, never `$model->getAttribute('name')`.
- **Migrations**: no `down()` method, no `constrained()`, no cascades. Never edit a migration that has been merged.
- **Tests**: every test file name ends in `Test.php`, anything else never runs.

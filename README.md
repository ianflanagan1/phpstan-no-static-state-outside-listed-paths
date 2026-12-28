# phpstan-no-static-state-outside-listed-paths

A PHPStan rule that reports each static property and static variable. Either keeps a value from one call to the next, so what a call does depends on the calls before it.

## Installation

```sh
composer require --dev ianflanagan1/phpstan-no-static-state-outside-listed-paths
```

With [phpstan/extension-installer](https://github.com/phpstan/extension-installer) the package is enabled automatically. Otherwise, include it in your `phpstan.neon`:

```neon
includes:
    - vendor/ianflanagan1/phpstan-no-static-state-outside-listed-paths/rules.neon
```

Requires PHP 8.3+ and PHPStan 2.4+.

## Parameters

`paths`: where static state is allowed, such as a project's tests. It is empty by default. Each is an `fnmatch()` pattern from the directory PHPStan runs in, and its `*` matches a `/` too, so `tests/*` is every file under `tests/`.

```neon
parameters:
    noStaticStateOutsideListedPaths:
        paths:
            - tests/*
```

## What it reports

| Identifier | Reports |
|---|---|
| `noStaticStateOutsideListedPaths.property` | A static property, private or not |
| `noStaticStateOutsideListedPaths.variable` | A static variable in a function or method |

```php
final class Rates
{
    private static array $cache = [];   // reported

    public static function next(): int
    {
        static $calls = 0;              // reported
```

Use a constant for a value that never changes. Otherwise keep it in an object, and pass that to the code that needs it.

A trait's static state is judged by the trait's own file, wherever the class that uses it is. Static methods and static closures hold no state, and are allowed.

## Development

The tools come from [devbox](https://www.jetify.com/devbox) and the tasks from [Task](https://taskfile.dev):

```sh
devbox run -- task setup   # once after cloning: install the Composer dependencies and turn on the git pre-commit hook
devbox run -- task check   # PHP-CS-Fixer, PHPStan and PHPUnit, failing on any problem
```

Before each commit the hook runs `task pre-commit`, which formats with PHP-CS-Fixer, then runs PHPStan and PHPUnit. Stage everything first (`git add -A`): the hook refuses a commit that leaves changes unstaged or files untracked.

To run parallel Claude Code sessions, each in its own worktree, start each with `task agent:start` from the repository root. That needs the agent-worktrees repository checked out at `~/projects/go/agent-worktrees`; the other tasks work without it.

The test in `tests/` is built on PHPStan's `RuleTestCase`, with fixture files in `tests/data/`. The fixtures break the rule on purpose, so PHPStan and PHP-CS-Fixer skip them.

## License

MIT

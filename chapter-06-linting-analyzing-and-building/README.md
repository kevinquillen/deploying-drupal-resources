# Chapter 6: Linting, Analyzing, and Building

* `phpcs.xml.dist`: PHPCS configuration. Add a `<file>web/themes/custom</file>` line once you have a custom theme.
* `phpstan.neon.dist`: PHPStan configuration, at level 3.
* `examples/phpstan-with-baseline.neon.dist`: the same configuration with a baseline included, for projects with existing errors.
* `.ddev/commands/web/linter`: the `ddev linter` command. Not printed in the book; Chapter 6 describes what it does.
* `.ddev/git/hooks/pre-commit`: runs `ddev linter --staged` before every commit.

The Composer Patches setup is done with commands, and the patches themselves are your own.

# Contributing to `krewire/php`

This repository contains the modular PHP libraries for the Krewire ecosystem (`php/<module>/<submodule>/`).

## Rules

- Keep all stored code, comments, docs, and commit messages in **English**.
- Libraries must remain independent and must not depend on `krew` or product apps.
- Respect per-module `LICENSE` files under the root **MIT License (Open-Core Default)**.
- Target **PHP >= 8.2** with one manifest (`composer.json`) per module.
- Never hardcode secrets, URLs, or credentials.

## Workflow & Quality Gates

1. Use Conventional Commits (`<type>(<scope>): <description>`).
2. Run syntax lint and module tests before pushing:
   ```bash
   find . -name '*.php' ! -path '*/vendor/*' -exec php -l {} +
   ```
3. Open a pull request against `main` with a clear summary and verification output.

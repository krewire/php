# Krewire PHP (`krewire/php`)

> **Modular, zero-dependency PHP libraries for the Krewire polyglot SDLC ecosystem.**

## Packages (`Krewire\*`)
- `Krewire\Core\Errors` (`core/errors`): `KrewireException` and `ErrorCode`
- `Krewire\Core\Env` (`core/env`): `Env::get`, `Env::require`, `Env::resolveSecretRefs`
- `Krewire\Core\Log` (`core/log`): Structured JSON `Logger`
- `Krewire\Security` (`security/http`): `SafeGuard::safePath` and `SafeGuard::safeUrl`

## Quality Gates
```bash
composer install
composer test
```
